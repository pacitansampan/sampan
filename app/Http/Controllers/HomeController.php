<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Agenda;
use App\Models\schedule;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('guest.home');
    }

    public function detail()
    {
        return view('guest.detail');
    }

    public function info()
    {
        $userId = Auth::id();

        // ambil agenda dari 7 hari ke belakang sampai 30 hari ke depan
        $agendas = Agenda::whereDate('tanggal', '>=', Carbon::today()->subDays(7))
            ->whereDate('tanggal', '<=', Carbon::today()->addDays(30))
            ->orderBy('tanggal', 'asc')
            ->get();

        // ambil semua schedule user
        $schedules = Schedule::where('user_id', $userId)->get();

        // event gabungan untuk kalender
        $events = [];

        foreach ($agendas as $agenda) {
            $events[] = [
                'id'    => 'agenda-' . $agenda->id,
                'title' => $agenda->title,
                'start' => $agenda->tanggal . 'T' . $agenda->waktu_mulai,
                'end'   => $agenda->tanggal . 'T' . $agenda->waktu_selesai,
                'backgroundColor' => '#28a745', // hijau
                'borderColor'     => '#28a745',
                'textColor'       => '#fff',
                'allDay' => false,
            ];
        }


        foreach ($schedules as $schedule) {
            $events[] = [
                'id'    => 'schedule-' . $schedule->id,
                'title' => $schedule->program_name,
                'start' => $schedule->broadcast_date, // kalau ini full-day memang bisa pakai allDay
                'color' => '#FFA500',
                'textColor'       => '#000',
                'allDay' => true,
            ];
        }

        // hitung absensi per agenda
        $absensiCounts = Absensi::selectRaw('agenda_id, count(*) as total')
            ->groupBy('agenda_id')
            ->pluck('total', 'agenda_id');

        // hitung jumlah schedule per user
        $scheduleCounts = Schedule::selectRaw('user_id, count(*) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        // ambil tanggal agenda yang sudah diambil user
        $existingDates = Absensi::where('user_id', $userId)
            ->with('agenda')
            ->get()
            ->pluck('agenda.tanggal')
            ->filter()
            ->map(fn($tanggal) => Carbon::parse($tanggal)->toDateString())
            ->toArray();

        // supaya tidak error di view
        $disabledDates = $existingDates;

        // absensi user di agenda yang tampil
        $existingss = Absensi::where('user_id', $userId)
            ->whereIn('agenda_id', $agendas->pluck('id'))
            ->get();

        return view('user.info-user', [
            'agendas'        => $agendas,
            'events'         => $events,
            'disabledDates'  => $disabledDates,
            'existingss'     => $existingss,
            'absensiCounts'  => $absensiCounts,
            'scheduleCounts' => $scheduleCounts,
        ]);
    }





    public function infoProfile()
    {
        $userActive = User::where('status', 'active')->count();
        $userInactive = User::where('status', 'inactive')->count();
        $userTotal = User::count();


        $activeSessions = DB::table('sessions')
            ->where('last_activity', '>', now()->subMinutes(5)->timestamp) // pakai ->timestamp
            ->whereNotNull('user_id')
            ->count();
        return view('user.info-user-profile', compact('userActive', 'userInactive', 'userTotal', 'activeSessions'));
    }

    public function allUsers()
    {
        $sessions = DB::table('sessions')
            ->select('user_id', DB::raw('MAX(last_activity) as last_activity'))
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->pluck('last_activity', 'user_id');

        //ambil user yang tidak mempunya role admin dan super-admin relasi dengan spatie

        $users = User::whereDoesntHave('roles', function ($query) {
            $query->whereIn('name', ['admin', 'super-admin']);
        })->orderBy('updated_at', 'desc')->get();

        foreach ($users as $user) {
            if (isset($sessions[$user->id])) {
                $user->last_activity = \Carbon\Carbon::createFromTimestamp($sessions[$user->id]);
                $user->is_online = $sessions[$user->id] > now()->subMinutes(5)->timestamp;
            } else {
                $user->last_activity = null;
                $user->is_online = false;
            }
        }

        // urutkan user: online dulu, lalu offline
        $users = $users->sortByDesc('is_online')
            ->values(); // reset key biar rapi

        return view('user.alluser', compact('users'));
    }


    public function search()
    {
        return view('guest.search');
    }

    public function searchmember(Request $request)
    {
        $keyword = $request->get('q');

        $members = User::where('uid', $keyword) // cari langsung UID
            ->orWhere('name', 'like', "%{$keyword}%")
            ->get();

        return response()->json($members);
    }
}
