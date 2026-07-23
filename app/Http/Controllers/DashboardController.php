<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Card
        $totalLaporan = Laporan::count();

        $diproses = Laporan::where('status', 'diproses')->count();

        $selesai = Laporan::where('status', 'selesai')->count();

        $laporanBulanIni = Laporan::whereMonth(
            'created_at',
            now()->month
        )->whereYear(
            'created_at',
            now()->year
        )->count();

        $laporanHariIni = Laporan::whereDate(
            'created_at',
            today()
        )->count();


        // Chart 7 hari terakhir
        $labels = [];
        $values = [];
        $totalLaporanSeminggu = 0;
        for ($i = 6; $i >= 0; $i--) {

            $tanggal = Carbon::today()->subDays($i);

            $labels[] = $tanggal->translatedFormat('D');

            $jumlahLaporan = Laporan::whereDate(
                'created_at',
                $tanggal
            )->count();

            $values[] = $jumlahLaporan;

            $totalLaporanSeminggu += $jumlahLaporan;
        }


        // Laporan terbaru
        $laporanTerbaru = Laporan::latest()
            ->take(5)
            ->get();

        // Laporan hari ini
        $laporanToday = Laporan::whereDate(
            'created_at',
            today()
        )
        ->latest()
        ->take(5)
        ->get();

        return view('dashboard', compact(
            'totalLaporan',
            'totalLaporanSeminggu',
            'diproses',
            'selesai',
            'laporanBulanIni',
            'laporanHariIni',
            'labels',
            'values',
            'laporanTerbaru',
            'laporanToday'
        ));
    }
}
