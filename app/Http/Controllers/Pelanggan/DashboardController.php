<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pelanggan = $user->pelanggan;

        $pemesananAktif = collect();
        $riwayatPemesanan = collect();

        if ($pelanggan) {
            $pemesananAktif = Pemesanan::with(['paket', 'pembayaran'])
                ->where('pelanggan_id', $pelanggan->id)
                ->whereIn('status', ['pending', 'dikonfirmasi'])
                ->latest()
                ->get();

            $riwayatPemesanan = Pemesanan::with(['paket', 'pembayaran'])
                ->where('pelanggan_id', $pelanggan->id)
                ->whereIn('status', ['selesai', 'dibatalkan'])
                ->latest()
                ->take(5)
                ->get();
        }

        return view('pelanggan.dashboard', compact(
            'pemesananAktif',
            'riwayatPemesanan'
        ));
    }
}
