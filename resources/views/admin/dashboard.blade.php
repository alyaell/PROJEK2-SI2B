@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Overview sistem SIGANTARA')

@section('content')
<div class="space-y-6 animate-fade-in">
    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @include('components.stat-card', ['title' => 'Total Pemesanan', 'value' => $totalPemesanan, 'icon' => 'order', 'color' => 'gold'])
        @include('components.stat-card', ['title' => 'Total Pelanggan', 'value' => $totalPelanggan, 'icon' => 'users', 'color' => 'blue'])
        @include('components.stat-card', ['title' => 'Jadwal Mendatang', 'value' => $jadwalMendatang, 'icon' => 'calendar', 'color' => 'green'])
        @include('components.stat-card', ['title' => 'Pendapatan', 'value' => 'Rp ' . number_format($pendapatan, 0, ',', '.'), 'icon' => 'money', 'color' => 'purple'])
    </div>

    {{-- Recent Orders --}}
    <div class="glass rounded-2xl border border-white/10 overflow-hidden">
        <div class="px-6 py-4 border-b border-white/5 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-white">Pemesanan Terbaru</h3>
            <span class="text-xs text-gray-500">5 terakhir</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-gray-500 border-b border-white/5">
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Paket</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Harga</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($pemesananTerbaru as $p)
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center text-xs font-bold text-navy-900">
                                    {{ strtoupper(substr($p->pelanggan->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <span class="text-white font-medium">{{ $p->pelanggan->user->name ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-gray-400">{{ $p->paket->nama ?? '-' }}</td>
                        <td class="px-6 py-3 text-gray-400">{{ $p->tanggal_acara->format('d M Y') }}</td>
                        <td class="px-6 py-3 text-white font-medium">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($p->status === 'pending') bg-amber-500/10 text-amber-400
                                @elseif($p->status === 'dikonfirmasi') bg-blue-500/10 text-blue-400
                                @elseif($p->status === 'selesai') bg-emerald-500/10 text-emerald-400
                                @else bg-red-500/10 text-red-400 @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada pemesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
