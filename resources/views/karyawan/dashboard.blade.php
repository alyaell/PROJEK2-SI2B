@extends('layouts.app')
@section('title', 'Karyawan Dashboard')
@section('page-title', 'Dashboard Karyawan')
@section('page-subtitle', 'Jadwal tugas Anda')

@section('content')
<div class="space-y-6 animate-fade-in">
    {{-- Today --}}
    <div>
        <h3 class="text-lg font-semibold text-white mb-4 flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Jadwal Hari Ini
        </h3>
        @if($jadwalHariIni->count() > 0)
        <div class="grid gap-3">
            @foreach($jadwalHariIni as $j)
            <div class="glass-gold rounded-xl p-5 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-gold-500/10 flex items-center justify-center text-gold-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div class="flex-1">
                    <p class="text-white font-semibold">{{ $j->acara }}</p>
                    <p class="text-sm text-gray-400">📍 {{ $j->lokasi }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-medium bg-gold-500/10 text-gold-400">{{ ucfirst($j->status) }}</span>
            </div>
            @endforeach
        </div>
        @else
        <div class="glass rounded-xl p-8 text-center">
            <p class="text-gray-500">Tidak ada jadwal hari ini. 🎉</p>
        </div>
        @endif
    </div>

    {{-- Upcoming --}}
    <div>
        <h3 class="text-lg font-semibold text-white mb-4">Jadwal Mendatang</h3>
        @if($jadwalMendatang->count() > 0)
        <div class="grid gap-3">
            @foreach($jadwalMendatang as $j)
            <div class="glass rounded-xl p-4 flex items-center gap-4 hover:bg-white/5 transition-colors">
                <div class="text-center min-w-[50px]">
                    <p class="text-lg font-bold text-white">{{ $j->tanggal->format('d') }}</p>
                    <p class="text-xs text-gray-500 uppercase">{{ $j->tanggal->format('M') }}</p>
                </div>
                <div class="w-px h-10 bg-white/10"></div>
                <div class="flex-1">
                    <p class="text-white font-medium">{{ $j->acara }}</p>
                    <p class="text-xs text-gray-500">📍 {{ $j->lokasi }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="glass rounded-xl p-8 text-center">
            <p class="text-gray-500">Belum ada jadwal mendatang.</p>
        </div>
        @endif
    </div>
</div>
@endsection
