<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Jadwal;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPemesanan = Pemesanan::count();
        $totalPelanggan = Pelanggan::count();
        $jadwalMendatang = Jadwal::where('tanggal', '>=', now()->toDateString())
            ->where('status', '!=', 'selesai')
            ->count();
        $pendapatan = Pembayaran::where('status', 'lunas')->sum('total');

        $pemesananTerbaru = Pemesanan::with(['pelanggan.user', 'paket'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPemesanan',
            'totalPelanggan',
            'jadwalMendatang',
            'pendapatan',
            'pemesananTerbaru'
        ));
    }
}
