<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pembayaran;

class DashboardController extends Controller
{
    public function index()
    {
        $pendapatanBulanIni = Pembayaran::where('status', 'lunas')
            ->whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('total');

        $totalPendapatan = Pembayaran::where('status', 'lunas')->sum('total');

        $totalAcara = Pemesanan::where('status', 'selesai')->count();
        $acaraBulanIni = Pemesanan::whereMonth('tanggal_acara', now()->month)
            ->whereYear('tanggal_acara', now()->year)
            ->count();

        $pembayaranTerbaru = Pembayaran::with(['pemesanan.pelanggan.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('owner.dashboard', compact(
            'pendapatanBulanIni',
            'totalPendapatan',
            'totalAcara',
            'acaraBulanIni',
            'pembayaranTerbaru'
        ));
    }
}
