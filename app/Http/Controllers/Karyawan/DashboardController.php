<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;

class DashboardController extends Controller
{
    public function index()
    {
        $jadwalHariIni = Jadwal::where('tanggal', now()->toDateString())->get();

        $jadwalMendatang = Jadwal::where('tanggal', '>', now()->toDateString())
            ->where('status', '!=', 'selesai')
            ->orderBy('tanggal')
            ->take(10)
            ->get();

        return view('karyawan.dashboard', compact(
            'jadwalHariIni',
            'jadwalMendatang'
        ));
    }
}
