@extends('layouts.app')
@section('title', 'Owner Dashboard')
@section('page-title', 'Dashboard Owner')
@section('page-subtitle', 'Monitoring pendapatan & statistik')

@section('content')
<div class="space-y-6 animate-fade-in">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @include('components.stat-card', ['title' => 'Pendapatan Bulan Ini', 'value' => 'Rp ' . number_format($pendapatanBulanIni, 0, ',', '.'), 'icon' => 'money', 'color' => 'gold'])
        @include('components.stat-card', ['title' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'), 'icon' => 'chart', 'color' => 'purple'])
        @include('components.stat-card', ['title' => 'Total Acara Selesai', 'value' => $totalAcara, 'icon' => 'check', 'color' => 'green'])
        @include('components.stat-card', ['title' => 'Acara Bulan Ini', 'value' => $acaraBulanIni, 'icon' => 'calendar', 'color' => 'blue'])
    </div>

    <div class="glass rounded-2xl border border-white/10 overflow-hidden">
        <div class="px-6 py-4 border-b border-white/5">
            <h3 class="text-lg font-semibold text-white">Pembayaran Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-gray-500 border-b border-white/5">
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Metode</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($pembayaranTerbaru as $b)
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="px-6 py-3 text-white">{{ $b->pemesanan->pelanggan->user->name ?? '-' }}</td>
                        <td class="px-6 py-3 text-gray-400">{{ ucfirst(str_replace('_', ' ', $b->metode)) }}</td>
                        <td class="px-6 py-3 text-white font-medium">Rp {{ number_format($b->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($b->status === 'lunas') bg-emerald-500/10 text-emerald-400
                                @elseif($b->status === 'dp') bg-amber-500/10 text-amber-400
                                @else bg-red-500/10 text-red-400 @endif">
                                {{ strtoupper($b->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-gray-400">{{ $b->tanggal_bayar?->format('d M Y') ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
