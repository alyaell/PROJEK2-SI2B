@extends('layouts.app')
@section('title', 'Detail Pemesanan #' . $pemesanan->id)
@section('page-title', 'Detail Pemesanan')
@section('page-subtitle', 'Detail lengkap pemesanan pelanggan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">

    {{-- Back --}}
    <a href="{{ route('admin.pemesanan.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gold-400 transition-colors group">
        <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>

    {{-- Header --}}
    <div class="glass rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Pesanan #{{ $pemesanan->id }}</h2>
            <p class="text-sm text-gray-400 mt-1">Dibuat: {{ $pemesanan->created_at->translatedFormat('d F Y, H:i') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-4 py-1.5 rounded-full text-xs font-semibold border {{ $pemesanan->status_badge }}">
                {{ ucfirst($pemesanan->status) }}
            </span>

            @if($pemesanan->isPending())
            <form method="POST" action="{{ route('admin.pemesanan.confirm', $pemesanan->id) }}">
                @csrf
                <button type="submit" class="px-4 py-1.5 rounded-xl bg-emerald-500/10 text-emerald-400 text-xs font-semibold hover:bg-emerald-500/20 transition-colors">
                    ✓ Konfirmasi
                </button>
            </form>
            <form method="POST" action="{{ route('admin.pemesanan.reject', $pemesanan->id) }}" onsubmit="return confirm('Tolak pesanan ini?')">
                @csrf
                <button type="submit" class="px-4 py-1.5 rounded-xl bg-red-500/10 text-red-400 text-xs font-semibold hover:bg-red-500/20 transition-colors">
                    ✕ Tolak
                </button>
            </form>
            @endif

            @if($pemesanan->isDikonfirmasi())
            <form method="POST" action="{{ route('admin.pemesanan.complete', $pemesanan->id) }}" onsubmit="return confirm('Tandai selesai?')">
                @csrf
                <button type="submit" class="px-4 py-1.5 rounded-xl bg-blue-500/10 text-blue-400 text-xs font-semibold hover:bg-blue-500/20 transition-colors">
                    ✓ Tandai Selesai
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        {{-- Customer --}}
        <div class="glass rounded-2xl p-6">
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Data Pelanggan</h3>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center text-sm font-bold text-navy-900">
                        {{ strtoupper(substr($pemesanan->pelanggan->user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-white font-medium">{{ $pemesanan->pelanggan->user->name ?? '-' }}</p>
                        <p class="text-xs text-gray-400">{{ $pemesanan->pelanggan->user->email ?? '' }}</p>
                    </div>
                </div>
                @if($pemesanan->pelanggan->no_hp)
                <p class="text-sm text-gray-300">📱 {{ $pemesanan->pelanggan->no_hp }}</p>
                @endif
                @if($pemesanan->pelanggan->alamat)
                <p class="text-sm text-gray-300">🏠 {{ $pemesanan->pelanggan->alamat }}</p>
                @endif
            </div>
        </div>

        {{-- Order Detail --}}
        <div class="glass rounded-2xl p-6">
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Detail Pesanan</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-400">Paket</span>
                    <span class="text-white font-medium">{{ $pemesanan->paket->nama ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-400">Tanggal Acara</span>
                    <span class="text-white">{{ $pemesanan->tanggal_acara->translatedFormat('d F Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-400">Harga</span>
                    <span class="text-gold-400 font-bold">Rp {{ number_format($pemesanan->harga, 0, ',', '.') }}</span>
                </div>
                @if($pemesanan->catatan)
                <div class="pt-3 border-t border-white/5">
                    <p class="text-xs text-gray-500 mb-1">Catatan:</p>
                    <p class="text-sm text-gray-300">{{ $pemesanan->catatan }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Location --}}
    <div class="glass rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Lokasi Acara</h3>
        <p class="text-white font-medium mb-1">{{ $pemesanan->lokasi }}</p>
        @if($pemesanan->alamat_lengkap)
        <p class="text-sm text-gray-400 mb-4">{{ $pemesanan->alamat_lengkap }}</p>
        @endif

        @if($pemesanan->latitude && $pemesanan->longitude)
        <div id="admin-map" class="w-full h-72 rounded-xl border border-white/10 overflow-hidden mb-3"></div>
        <div class="flex items-center justify-between">
            <p class="text-xs text-gray-500">📍 {{ $pemesanan->latitude }}, {{ $pemesanan->longitude }}</p>
            <a href="https://www.google.com/maps?q={{ $pemesanan->latitude }},{{ $pemesanan->longitude }}" target="_blank"
               class="text-xs text-blue-400 hover:text-blue-300 transition-colors">Buka di Google Maps ↗</a>
        </div>
        @else
        <p class="text-sm text-gray-500">Tidak ada koordinat GPS</p>
        @endif
    </div>

    {{-- Payment Info --}}
    <div class="glass rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Pembayaran</h3>
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-400">Total</span>
            <span class="text-white font-semibold">Rp {{ number_format($pemesanan->harga, 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-400">Dibayar</span>
            <span class="text-emerald-400 font-semibold">Rp {{ number_format($pemesanan->total_dibayar, 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between pt-2 border-t border-white/5">
            <span class="text-sm text-gray-400 font-medium">Sisa</span>
            <span class="text-gold-400 font-bold">Rp {{ number_format($pemesanan->sisa_bayar, 0, ',', '.') }}</span>
        </div>

        @if($pemesanan->pembayaran->count() > 0)
        <div class="mt-4 pt-4 border-t border-white/5 space-y-2">
            @foreach($pemesanan->pembayaran as $bayar)
            <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                <div>
                    <p class="text-sm text-white">Rp {{ number_format($bayar->total, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $bayar->metode)) }} · {{ $bayar->tanggal_bayar?->format('d M Y') ?? '-' }}</p>
                </div>
                <div class="flex items-center gap-2">
                    @if($bayar->bukti_bayar)
                    <a href="{{ asset('storage/' . $bayar->bukti_bayar) }}" target="_blank" class="text-xs text-blue-400 hover:text-blue-300">Lihat Bukti</a>
                    @endif
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold
                        @if($bayar->status === 'lunas') bg-emerald-500/10 text-emerald-400
                        @elseif($bayar->status === 'dp') bg-blue-500/10 text-blue-400
                        @elseif($bayar->status === 'pending') bg-amber-500/10 text-amber-400
                        @else bg-red-500/10 text-red-400
                        @endif">{{ strtoupper($bayar->status) }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

@if($pemesanan->latitude && $pemesanan->longitude)
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('admin-map').setView([{{ $pemesanan->latitude }}, {{ $pemesanan->longitude }}], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors', maxZoom: 19,
    }).addTo(map);
    L.marker([{{ $pemesanan->latitude }}, {{ $pemesanan->longitude }}]).addTo(map)
        .bindPopup('<strong>{{ addslashes($pemesanan->lokasi) }}</strong><br>{{ addslashes($pemesanan->alamat_lengkap ?? "") }}').openPopup();
});
</script>
@endif
@endsection
