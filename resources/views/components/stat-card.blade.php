{{-- Stat Card Component --}}
{{-- Usage: @include('components.stat-card', ['title' => 'Total', 'value' => 100, 'icon' => 'users', 'color' => 'gold', 'subtitle' => 'optional']) --}}

@php
    $colorClasses = match($color ?? 'gold') {
        'gold' => 'from-gold-500/15 to-gold-600/5 border-gold-500/20 text-gold-400',
        'blue' => 'from-blue-500/15 to-blue-600/5 border-blue-500/20 text-blue-400',
        'green' => 'from-emerald-500/15 to-emerald-600/5 border-emerald-500/20 text-emerald-400',
        'purple' => 'from-purple-500/15 to-purple-600/5 border-purple-500/20 text-purple-400',
        'red' => 'from-red-500/15 to-red-600/5 border-red-500/20 text-red-400',
        default => 'from-gold-500/15 to-gold-600/5 border-gold-500/20 text-gold-400',
    };

    $iconBgClasses = match($color ?? 'gold') {
        'gold' => 'bg-gold-500/10 text-gold-400',
        'blue' => 'bg-blue-500/10 text-blue-400',
        'green' => 'bg-emerald-500/10 text-emerald-400',
        'purple' => 'bg-purple-500/10 text-purple-400',
        'red' => 'bg-red-500/10 text-red-400',
        default => 'bg-gold-500/10 text-gold-400',
    };
@endphp

<div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $colorClasses }} border p-5 transition-all duration-300 hover:scale-[1.02] hover:shadow-lg hover:shadow-black/20">
    {{-- Shimmer Effect --}}
    <div class="absolute inset-0 opacity-0 group-hover:opacity-100 animate-shimmer transition-opacity duration-500"></div>

    <div class="relative flex items-start justify-between">
        <div class="space-y-2">
            <p class="text-xs font-medium uppercase tracking-wider text-gray-400">{{ $title ?? 'Stat' }}</p>
            <p class="text-2xl sm:text-3xl font-bold text-white">{{ $value ?? 0 }}</p>
            @if(isset($subtitle))
                <p class="text-xs text-gray-500">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="w-11 h-11 rounded-xl {{ $iconBgClasses }} flex items-center justify-center">
            @if(($icon ?? '') === 'order')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            @elseif(($icon ?? '') === 'users')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            @elseif(($icon ?? '') === 'calendar')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            @elseif(($icon ?? '') === 'money')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @elseif(($icon ?? '') === 'chart')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            @elseif(($icon ?? '') === 'check')
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            @else
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            @endif
        </div>
    </div>
</div>
