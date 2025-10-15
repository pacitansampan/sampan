<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Http\Requests\StoreAbsensiRequest;
use App\Http\Requests\UpdateAbsensiRequest;
use App\Models\Agenda;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekapAbsensiExport;

class AbsensiController extends Controller
{
    public function rekapabsensiadmin($id)
    {
        DB::transaction(function () use ($id) {
            // Ambil semua user
            $users = User::pluck('id');

            foreach ($users as $userId) {
                // cek apakah absensi user ini sudah ada untuk agenda
                $exists = Absensi::where('agenda_id', $id)
                    ->where('user_id', $userId)
                    ->exists();

                // kalau belum ada -> buat langsung "tidak hadir"
                if (!$exists) {
                    Absensi::create([
                        'agenda_id'   => $id,
                        'user_id'     => $userId,
                        'waktu_absen' => Carbon::now(),
                        'keterangan'  => 'tidak hadir',
                    ]);
                }
            }

            // update yang sudah ada tapi null -> set tidak hadir
            Absensi::where('agenda_id', $id)
                ->whereNull('waktu_absen')
                ->update([
                    'waktu_absen' => Carbon::now(),
                    'keterangan'  => 'tidak hadir',
                ]);

            // nonaktifkan agenda
            Agenda::where('id', $id)->update(['is_active' => false]);
        });

        // ambil semua absensi setelah update & insert
        $absensi = Absensi::where('agenda_id', $id)->get();

        return response()->json($absensi);
    }

    public function rekapAbsensiOtomatis()
    {
        if (request()->secret !== env('SECRET_KEY')) {
            abort(403, 'Unauthorized action.');
        }
        $agendas = Agenda::where('is_active', true)
            ->where(function ($q) {
                $q->whereDate('tanggal', '<', Carbon::today())
                    ->orWhere(function ($q2) {
                        $q2->whereDate('tanggal', Carbon::today())
                            ->where('waktu_selesai', '<=', Carbon::now()->format('H:i:s'));
                    });
            })
            ->get();

        foreach ($agendas as $agenda) {
            DB::transaction(function () use ($agenda) {
                // 🔹 ambil semua user
                $users = User::pluck('id');

                foreach ($users as $userId) {
                    // cek apakah user ini sudah punya record absensi untuk agenda
                    $exists = Absensi::where('agenda_id', $agenda->id)
                        ->where('user_id', $userId)
                        ->exists();

                    if (!$exists) {
                        // kalau belum ada → buat otomatis tidak hadir
                        Absensi::create([
                            'agenda_id'   => $agenda->id,
                            'user_id'     => $userId,
                            'waktu_absen' => Carbon::now(),
                            'keterangan'  => 'tidak hadir',
                        ]);
                    }
                }

                // 🔹 update yg sudah ada tapi waktu_absen masih null → tidak hadir
                Absensi::where('agenda_id', $agenda->id)
                    ->whereNull('waktu_absen')
                    ->update([
                        'waktu_absen' => Carbon::now(),
                        'keterangan'  => 'tidak hadir',
                    ]);

                // 🔹 tandai agenda selesai
                $agenda->update(['is_active' => false]);
            });
        }

        return response()->json(['status' => 'success']);
    }



    public function rekapAbsensi(Request $request)
    {
        // filter tanggal dari input user
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        // default -> bulan ini
        if (!$startDate || !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->toDateString();
            $endDate   = Carbon::now()->endOfMonth()->toDateString();
        }

        $query = Agenda::query()
            ->whereBetween('tanggal', [$startDate, $endDate]);

        $agendas = $query->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        $users = User::orderBy('name', 'asc')->get();

        $rekap = [];
        $rekapRingkasan = [];
        foreach ($users as $user) {
            $row = ['user' => $user];

            $countHadir = $countTidakHadir = $countIzin = $countNeedApproval = $countTidakDiketahui = $countBelumAbsen = 0;

            foreach ($agendas as $agenda) {
                $absensi = Absensi::where('user_id', $user->id)
                    ->where('agenda_id', $agenda->id)
                    ->first();

                if ($absensi) {
                    // simpan absensi object, bukan cuma keterangan
                    $row[$agenda->id] = $absensi;

                    if ($absensi->keterangan == 'hadir') {
                        $countHadir++;
                    } elseif (in_array($absensi->keterangan, ['izin', 'sakit'])) {
                        $countIzin++;
                    } elseif ($absensi->keterangan == 'tidak hadir') {
                        $countTidakHadir++;
                    } elseif (in_array($absensi->keterangan, ['izin-need-approval', 'sakit-need-approval'])) {
                        $countNeedApproval++;
                    } elseif ($absensi->keterangan == 'Belum Absen') {
                        $countBelumAbsen++;
                    }
                } else {
                    // bikin dummy absensi biar konsisten
                    $row[$agenda->id] = (object)[
                        'keterangan' => 'Belum Absen',
                        'address' => null,
                    ];
                    $countBelumAbsen++;
                }
            }

            $rekap[] = $row;

            $rekapRingkasan[] = [
                'user' => $user,
                'hadir' => $countHadir,
                'tidak_hadir' => $countTidakHadir,
                'izin' => $countIzin,
                'belum_absen' => $countBelumAbsen,
                'need_approval' => $countNeedApproval,
                'tidak_diketahui' => $countTidakDiketahui,
                'total_agenda' => $agendas->count(),
            ];
        }


        // cek tombol yg ditekan
        if ($request->action === 'export') {
            // export excel
            return Excel::download(new RekapAbsensiExport($users, $agendas, $rekap), 'rekap_absensi.xlsx');
        }

        // default -> search tampilkan di view
        return view('agenda.rekap', compact('users', 'agendas', 'rekap', 'rekapRingkasan', 'startDate', 'endDate'));
    }



    public function absensi(Request $request)
    {
        // jika $request->keterangan == hadir maka hadir = hadir jika sakit maka sakit = sakit
        $keterangan = $request->keterangan;

        $existing = Absensi::where('agenda_id', $request->agenda_id)
            ->where('user_id', $request->user_id)
            ->whereNotNull('waktu_absen')
            ->first();

        if ($existing) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah melakukan absensi untuk agenda ini.'
            ], 400);
        }

        // update absensi tambah Longitude dan lATITUDDE DAN ADDRESS
        Absensi::updateOrCreate(
            [
                'agenda_id' => $request->agenda_id,
                'user_id' => $request->user_id,
            ],
            [
                'keterangan' => $keterangan,
                'waktu_absen' => Carbon::now(),
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
                'address'     => $request->address,
            ]
        );
    }



    public function absensiqr(Request $request, $agenda_uid)
    {
        // Ambil agenda berdasarkan UID
        $agenda = Agenda::where('uid', $agenda_uid)->firstOrFail();
        $agenda_id = $agenda->id;

        // Ambil user_id dari QR code
        $user_uid = $request->input('user_id');
        $user = User::where('uid', $user_uid)->firstOrFail();
        $user_id = $user->id;

        // Ambil absensi jika sudah ada
        $absensi = Absensi::where('agenda_id', $agenda_id)
            ->where('user_id', $user_id)
            ->first();

        if ($absensi) {
            if ($absensi->keterangan === 'hadir'|| 
                $absensi->keterangan === 'izin' || 
                $absensi->keterangan === 'izin-need-approval'||
                $absensi->keterangan === 'sakit'||
                $absensi->keterangan === 'sakit-need-approval'
                ) 
            {
                // Sudah Hadir, jangan diubah
                return redirect()->back()->with('info', 'User sudah absen sebelumnya.');
            } else {
                // Status lain termasuk 'Tidak Hadir', update menjadi Hadir
                $absensi->update([
                    'keterangan' => 'hadir',
                    'waktu_absen' => now(),
                    'latitude' => $request->input('latitude'),
                    'longitude' => $request->input('longitude'),
                ]);

                return redirect()->back()->with('success', 'Absensi diperbarui menjadi Hadir!');
            }
        } else {
            // Belum ada record, buat baru
            Absensi::create([
                'agenda_id' => $agenda_id,
                'user_id' => $user_id,
                'waktu_absen' => now(),
                'latitude' => $request->input('latitude'),
                'longitude' => $request->input('longitude'),
                'location' => $request->input('location'),
                'keterangan' => 'hadir',
            ]);

            return redirect()->back()->with('success', 'Absensi berhasil dicatat!');
        }
    }

    public function approval(Request $request, Agenda $agenda)
    {

        $userId     = $request->input('user_id');
        $agendaId   = $request->input('agenda_id');
        $keterangan = $request->input('keterangan');
        $status     = $request->input('status');

        $absensi = Absensi::where('agenda_id', $agendaId)
            ->where('user_id', $userId)
            ->first();

        if (!$absensi) {
            return redirect()->back()->with('error', "Data absensi untuk agenda $agendaId dan user $userId tidak ditemukan.");
        }

        if ($status === 'approve') {
            $absensi->keterangan = $keterangan; // izin / sakit
        } elseif ($status === 'reject') {
            $absensi->keterangan = 'tidak hadir';
        }

        $absensi->save();

        return redirect()->back()->with('success', 'Status absensi berhasil diperbarui.');
    }
}
