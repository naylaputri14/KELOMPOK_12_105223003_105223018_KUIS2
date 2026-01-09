<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKamar = Kamar::count();
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $pendapatanBulanIni = Pembayaran::where('status', 'lunas')
            ->whereMonth('tanggal_bayar', $bulanIni)
            ->whereYear('tanggal_bayar', $tahunIni)
            ->sum('jumlah_bayar');

        $totalTunggakan = Pembayaran::where('status', 'tertunggak')->count();

        return view('dashboard.index', [
            'totalKamar' => $totalKamar,
            'kamarTersedia' => $kamarTersedia,
            'kamarTerisi' => $kamarTerisi,
            'pendapatanBulanIni' => $pendapatanBulanIni,
            'totalTunggakan' => $totalTunggakan,
        ]);
    }
}
