<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Agenda;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AgendaController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        $agendas = Agenda::where('tanggal', '>=', Carbon::now()->subDays(2))
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get()
            ->map(function ($agenda) use ($now) {
                $start = Carbon::parse($agenda->tanggal . ' ' . $agenda->waktu_mulai);
                $end   = Carbon::parse($agenda->tanggal . ' ' . $agenda->waktu_selesai);

                $agenda->isOngoing  = $agenda->is_active && $now->between($start, $end);
                $agenda->isUpcoming = $agenda->is_active && $start->isFuture();
                $agenda->isExpired  = $agenda->is_active && $end->isPast();
                $agenda->isFinished = !$agenda->is_active;

                return $agenda;
            });

        return view('agenda.index', compact('agendas'));
    }




    public function listAgenda(Request $request)
    {
        $start = $request->query('start');
        $end   = $request->query('end');

        $query = Agenda::query();
        if ($start && $end) {
            $query->whereBetween('tanggal', [$start, $end]);
        }

        $events = $query->get()->map(function ($a) {
            // gabungkan tanggal + waktu_mulai
            $startDateTime = $a->waktu_mulai
                ? \Illuminate\Support\Carbon::parse($a->tanggal . ' ' . $a->waktu_mulai)->toIso8601String()
                : \Illuminate\Support\Carbon::parse($a->tanggal)->toIso8601String();

            $endDateTime = $a->waktu_selesai
                ? \Illuminate\Support\Carbon::parse($a->tanggal . ' ' . $a->waktu_selesai)->toIso8601String()
                : null;

            return [
                'id'    => $a->id,
                'title' => $a->title,
                'start' => $startDateTime,
                'end'   => $endDateTime,
                'allDay' => $a->waktu_mulai ? false : true, // kalau ada jam → event bukan allDay
                'extendedProps' => [
                    'description' => $a->description,
                    'location'    => $a->location,
                ],
            ];
        });

        return response()->json($events);
    }

    public function sendAgendaTodayForAll($secret)
    {
        //secret
        $secretKey = env('SECRET_KEY');
        if ($secret !== $secretKey) {
            return response()->json(['error' => 'Unauthorized Ngapain Cok?'], 401);
        }
        $today = Carbon::today()->toDateString();

        //FORMATED $ TODAY 07 JANUARI 2025
        $formattedToday = Carbon::parse($today)->translatedFormat('d M Y');
        // Ambil agenda hari ini
        $agendas = DB::table('agendas')
            ->whereDate('tanggal', $today)
            ->get();

        if ($agendas->isEmpty()) {
            return response()->json(['message' => 'Tidak ada agenda hari ini']);
        }

        // Format pesan
        $message = "Agenda Hari Ini: {$formattedToday}\n";
        foreach ($agendas as $agenda) {
            $message .= "- {$agenda->title} ({$agenda->waktu_mulai} - {$agenda->waktu_selesai}) di {$agenda->location}\n";
        }

        // Kirim ke OneSignal
        $response = Http::withHeaders([
            'Authorization' => 'Basic os_v2_app_csujpmtlerd45jhr4advzlum32knxqawoojewt4zsj5yaczxqhcm6dfbg6lci3qs2nreubbpsoqkubhcpnn6muuilrwnvbr4nzte6vy', // REST API Key
            'Content-Type'  => 'application/json',
        ])->post('https://onesignal.com/api/v1/notifications', [
            "app_id" => "14a897b2-6b24-47ce-a4f1-e0075cae8cde", // App ID
            "included_segments" => ["All"],
            "headings" => ["en" => "Agenda Hari Ini"],
            "contents" => ["en" => $message],
        ]);

        //  looping semua user dan masukkan ke table absensi agenda dan juga ambil agendanya
        $users = User::all();
        foreach ($agendas as $agenda) {
            foreach ($users as $user) {
                Absensi::firstOrCreate(
                    [
                        'agenda_id' => $agenda->id,
                        'user_id'   => $user->id,
                    ],
                    [
                        'user_name'   => $user->name,
                        'keterangan'  => 'Belum Absen',
                        'waktu_absen' => null,
                    ]
                );
            }
        }


        foreach ($agendas as $agenda) {
            DB::table('agendas')
                ->where('id', $agenda->id)
                ->update(['is_active' => 1]);
        }

        return response()->json($response->json());
    }

    // route untuk post sementa
    public function storeTemporary(Request $request)
    {
        $agendas = Agenda::whereNull('uid')
            ->orWhere('uid', '')
            ->get();

        foreach ($agendas as $agenda) {
            $agenda->uid = (string) Str::uuid();
            $agenda->save();
        }

        return response()->json(['message' => 'UID kosong berhasil diisi dengan unik!']);
    }


    public function create()
    {
        return view('agenda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'waktu_mulai' => 'required|date_format:H:i', // <- ganti date menjadi date_format:H:i
            'waktu_selesai' => 'nullable|date_format:H:i|after_or_equal:waktu_mulai',
            'tanggal' => 'required|date',
            'is_active' => 'boolean',
        ]);

        $existingAgenda = Agenda::where('tanggal', $request->tanggal)
            ->where(function ($query) use ($request) {
                $query->whereBetween('waktu_mulai', [$request->waktu_mulai, $request->waktu_selesai])
                    ->orWhereBetween('waktu_selesai', [$request->waktu_mulai, $request->waktu_selesai])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('waktu_mulai', '<=', $request->waktu_mulai)
                            ->where('waktu_selesai', '>=', $request->waktu_selesai);
                    });
            })
            ->first();

        if ($existingAgenda) {
            return redirect()->route('admin.agenda.index')->with('error', 'Gagal Menambahkan Agenda.Agenda tumpang tindih dengan agenda lain.');
        }

        Agenda::create([
            'user_id' => Auth::id(),
            'uid' => (string) Str::uuid(),
            'title' => $request->title,
            'description' => $request->description,
            'tanggal' => $request->tanggal,
            'location' => $request->location,
            'latitude' => $request->latitude,   // tambahkan latitude
            'longitude' => $request->longitude, // tambahkan longitude
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'is_active' => false, // default false
        ]);


        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan!');
    }





    public function show($uid)
    {
        // Cari agenda berdasarkan uid
        $dataAgenda = Agenda::where('uid', $uid)->first();

        if (!$dataAgenda) {
            abort(404, 'Agenda tidak ditemukan');
        }

        // Ambil tanggal dan waktu sekarang
        $now = now(); // Carbon instance

        // Cek tanggal
        if ($now->toDateString() !== \Carbon\Carbon::parse($dataAgenda->tanggal)->toDateString()) {
            return redirect()->back()->with('error', 'Bukan waktunya absen untuk agenda ini');
        }

        // Cek jam
        $waktuMulai = \Carbon\Carbon::parse($dataAgenda->waktu_mulai);
        $waktuSelesai = \Carbon\Carbon::parse($dataAgenda->waktu_selesai);

        if (!($now->between($waktuMulai, $waktuSelesai))) {
            return redirect()->back()->with('error', 'Bukan waktunya absen untuk agenda ini');
        }

        // Jika lolos semua cek, tampilkan view absensi
        return view('agenda.absensi', compact('dataAgenda'));
    }

    public function edit(Agenda $agenda)
    {
        return view('agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'title' => 'required|string',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'nullable|date|after_or_equal:waktu_mulai',
        ]);

        $agenda->update($request->all());

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diupdate!');
    }

    public function destroy(Agenda $agenda)
    {
        $this->authorize('delete-agenda'); // pakai Laravel Gate/Policy
        $agenda->delete();
        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil dihapus!');
    }
}
