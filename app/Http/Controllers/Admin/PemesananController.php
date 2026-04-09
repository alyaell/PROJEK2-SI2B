<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $query = Pemesanan::with(['pelanggan.user', 'paket', 'pembayaran'])->latest();

        if ($status && in_array($status, ['pending', 'dikonfirmasi', 'selesai', 'dibatalkan'])) {
            $query->where('status', $status);
        }

        $pemesanans = $query->paginate(15);

        $counts = [
            'semua' => Pemesanan::count(),
            'pending' => Pemesanan::where('status', 'pending')->count(),
            'dikonfirmasi' => Pemesanan::where('status', 'dikonfirmasi')->count(),
            'selesai' => Pemesanan::where('status', 'selesai')->count(),
            'dibatalkan' => Pemesanan::where('status', 'dibatalkan')->count(),
        ];

        return view('admin.pemesanan.index', compact('pemesanans', 'status', 'counts'));
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with(['pelanggan.user', 'paket', 'pembayaran'])->findOrFail($id);

        return view('admin.pemesanan.show', compact('pemesanan'));
    }

    public function confirm($id)
    {
        $pemesanan = Pemesanan::where('status', 'pending')->findOrFail($id);
        $pemesanan->update(['status' => 'dikonfirmasi']);

        // Auto-create jadwal
        Jadwal::create([
            'pemesanan_id' => $pemesanan->id,
            'tanggal' => $pemesanan->tanggal_acara,
            'acara' => 'Sisingaan - ' . ($pemesanan->paket->nama ?? 'Pesanan'),
            'lokasi' => $pemesanan->lokasi,
            'status' => 'dipesan',
        ]);

        return back()->with('success', 'Pemesanan #' . $pemesanan->id . ' berhasil dikonfirmasi.');
    }

    public function complete($id)
    {
        $pemesanan = Pemesanan::where('status', 'dikonfirmasi')->findOrFail($id);
        $pemesanan->update(['status' => 'selesai']);

        // Update jadwal
        if ($pemesanan->jadwal) {
            $pemesanan->jadwal->update(['status' => 'selesai']);
        }

        return back()->with('success', 'Pemesanan #' . $pemesanan->id . ' ditandai selesai.');
    }

    public function reject($id)
    {
        $pemesanan = Pemesanan::where('status', 'pending')->findOrFail($id);
        $pemesanan->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Pemesanan #' . $pemesanan->id . ' telah ditolak.');
    }
}
