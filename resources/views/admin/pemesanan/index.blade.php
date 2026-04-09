@extends('layouts.app')
@section('title', 'Kelola Pemesanan')
@section('page-title', 'Kelola Pemesanan')
@section('page-subtitle', 'Kelola semua pemesanan sisingaan')

@section('content')
<div class="space-y-6 animate-fade-in">

    {{-- Filter Tabs --}}
    <div class="glass rounded-2xl p-2 flex flex-wrap gap-1">
        <a href="{{ route('admin.pemesanan.index') }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ !$status ? 'bg-gold-500/15 text-gold-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            Semua <span class="ml-1 text-xs opacity-70">({{ $counts['semua'] }})</span>
        </a>
        <a href="{{ route('admin.pemesanan.index', ['status' => 'pending']) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ $status === 'pending' ? 'bg-amber-500/15 text-amber-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            Pending <span class="ml-1 text-xs opacity-70">({{ $counts['pending'] }})</span>
        </a>
        <a href="{{ route('admin.pemesanan.index', ['status' => 'dikonfirmasi']) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ $status === 'dikonfirmasi' ? 'bg-blue-500/15 text-blue-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            Dikonfirmasi <span class="ml-1 text-xs opacity-70">({{ $counts['dikonfirmasi'] }})</span>
        </a>
        <a href="{{ route('admin.pemesanan.index', ['status' => 'selesai']) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ $status === 'selesai' ? 'bg-emerald-500/15 text-emerald-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            Selesai <span class="ml-1 text-xs opacity-70">({{ $counts['selesai'] }})</span>
        </a>
        <a href="{{ route('admin.pemesanan.index', ['status' => 'dibatalkan']) }}"
           class="px-4 py-2 rounded-xl text-sm font-medium transition-all {{ $status === 'dibatalkan' ? 'bg-red-500/15 text-red-400' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
            Dibatalkan <span class="ml-1 text-xs opacity-70">({{ $counts['dibatalkan'] }})</span>
        </a>
    </div>

    {{-- Table --}}
    <div class="glass rounded-2xl border border-white/10 overflow-hidden">
        @if($pemesanans->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wider text-gray-500 border-b border-white/5">
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Paket</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Lokasi</th>
                        <th class="px-6 py-4">Harga</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($pemesanans as $p)
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 text-gray-400 font-mono text-xs">#{{ $p->id }}</td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-white font-medium">{{ $p->pelanggan->user->name ?? '-' }}</p>
                                <p class="text-xs text-gray-500">{{ $p->pelanggan->user->email ?? '' }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-white">{{ $p->paket->nama ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-300">{{ $p->tanggal_acara->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <p class="text-gray-300 truncate max-w-[150px]" title="{{ $p->lokasi }}">{{ $p->lokasi }}</p>
                            @if($p->latitude)
                            <p class="text-[10px] text-gray-500">📍 GPS</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-white font-medium">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $p->status_badge }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.pemesanan.show', $p->id) }}"
                                   class="p-1.5 rounded-lg hover:bg-white/10 text-gray-400 hover:text-white transition-colors" title="Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>

                                @if($p->isPending())
                                <form method="POST" action="{{ route('admin.pemesanan.confirm', $p->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-emerald-500/10 text-gray-400 hover:text-emerald-400 transition-colors" title="Konfirmasi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.pemesanan.reject', $p->id) }}" class="inline"
                                      onsubmit="return confirm('Tolak pesanan #{{ $p->id }}?')">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-500/10 text-gray-400 hover:text-red-400 transition-colors" title="Tolak">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </form>
                                @endif

                                @if($p->isDikonfirmasi())
                                <form method="POST" action="{{ route('admin.pemesanan.complete', $p->id) }}" class="inline"
                                      onsubmit="return confirm('Tandai pesanan #{{ $p->id }} selesai?')">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-lg hover:bg-blue-500/10 text-gray-400 hover:text-blue-400 transition-colors" title="Selesai">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-white/5">
            {{ $pemesanans->withQueryString()->links() }}
        </div>
        @else
        <div class="p-12 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-white/5 flex items-center justify-center">
                <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <p class="text-gray-400">Belum ada pemesanan{{ $status ? ' dengan status "' . $status . '"' : '' }}.</p>
        </div>
        @endif
    </div>
</div>
@endsection
