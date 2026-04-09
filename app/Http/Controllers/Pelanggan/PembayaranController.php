<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function create($pemesananId)
    {
        $user = Auth::user();
        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('pelanggan.dashboard')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $pemesanan = Pemesanan::with(['paket', 'pembayaran'])
            ->where('pelanggan_id', $pelanggan->id)
            ->where('status', 'dikonfirmasi')
            ->findOrFail($pemesananId);

        return view('pelanggan.pembayaran.create', compact('pemesanan'));
    }

    public function store(Request $request, $pemesananId)
    {
        $user = Auth::user();
        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('pelanggan.dashboard')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $pemesanan = Pemesanan::where('pelanggan_id', $pelanggan->id)
            ->where('status', 'dikonfirmasi')
            ->findOrFail($pemesananId);

        $request->validate([
            'metode' => 'required|in:transfer_bank,e_wallet,tunai',
            'total' => 'required|numeric|min:1',
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tipe' => 'required|in:dp,lunas',
        ]);

        // Store bukti bayar
        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        Pembayaran::create([
            'pemesanan_id' => $pemesanan->id,
            'metode' => $request->metode,
            'total' => $request->total,
            'status' => $request->tipe,
            'bukti_bayar' => $path,
            'tanggal_bayar' => now(),
        ]);

        return redirect()->route('pelanggan.booking.show', $pemesanan->id)
            ->with('success', 'Bukti pembayaran berhasil diupload! Menunggu verifikasi admin.');
    }
}
