{{-- Alert Component --}}
{{-- Usage: @include('components.alert', ['type' => 'success', 'message' => 'Berhasil!']) --}}

@php
    $alertClasses = match($type ?? 'info') {
        'success' => 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400',
        'error' => 'bg-red-500/10 border-red-500/20 text-red-400',
        'warning' => 'bg-amber-500/10 border-amber-500/20 text-amber-400',
        'info' => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
        default => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
    };
@endphp

<div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
     class="flex items-center gap-3 px-4 py-3 rounded-xl border {{ $alertClasses }} animate-slide-down">

    @if($type === 'success')
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    @elseif($type === 'error')
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    @elseif($type === 'warning')
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
    @else
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    @endif

    <p class="text-sm flex-1">{{ $message ?? '' }}</p>

    <button @click="show = false" class="shrink-0 p-0.5 rounded hover:bg-white/5 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
</div>
