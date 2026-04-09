@extends('layouts.app')
@section('title', 'Pelanggan Dashboard')
@section('page-title', 'Dashboard Saya')
@section('page-subtitle', 'Kelola pemesanan sisingaan Anda')

@section('content')
<div class="space-y-6 animate-fade-in">
    {{-- Welcome --}}
    <div class="glass-gold rounded-2xl p-6 flex flex-col sm:flex-row items-start sm:items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center text-xl font-bold text-navy-900 shadow-lg shadow-gold-500/20">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="flex-1">
            <h3 class="text-lg font-bold text-white">Selamat datang, {{ auth()->user()->name }}! 👋</h3>
            <p class="text-sm text-gray-400">Kelola pemesanan pertunjukan sisingaan Anda dari sini.</p>
        </div>
    </div>

    {{-- Active Orders --}}
    <div>
        <h3 class="text-lg font-semibold text-white mb-4">Pemesanan Aktif</h3>
        @if($pemesananAktif->count() > 0)
        <div class="grid gap-4">
            @foreach($pemesananAktif as $p)
            <div class="glass rounded-2xl p-5 hover:border-gold-500/20 transition-all duration-300">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <p class="text-white font-semibold text-lg">{{ $p->paket->nama ?? 'Paket' }}</p>
                        <p class="text-sm text-gray-400">📅 {{ $p->tanggal_acara->format('d F Y') }}</p>
                        <p class="text-sm text-gray-400">📍 {{ $p->lokasi }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-medium
                        @if($p->status === 'pending') bg-amber-500/10 text-amber-400
                        @else bg-blue-500/10 text-blue-400 @endif">
                        {{ ucfirst($p->status) }}
                    </span>
                </div>
                <div class="flex items-center justify-between pt-3 border-t border-white/5">
                    <p class="text-gold-400 font-bold">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                    @php $bayar = $p->pembayaran->first(); @endphp
                    @if($bayar)
                        <span class="text-xs text-gray-500">Pembayaran: {{ strtoupper($bayar->status) }}</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="glass rounded-2xl p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gold-500/10 flex items-center justify-center">
                <svg class="w-8 h-8 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <p class="text-gray-400 mb-2">Belum ada pemesanan aktif</p>
            <p class="text-sm text-gray-500">Pesan pertunjukan sisingaan untuk acara spesial Anda!</p>
        </div>
        @endif
    </div>

    {{-- History --}}
    @if($riwayatPemesanan->count() > 0)
    <div>
        <h3 class="text-lg font-semibold text-white mb-4">Riwayat Pemesanan</h3>
        <div class="glass rounded-2xl border border-white/10 overflow-hidden">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-gray-500 border-b border-white/5">
                        <th class="px-6 py-3">Paket</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Harga</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($riwayatPemesanan as $p)
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="px-6 py-3 text-white">{{ $p->paket->nama ?? '-' }}</td>
                        <td class="px-6 py-3 text-gray-400">{{ $p->tanggal_acara->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-white">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($p->status === 'selesai') bg-emerald-500/10 text-emerald-400
                                @else bg-red-500/10 text-red-400 @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
