<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create()
    {
        $pakets = Paket::active()->orderBy('harga')->get();

        // Get booked dates for calendar
        $bookedDates = Pemesanan::whereIn('status', ['pending', 'dikonfirmasi'])
            ->where('tanggal_acara', '>=', now()->toDateString())
            ->pluck('tanggal_acara')
            ->map(fn($d) => $d->format('Y-m-d'))
            ->countBy()
            ->toArray();

        return view('pelanggan.booking.create', compact('pakets', 'bookedDates'));
    }

    public function checkDate(Request $request)
    {
        $request->validate(['tanggal' => 'required|date']);

        $count = Pemesanan::whereIn('status', ['pending', 'dikonfirmasi'])
            ->where('tanggal_acara', $request->tanggal)
            ->count();

        // Max 3 bookings per day
        $available = $count < 3;

        return response()->json([
            'available' => $available,
            'count' => $count,
            'message' => $available
                ? 'Tanggal tersedia! (' . (3 - $count) . ' slot tersisa)'
                : 'Tanggal sudah penuh. Silakan pilih tanggal lain.',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'paket_id' => 'required|exists:paket,id',
            'tanggal_acara' => 'required|date|after_or_equal:today',
            'lokasi' => 'required|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'alamat_lengkap' => 'nullable|string',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $pelanggan = $user->pelanggan;

        // Auto-create pelanggan if not exists
        if (!$pelanggan) {
            $pelanggan = Pelanggan::create([
                'user_id' => $user->id,
                'alamat' => $request->alamat_lengkap ?? '',
                'no_hp' => $user->phone ?? '',
            ]);
        }

        // Check date availability
        $count = Pemesanan::whereIn('status', ['pending', 'dikonfirmasi'])
            ->where('tanggal_acara', $request->tanggal_acara)
            ->count();

        if ($count >= 3) {
            return back()->with('error', 'Tanggal sudah penuh. Silakan pilih tanggal lain.')->withInput();
        }

        $paket = Paket::findOrFail($request->paket_id);

        $pemesanan = Pemesanan::create([
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paket->id,
            'tanggal_acara' => $request->tanggal_acara,
            'lokasi' => $request->lokasi,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'alamat_lengkap' => $request->alamat_lengkap,
            'harga' => $paket->harga,
            'status' => 'pending',
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('pelanggan.booking.show', $pemesanan->id)
            ->with('success', 'Pemesanan berhasil dibuat! Menunggu konfirmasi admin.');
    }

    public function show($id)
    {
        $user = Auth::user();
        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('pelanggan.dashboard')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $pemesanan = Pemesanan::with(['paket', 'pembayaran'])
            ->where('pelanggan_id', $pelanggan->id)
            ->findOrFail($id);

        return view('pelanggan.booking.show', compact('pemesanan'));
    }

    public function cancel($id)
    {
        $user = Auth::user();
        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('pelanggan.dashboard')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $pemesanan = Pemesanan::where('pelanggan_id', $pelanggan->id)
            ->where('status', 'pending')
            ->findOrFail($id);

        $pemesanan->update(['status' => 'dibatalkan']);

        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Pemesanan berhasil dibatalkan.');
    }
}
