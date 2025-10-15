<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Iuran;
use Illuminate\Support\Str;
use App\Models\transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Storage;

class IuranController extends Controller
{
    // tampilkan daftar iuran per user

    public function index()
    {
        $users = User::with('iurans')->get();

        // ambil bulan unik dari tabel iuran
        $months = Iuran::select('bulan', 'tahun')
            ->distinct()
            ->orderBy('tahun')
            ->orderByRaw("FIELD(bulan, 'January','February','March','April','May','June','July','August','September','October','November','December')")
            ->get();

        return view('admin.iuran.index', compact('users', 'months'));
    }


    public function indexperuser($id)
    {
        $user = User::findOrFail($id);
        $tahun = now()->year;

        // ambil data iuran tanpa filter tahun order by jatuh tempo
        $iurans = $user->iurans()
            // order by jatuh tempo
            ->orderBy('jatuh_tempo', 'asc') // ascending (jadwal paling dekat duluan)
            ->get();

        // gabungkan jatuh tempo jannya juga ikut bukan tahun depan

        foreach ($iurans as $iuran) {
            $iuran->jatuh_tempo = \Carbon\Carbon::createFromFormat('M Y', $iuran->bulan . ' ' . $iuran->tahun)->endOfMonth()->format('Y-m-d H:i:s');
            $iuran->save();
        }

        return view('admin.iuran-index', compact('user', 'iurans'));
    }

    public function Store()
    {
        if (request()->secret !== env('SECRET_KEY')) {
            abort(403, 'Unauthorized action.');
        }
        $users = User::all();
        foreach ($users as $user) {
            //cek user sudah ada iuran bulan ini atau belum jika sudah ada maka abord 403 data sudah ada
            $existingIuran = Iuran::where('user_id', $user->id)
                ->where('bulan', now()->format('F')) // 3 bulan dari bulan ini
                ->where('tahun', now()->format('Y'))
                ->first();

            if ($existingIuran) {
                // kirimkan pesan json data sudah ada
                return response()->json(['message' => 'Data sudah ada'], 200);
            }

            $iuran = new Iuran();
            $iuran->user_id = $user->id;
            $iuran->bulan = now()->format('F');
            $iuran->tahun = now()->format('Y');
            $iuran->jumlah = 50000; // nominal iuran
            $iuran->jatuh_tempo = now()->endOfMonth();
            $iuran->save();
        }
    }

    // public function updateMultiple(Request $request)
    // {
    //     $data = $request->input('status_pembayaran', []);

    //     foreach ($data as $iuranId => $status) {
    //         $iuran = Iuran::find($iuranId);
    //         if (!$iuran) continue;

    //         $user = User::find($iuran->user_id);
    //         $jumlahIuran = $iuran->jumlah;
    //         $approveuser = User::find(auth()->id());

    //         $uid = 'TRX-IBM-' . Str::random(4) . '-' . now()->format('His');

    //         // hanya jalankan kalau status berubah
    //         if ($iuran->status_pembayaran != $status) {
    //             // Simpan transaksi
    //             $transaksi = new Transaksi();
    //             $transaksi->keterangan = 'Iuran ' . $user->name . ' ' . $iuran->bulan . ' ' . $iuran->tahun . ' approved by ' . $approveuser->name;
    //             $transaksi->jenis = 'pendapatan';
    //             $transaksi->jumlah = $jumlahIuran;
    //             $transaksi->tanggal = now();
    //             $transaksi->user_id = auth()->id();
    //             $transaksi->save();

    //             // Update status pembayaran
    //             $iuran->update([
    //                 'status_pembayaran' => $status,
    //                 'uid' => $uid,
    //                 'approve_payment' => $status == 'sudah bayar' ? now() : null
    //             ]);

    //             // Update poin user
    //             if ($iuran->approve_payment && $iuran->approve_payment > $iuran->jatuh_tempo) {
    //                 $iuran->user->decrement('points', 10);
    //             }
    //             if ($iuran->approve_payment && $iuran->approve_payment <= $iuran->jatuh_tempo) {
    //                 $iuran->user->increment('points', 10);
    //             }

    //             // Generate PDF Kwitansi
    //             $pdf = Pdf::loadView('pdf.kwitansi', [
    //                 'user' => $user,
    //                 'uid' => $uid,
    //                 'iuran' => $iuran,
    //                 'transaksi' => $transaksi,
    //                 'approveuser' => $approveuser
    //             ]);

    //             // Folder tujuan spesifik
    //             $destinationPath = '/home/lana1783/public_html/sampan.landslide.my.id/pdf/kwitansi';

    //             // buat folder kalau belum ada
    //             if (!file_exists($destinationPath)) {
    //                 mkdir($destinationPath, 0755, true);
    //             }

    //             // nama file PDF
    //             $filename = 'iuran_bulan_' . $iuran->bulan . '_' . $iuran->tahun . '_' . $uid . '.pdf';

    //             // path lengkap
    //             $path = $destinationPath . '/' . $filename;



    //             // simpan PDF
    //             file_put_contents($path, $pdf->output());

    //             // simpan path relatif / nama file di database
    //             $iuran->update([
    //                 'bukti_pembayaran' => 'pdf/kwitansi/' . $filename,
    //             ]);
    //         }
    //     }

    //     return back()->with('success', 'Semua status pembayaran berhasil diperbarui.');
    // }


    public function updateMultiple(Request $request)
    {
        $data = $request->input('status_pembayaran', []);

        foreach ($data as $iuranId => $status) {
            $iuran = Iuran::find($iuranId);
            if (!$iuran) continue;

            $user = User::find($iuran->user_id);
            $approveuser = User::find(auth()->id());
            $jumlahIuran = $iuran->jumlah;

            $uid = 'TRX-IBM-' . Str::random(4) . '-' . now()->format('His');

            // hanya jalankan kalau status berubah
            if ($iuran->status_pembayaran != $status) {
                // Simpan transaksi
                $transaksi = new Transaksi();
                $transaksi->keterangan = 'Iuran ' . $user->name . ' ' . $iuran->bulan . ' ' . $iuran->tahun . ' approved by ' . $approveuser->name;
                $transaksi->jenis = 'pendapatan';
                $transaksi->jumlah = $jumlahIuran;
                $transaksi->tanggal = now();
                $transaksi->user_id = auth()->id();
                $transaksi->save();

                // Update status pembayaran
                $iuran->update([
                    'status_pembayaran' => $status,
                    'uid' => $uid,
                    'approve_payment' => $status == 'sudah bayar' ? now() : null
                ]);

                // Update poin user
                if ($iuran->approve_payment && $iuran->approve_payment > $iuran->jatuh_tempo) {
                    $iuran->user->decrement('points', 10);
                } elseif ($iuran->approve_payment && $iuran->approve_payment <= $iuran->jatuh_tempo) {
                    $iuran->user->increment('points', 10);
                }

                // Generate PDF Kwitansi
                $pdf = Pdf::loadView('pdf.kwitansi', [
                    'user' => $user,
                    'uid' => $uid,
                    'iuran' => $iuran,
                    'transaksi' => $transaksi,
                    'approveuser' => $approveuser
                ]);

                // Nama file PDF
                $filename = 'iuran_bulan_' . $iuran->bulan . '_' . $iuran->tahun . '_' . $uid . '.pdf';
                $username = strtolower(str_replace(' ', '-', $user->name));
                $path = 'Data/' . $username . '/kwitansi/' . $filename;

                // Upload ke storage lokal/public
                Storage::disk('public')->put($path, $pdf->output());
                $fileUrl = Storage::url($path); // URL publik untuk disimpan di database

                // Upload ke Google Drive (masih dikomentari, bisa dipakai nanti)
                // Storage::disk('google')->put('kwitansi/' . $filename, $pdf->output());
                // $driveUrl = Storage::disk('google')->url('kwitansi/' . $filename);

                // Simpan URL file di database
                $iuran->update([
                    'bukti_pembayaran' => $fileUrl,
                ]);
            }
        }

        return back()->with('success', 'Semua status pembayaran berhasil diperbarui dan PDF diupload ke storage lokal.');
    }
}
