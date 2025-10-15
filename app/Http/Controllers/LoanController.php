<?php

namespace App\Http\Controllers;

use App\Models\loan;
use App\Models\loan_installments;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class LoanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil loan terakhir user
        $loan = Loan::where('user_id', $user->id)->latest()->first();

        $installments = collect(); // default kosong

        if ($loan && $loan->status === 'approved_head') {
            // kalau approved_head ambil cicilan
            $installments = loan_installments::where('loan_id', $loan->id)->get();
        }

        // Ambil semua loan beserta cicilan
        $userLoans = Loan::with('installments')
            ->where('user_id', $user->id)
            ->get();

        return view('user.loan.index', compact('loan', 'installments', 'userLoans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100000|max:3000000',
            'tenor_months'  => 'required|integer|min:2|max:6',
        ]);

        Loan::create([
            'user_id'      => Auth::id(),
            'amount'       => $request->amount,
            'description'  => $request->description,
            'status'       => 'pending',
            'tenor_months' => $request->tenor_months,
        ]);

        return redirect()->route('profile.loan-index')->with('success', 'Pengajuan pinjaman berhasil!');
    }

    public function upload(Request $request, $id)
    {
        $installment = loan_installments::with('loan.user')->findOrFail($id);

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = $installment->loan->user->name ?? 'user';
        $username = strtolower(str_replace(' ', '-', $user));
        $bulan = Carbon::parse($installment->due_date)->translatedFormat('F');

        $uid = 'TRX-LOAN-' . Str::upper(Str::random(4)) . '-' . now()->format('His');

        $filename = 'pembayaran_pinjaman_bulan_' . $installment->installment_number
            . '_' . $bulan . '_' . $uid . '.' . $request->file('bukti_transfer')->extension();

        $path = 'Data/' . $username . '/loan/bukti_pembayaran/' . $filename;

        // simpan file
        Storage::disk('public')->put($path, file_get_contents($request->file('bukti_transfer')));

        // update field di database
        $installment->update([
            'bukti_transfer' => $path,
            'status' => 'waiting_verification' // misalnya status baru
        ]);

        return back()->with('success', 'Bukti transfer berhasil diupload.');
    }
}
