<?php

namespace App\Http\Controllers;

use App\Models\loan;
use App\Models\loan_installments;
use App\Models\transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class FinanceController extends Controller
{

    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('finance')) {
            // Finance hanya melihat pending
            $loan = Loan::where('status', 'pending')->get();
        } elseif ($user->hasRole('super-admin')) {
            // Super-admin hanya melihat yang sudah approved_finance
            $loan = Loan::where('status', 'approved_finance')->get();
        } else {
            // Role lain bisa lihat semua atau disesuaikan
            $loan = Loan::all();
        }

        return view('admin.loan.index', compact('loan'));
    }




    // Approve Finance
    public function approveFinance($id)
    {
        $loan = Loan::findOrFail($id);
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Pengajuan tidak valid!');
        }

        $loan->update(['status' => 'approved_finance']);
        return back()->with('success', 'Disetujui oleh Finance');
    }

    // Reject Finance
    public function rejectFinance($id)
    {
        $loan = loan::findOrFail($id);
        $loan->update(['status' => 'rejected']);
        return back()->with('success', 'Pengajuan ditolak oleh Finance');
    }

    // Approve Head Finance
    public function approveHead($id)
    {
        $loan = loan::findOrFail($id);

        if ($loan->status !== 'approved_finance') {
            return back()->with('error', 'Harus disetujui Finance dulu!');
        }

        $amount = $loan->amount;
        $tenor  = $loan->tenor_months;

        // bunga flat contoh 2.95% per bulan
        $monthlyRate = 0.0295;
        $monthlyInterest = round($amount * $monthlyRate);
        $principalPerMonth = round($amount / $tenor);
        $monthlyPayment = $principalPerMonth + $monthlyInterest;

        $loan->update([
            'status'     => 'approved_head',
            'start_date' => now(),
            'due_date'   => now()->addMonths($tenor),
        ]);

        for ($i = 1; $i <= $tenor; $i++) {
            loan_installments::create([
                'loan_id'           => $loan->id,
                'installment_number' => $i,
                'amount'            => $monthlyPayment,
                'due_date'          => now()->addMonths($i),
            ]);
        }

        $transaksi = new transaksi();
        $transaksi->keterangan = 'Pinjaman dari ' . ($loan->user->name ?? 'N/A') . ' disetujui oleh ' . auth()->user()->name;
        $transaksi->jenis = 'pengeluaran';
        $transaksi->jumlah = $amount;
        $transaksi->tanggal = now();
        $transaksi->user_id = auth()->id();
        $transaksi->save();

        return back()->with('success', 'Disetujui oleh Head Finance & cicilan dibuat');
    }


    public function pendingCount()
    {
        $user = Auth::user();

        if ($user->hasRole('finance')) {
            $count = \App\Models\Loan::where('status', 'pending')->count();
        } elseif ($user->hasAnyRole(['head_finance', 'super-admin'])) {
            $count = \App\Models\Loan::where('status', 'approved_finance')->count();
        } else {
            $count = 0;
        }

        return response()->json(['count' => $count]);
    }



    public function dashboard()
    {
        $listLoan = Loan::with(['user', 'installments'])->get();

        return view('admin.loan.dashboard', compact('listLoan'));
    }

    public function detail($id)
    {
        $loan = Loan::with(['user', 'installments'])->findOrFail($id);

        // Total pengembalian = jumlah semua installment dari loan ini
        $totalPengembalian = $loan->installments->sum('amount');

        // Jumlah per installment (ambil dari salah satu, biasanya semua sama)
        $jumlahPerInstallment = $loan->installments->first()->amount ?? 0;

        // Total cicilan yang sudah dibayar
        $totalTerbayar = $loan->installments->where('status', 'paid')->sum('amount');

        // Sisa yang harus dibayar
        $sisa = $totalPengembalian - $totalTerbayar;

        return view('admin.loan.detail', compact(
            'loan',
            'totalPengembalian',
            'jumlahPerInstallment',
            'totalTerbayar',
            'sisa'
        ));
    }


    public function approveInstallment($id)
    {
        $installment = loan_installments::with('loan.user')->findOrFail($id);
        $loan = $installment->loan;
        $user = $loan->user;
        $approveuser = auth()->user();

        // Generate UID unik
        $uid = 'TRX-LOAN-' . Str::random(4) . '-' . now()->format('His');

        // Buat transaksi
        $transaksi = new Transaksi();
        $transaksi->keterangan = 'Pembayaran Pinjaman ' . $user->name .
            ' cicilan ke-' . $installment->installment_number .
            ' approved by ' . $approveuser->name;
        $transaksi->jenis = 'pendapatan';
        $transaksi->jumlah = $installment->amount;
        $transaksi->tanggal = now();
        $transaksi->user_id = $approveuser->id;
        $transaksi->save();

        $dueDate = \Carbon\Carbon::parse($installment->due_date);
        $paidDate = now(); // tanggal bayar = sekarang

        $score = 100; // default

        if ($paidDate->greaterThan($dueDate)) {
            $lateDays = $dueDate->diffInDays($paidDate);
            if ($lateDays < 7) {
                $score = 70;
            } elseif ($lateDays < 30) {
                $score = 50; // Mingguan
            } elseif ($lateDays < 60) {
                $score = 30;
            } else {
                $score = 0;
            }
        }



        // Tambah poin user
        $user->increment('points', 100);

        // Generate PDF Kwitansi
        $pdf = Pdf::loadView('pdf.pembayaran_pinjaman', [
            'user' => $user,
            'uid' => $uid,
            'loan' => $loan,
            'installment' => $installment,
            'transaksi' => $transaksi,
            'approveuser' => $approveuser
        ]);

        // Nama file PDF
        $filename = 'pembayaran_pinjaman_cicilan_' . $installment->installment_number .
            '_' . now()->format('M_Y') . '_' . $uid . '.pdf';

        $username = strtolower(str_replace(' ', '-', $user->name));
        $path = 'Data/' . $username . '/loan/nota_pembayaran/' . $filename;

        // Simpan ke storage lokal/public
        Storage::disk('public')->put($path, $pdf->output());
        $fileUrl = Storage::url($path);

        $installment->update([
            'status' => 'paid',
            'paid_date' => now(),
            'score' => $score,
            'kwitansi_pembayaran' => $fileUrl,
        ]);


        return back()->with('success', 'Cicilan ke-' . $installment->installment_number . ' berhasil di-approve, kwitansi dibuat, dan skor diperbarui.');
    }



    public function rejectInstallment($id)
    {
        $installment = loan_installments::findOrFail($id);
        $installment->update([
            'status' => 'rejected'
        ]);

        return back()->with('error', 'Cicilan ditolak.');
    }


    public function completeInstallment($id)
    {
        $loan = Loan::with('installments')->findOrFail($id);

        // Hitung total score dari semua installments
        $totalScore = $loan->installments->sum('score');

        // Hitung final score
        $finalScore = $loan->tenor_months > 0 ? $totalScore / $loan->tenor_months : 0;

        // Cek apakah semua installment sudah dibayar
        $allPaid = $loan->installments->every(function ($installment) {
            return $installment->status === 'paid';
        });

        // Update loan
        $loan->final_score = $finalScore;
        $loan->status = $allPaid ? 'complete' : $loan->status;
        $loan->save();

        return response()->json([
            'loan_id' => $loan->id,
            'final_score' => $finalScore,
            'status' => $loan->status
        ]);
    }
}
