@extends('layouts.app')
@section('title', 'Detail Pemesanan #' . $pemesanan->id)
@section('page-title', 'Detail Pemesanan')
@section('page-subtitle', 'Informasi lengkap pemesanan Anda')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">

    {{-- Back Button --}}
    <a href="{{ route('pelanggan.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gold-400 transition-colors group">
        <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Dashboard
    </a>

    {{-- Status Progress --}}
    <div class="glass rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-white">Pesanan #{{ $pemesanan->id }}</h3>
            <span class="px-3 py-1 rounded-full text-xs font-semibold border {{ $pemesanan->status_badge }}">
                {{ ucfirst($pemesanan->status) }}
            </span>
        </div>

        {{-- Progress Bar --}}
        @php
            $statusSteps = ['pending', 'dikonfirmasi', 'selesai'];
            $currentIndex = array_search($pemesanan->status, $statusSteps);
            if ($currentIndex === false) $currentIndex = -1;
        @endphp
        @if($pemesanan->status !== 'dibatalkan')
        <div class="flex items-center gap-2 mt-4">
            @foreach(['Pending', 'Dikonfirmasi', 'Selesai'] as $i => $label)
            <div class="flex-1">
                <div class="h-1.5 rounded-full transition-all {{ $currentIndex >= $i ? 'bg-gold-500' : 'bg-white/10' }}"></div>
                <p class="text-[11px] mt-1.5 {{ $currentIndex >= $i ? 'text-gold-400' : 'text-gray-500' }}">{{ $label }}</p>
            </div>
            @endforeach
        </div>
        @else
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20 mt-4">
            <p class="text-sm text-red-400">Pesanan ini telah dibatalkan.</p>
        </div>
        @endif
    </div>

    {{-- Order Details --}}
    <div class="grid md:grid-cols-2 gap-6">
        {{-- Paket Info --}}
        <div class="glass rounded-2xl p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-gold-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Paket</p>
                    <p class="text-white font-semibold">{{ $pemesanan->paket->nama ?? '-' }}</p>
                </div>
            </div>
            <p class="text-2xl font-bold text-gold-400">Rp {{ number_format($pemesanan->harga, 0, ',', '.') }}</p>

            @if($pemesanan->paket && $pemesanan->paket->inklusi)
            <ul class="mt-4 space-y-1.5">
                @foreach($pemesanan->paket->inklusi as $item)
                <li class="flex items-center gap-2 text-xs text-gray-400">
                    <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ $item }}
                </li>
                @endforeach
            </ul>
            @endif
        </div>

        {{-- Schedule Info --}}
        <div class="glass rounded-2xl p-6">
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Tanggal Acara</p>
                        <p class="text-white font-semibold">{{ $pemesanan->tanggal_acara->translatedFormat('l, d F Y') }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Lokasi</p>
                        <p class="text-white font-semibold">{{ $pemesanan->lokasi }}</p>
                        @if($pemesanan->alamat_lengkap)
                        <p class="text-xs text-gray-400 mt-0.5">{{ $pemesanan->alamat_lengkap }}</p>
                        @endif
                    </div>
                </div>

                @if($pemesanan->catatan)
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wider">Catatan</p>
                        <p class="text-sm text-gray-300">{{ $pemesanan->catatan }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Map --}}
    @if($pemesanan->latitude && $pemesanan->longitude)
    <div class="glass rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-white mb-3">Lokasi di Peta</h3>
        <div id="detail-map" class="w-full h-64 rounded-xl border border-white/10 overflow-hidden"></div>
    </div>
    @endif

    {{-- Payment Info --}}
    <div class="glass rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-white mb-4">Informasi Pembayaran</h3>

        <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-gray-400">Total Harga</span>
            <span class="text-white font-semibold">Rp {{ number_format($pemesanan->harga, 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm text-gray-400">Sudah Dibayar</span>
            <span class="text-emerald-400 font-semibold">Rp {{ number_format($pemesanan->total_dibayar, 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between pt-3 border-t border-white/5">
            <span class="text-sm text-gray-400 font-medium">Sisa Pembayaran</span>
            <span class="text-gold-400 font-bold text-lg">Rp {{ number_format($pemesanan->sisa_bayar, 0, ',', '.') }}</span>
        </div>

        {{-- Payment Action --}}
        @if($pemesanan->status === 'dikonfirmasi' && $pemesanan->sisa_bayar > 0)
        <div class="mt-4">
            <a href="{{ route('pelanggan.pembayaran.create', $pemesanan->id) }}"
               class="block w-full text-center py-3 rounded-xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 font-bold text-sm
                      hover:from-gold-400 hover:to-gold-500 transform hover:scale-[1.01] transition-all duration-200 shadow-lg shadow-gold-500/20">
                Upload Bukti Pembayaran
            </a>
        </div>
        @endif

        {{-- Payment History --}}
        @if($pemesanan->pembayaran->count() > 0)
        <div class="mt-4 pt-4 border-t border-white/5">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-3">Riwayat Pembayaran</p>
            <div class="space-y-2">
                @foreach($pemesanan->pembayaran as $bayar)
                <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                    <div>
                        <p class="text-sm text-white">Rp {{ number_format($bayar->total, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $bayar->metode)) }} · {{ $bayar->tanggal_bayar?->format('d M Y') ?? '-' }}</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold
                        @if($bayar->status === 'lunas') bg-emerald-500/10 text-emerald-400
                        @elseif($bayar->status === 'dp') bg-blue-500/10 text-blue-400
                        @elseif($bayar->status === 'pending') bg-amber-500/10 text-amber-400
                        @else bg-red-500/10 text-red-400
                        @endif">{{ strtoupper($bayar->status) }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Cancel Button --}}
    @if($pemesanan->isPending())
    <div class="flex justify-end">
        <form method="POST" action="{{ route('pelanggan.booking.cancel', $pemesanan->id) }}"
              onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
            @csrf
            <button type="submit" class="px-6 py-2.5 rounded-xl border border-red-500/20 text-red-400 text-sm font-medium hover:bg-red-500/10 transition-colors">
                Batalkan Pesanan
            </button>
        </form>
    </div>
    @endif
</div>

@if($pemesanan->latitude && $pemesanan->longitude)
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('detail-map').setView([{{ $pemesanan->latitude }}, {{ $pemesanan->longitude }}], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);
    L.marker([{{ $pemesanan->latitude }}, {{ $pemesanan->longitude }}]).addTo(map)
        .bindPopup('<strong>{{ addslashes($pemesanan->lokasi) }}</strong>').openPopup();
});
</script>
@endif
@endsection
