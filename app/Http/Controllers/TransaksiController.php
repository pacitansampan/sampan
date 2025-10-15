<?php

namespace App\Http\Controllers;

use App\Models\transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
	public function index(Request $request)
	{
		$pendapatanHariIni = Transaksi::whereDate('tanggal', today())
			->where('jenis', 'pendapatan')
			->sum('jumlah');

		$pengeluaranHariIni = Transaksi::whereDate('tanggal', today())
			->where('jenis', 'pengeluaran')
			->sum('jumlah');

		$pendapatanBulanIni = Transaksi::whereMonth('tanggal', now()->month)
			->whereYear('tanggal', now()->year)
			->where('jenis', 'pendapatan')
			->sum('jumlah');

		$pengeluaranBulanIni = Transaksi::whereMonth('tanggal', now()->month)
			->whereYear('tanggal', now()->year)
			->where('jenis', 'pengeluaran')
			->sum('jumlah');

		$periode = $request->get('periode', now()->format('Y-m'));
		[$tahun, $bulan] = explode('-', $periode);

		$transaksi = Transaksi::with('user')
			->whereYear('tanggal', $tahun)
			->whereMonth('tanggal', $bulan)
			->get();

		// ----------------------------
		// Statistik Mingguan
		// ----------------------------
		$statistikMingguan = Transaksi::select(
			DB::raw('WEEK(tanggal, 1) as minggu'),
			'jenis',
			DB::raw('SUM(jumlah) as total')
		)
			->whereYear('tanggal', $tahun)
			->whereMonth('tanggal', $bulan)
			->groupBy('minggu', 'jenis')
			->orderBy('minggu')
			->get();

		$weeksInMonth = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->weekOfMonth;
		$weeklyPendapatan = array_fill(1, $weeksInMonth, 0);
		$weeklyPengeluaran = array_fill(1, $weeksInMonth, 0);

		foreach ($statistikMingguan as $row) {
			$weekOfMonth = Carbon::createFromDate($tahun, $bulan, 1)
				->startOfMonth()
				->addWeeks($row->minggu - Carbon::createFromDate($tahun, $bulan, 1)->week)
				->weekOfMonth;

			if ($row->jenis === 'pendapatan') {
				$weeklyPendapatan[$weekOfMonth] = (float) $row->total;
			} else {
				$weeklyPengeluaran[$weekOfMonth] = (float) $row->total;
			}
		}

		// ----------------------------
		// Statistik Bulanan (setahun)
		// ----------------------------
		$statistikBulanan = Transaksi::select(
			DB::raw('MONTH(tanggal) as bulan'),
			'jenis',
			DB::raw('SUM(jumlah) as total')
		)
			->whereYear('tanggal', $tahun)
			->groupBy('bulan', 'jenis')
			->orderBy('bulan')
			->get();

		// Siapkan array 12 bulan (default 0)
		$monthlyPendapatan = array_fill(1, 12, 0);
		$monthlyPengeluaran = array_fill(1, 12, 0);

		foreach ($statistikBulanan as $row) {
			if ($row->jenis === 'pendapatan') {
				$monthlyPendapatan[$row->bulan] = (float) $row->total;
			} else {
				$monthlyPengeluaran[$row->bulan] = (float) $row->total;
			}
		}

		$bulanIni = Carbon::now()->month;
		$tahunIni = Carbon::now()->year;


		$bulanIni = date('m');
		$tahunIni = date('Y');
		$bulanKemarin = date('m', strtotime('-1 month'));
		$tahunKemarin = date('Y', strtotime('-1 month'));

		// Ambil pendapatan bulan ini & kemarin
		$pendapatanBulanIni = Transaksi::where('jenis', 'pendapatan')
			->whereMonth('tanggal', $bulanIni)
			->whereYear('tanggal', $tahunIni)
			->sum('jumlah');

		$pendapatanBulanKemarin = Transaksi::where('jenis', 'pendapatan')
			->whereMonth('tanggal', $bulanKemarin)
			->whereYear('tanggal', $tahunKemarin)
			->sum('jumlah');

		// Ambil pengeluaran bulan ini & kemarin
		$pengeluaranBulanIni = Transaksi::where('jenis', 'pengeluaran')
			->whereMonth('tanggal', $bulanIni)
			->whereYear('tanggal', $tahunIni)
			->sum('jumlah');

		$pengeluaranBulanKemarin = Transaksi::where('jenis', 'pengeluaran')
			->whereMonth('tanggal', $bulanKemarin)
			->whereYear('tanggal', $tahunKemarin)
			->sum('jumlah');

		// Hitung persentase pendapatan
		$persentasePendapatan = 0;
		if ($pendapatanBulanKemarin > 0) {
			$persentasePendapatan = (($pendapatanBulanIni - $pendapatanBulanKemarin) / $pendapatanBulanKemarin) * 100;
		}

		// Hitung persentase pengeluaran
		$persentasePengeluaran = 0;
		if ($pengeluaranBulanKemarin > 0) {
			$persentasePengeluaran = (($pengeluaranBulanIni - $pengeluaranBulanKemarin) / $pengeluaranBulanKemarin) * 100;
		}




		return view('transaksi.index', compact(
			'transaksi',
			'pendapatanHariIni',
			'pengeluaranHariIni',
			'pendapatanBulanIni',
			'pengeluaranBulanIni',
			'periode',
			'weeklyPendapatan',
			'weeklyPengeluaran',
			'monthlyPendapatan',
			'monthlyPengeluaran',
			'persentasePendapatan',
			'persentasePengeluaran'
		));
	}



	public function store(Request $request)
	{
		$validated = $request->validate([
			'keterangan' => 'required|string|max:255',
			'jenis'      => 'required|in:pendapatan,pengeluaran',
			'jumlah'     => 'required|numeric',
			'tanggal'    => 'required|date',
		]);

		$validated['user_id'] = auth()->id();

		Transaksi::create($validated);

		return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan.');
	}

	public function update(Request $request, $id)
	{
		$transaksi = Transaksi::findOrFail($id);
		$transaksi->update($request->all());

		return redirect()->back()->with('success', 'Transaksi berhasil diperbarui');
	}

	public function destroy($id)
	{
		$transaksi = Transaksi::findOrFail($id);
		$transaksi->delete();

		return redirect()->back()->with('success', 'Transaksi berhasil dihapus');
	}
}
