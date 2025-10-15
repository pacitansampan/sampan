<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Agenda;
use App\Models\Iuran;
use App\Models\schedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Cloudinary\Cloudinary;


class UserController extends Controller
{
    public function iuranindex()
    {
        $iurans = Iuran::where('user_id', auth()->id())->get();
        return view('user.index-iuran', compact('iurans'));
    }


    public function store(Request $request)
    {
        $user = Auth::user();

        $user->alias     = $request->alias;
        $user->skill     = $request->skill;
        $user->group     = $request->group;
        $user->address   = $request->address;
        $user->phone     = $request->phone;
        $user->instagram = $request->instagram;
        $user->tiktok    = $request->tiktok;
        $user->youtube   = $request->youtube;
        $user->facebook  = $request->facebook;
        $user->price     = $request->price;

        $user->save();

        return redirect()->route('info.profile')->with('success', 'Profile berhasil diupdate.');
    }


    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();

        if ($request->hasFile('avatar')) {
            // Buat instance Cloudinary
            $cloudinary = new Cloudinary();

            // Upload file ke Cloudinary
            $upload = $cloudinary->uploadApi()->upload(
                $request->file('avatar')->getRealPath(),
                ['folder' => 'user_avatar']
            );

            // Simpan URL aman ke database
            $user->avatar = $upload['secure_url'];
            $user->save();

            return response()->json([
                'success' => true,
                'avatar'  => $user->avatar,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Tidak ada file yang diupload',
        ]);
    }
    public function ktaUser()
    {
        return view('user.user-kta');
    }

    public function detail()
    {
        return view('user.detail-user');
    }

    public function schedule()
    {
        $today = Carbon::today()->toDateString();

        //FORMATED $ TODAY 07 JANUARI 2025
        $formattedToday = Carbon::parse($today)->translatedFormat('d M Y');
        $userId = auth()->id(); // ambil user yang login

        $agendas = Agenda::with(['absensis' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])
            ->whereDate('tanggal', $today)
            ->get();

        // Ambil jadwal user yang login
        $schedules = Schedule::where('user_id', auth()->id())
            ->get(['id', 'program_name', 'broadcast_date']);

        // Ambil tanggal yang sudah ada
        $existingDates = $schedules->pluck('broadcast_date')->toArray();

        // Format event untuk FullCalendar (jika nanti mau ditampilkan)
        $events = $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'title' => $schedule->program_name,
                'start' => $schedule->broadcast_date,
                'allDay' => true,
            ];
        });

        $existingss = Absensi::where('user_id', Auth::id())
            ->whereIn('agenda_id', $agendas->pluck('id'))
            ->get();

        // ambil absensi user dan count ada berapa agenda, count sakit, izin, sakit-need-approval , izin-need-approval, tidak hadir, belum absen pakai model Absensi
        $absensiCounts = Absensi::selectRaw('
                COUNT(*) as total,
                SUM(CASE WHEN keterangan = "sakit" THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN keterangan = "hadir" THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN keterangan = "izin" THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN keterangan = "sakit-need-approval" THEN 1 ELSE 0 END) as sakit_need_approval,
                SUM(CASE WHEN keterangan = "izin-need-approval" THEN 1 ELSE 0 END) as izin_need_approval,
                SUM(CASE WHEN keterangan = "tidak hadir" THEN 1 ELSE 0 END) as tidak_hadir,
                SUM(CASE WHEN keterangan = "belum absen" THEN 1 ELSE 0 END) as belum_absen
            ')
            ->where('user_id', auth()->id())
            ->first();

        // Agenda hari ini
        $CountAgendaToday = Agenda::whereDate('tanggal', $today)->count();

        // Agenda sebelumnya (tanggal < hari ini)
        $CountAgendaPrevious = Agenda::whereDate('tanggal', '<', $today)->count();

        // Agenda berikutnya (tanggal > hari ini)
        $CountAgendaNext = Agenda::whereDate('tanggal', '>', $today)->count();


        $absensis = Absensi::with(['user', 'agenda'])
            ->where('user_id', auth()->id())
            ->orderBy('waktu_absen', 'desc')
            ->get();

        // Kirim data ke view
        return view('user.schedule-user', [
            'events'            => $events,
            'disabledDates'     => $existingDates, // ini yang kita pakai di datepicker
            'agendas'           => $agendas,
            'existingss'        => $existingss,
            'absensiCounts'     => $absensiCounts,
            'CountAgendaToday'  => $CountAgendaToday,
            'CountAgendaPrevious' => $CountAgendaPrevious,
            'CountAgendaNext'   => $CountAgendaNext,
            'absensis' => $absensis,
        ]);
    }


    public function storeSchedule(Request $request)
    {
        $request->validate([
            'program_name' => 'required|string|max:255',
            'broadcast_date' => [
                'required',
                'date',
                Rule::unique('schedules')->where(function ($query) {
                    return $query->where('user_id', auth()->id());
                }),
            ],
        ]);


        $schedule = new schedule();
        $schedule->user_id = auth()->id();
        $schedule->program_name = $request->program_name;
        $schedule->broadcast_date = $request->broadcast_date;
        $schedule->save();

        return redirect()->back()->with('success', 'Schedule created successfully!');
    }

    public function destroy($id)
    {
        $schedule = Schedule::where('user_id', auth()->id())->findOrFail($id);
        $schedule->delete();

        return response()->json(['message' => 'Jadwal berhasil dihapus']);
    }
}
