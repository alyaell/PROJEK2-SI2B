{{-- Sidebar Component --}}
@php
    $role = auth()->user()->role ?? 'pelanggan';

    $menus = [
        'admin' => [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'home'],
        ],
        'owner' => [
            ['label' => 'Dashboard', 'route' => 'owner.dashboard', 'icon' => 'home'],
        ],
        'karyawan' => [
            ['label' => 'Dashboard', 'route' => 'karyawan.dashboard', 'icon' => 'home'],
        ],
        'pelanggan' => [
            ['label' => 'Dashboard', 'route' => 'pelanggan.dashboard', 'icon' => 'home'],
        ],
    ];

    $currentMenus = $menus[$role] ?? $menus['pelanggan'];
@endphp

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed top-0 left-0 z-50 w-64 h-screen transition-transform duration-300 ease-in-out lg:translate-x-0">
    <div class="h-full flex flex-col bg-navy-800/95 backdrop-blur-xl border-r border-white/5">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-white/5">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center shadow-lg shadow-gold-500/20">
                <svg class="w-6 h-6 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-bold font-[Poppins] bg-gradient-to-r from-gold-400 to-gold-200 bg-clip-text text-transparent">SIGANTARA</h1>
                <p class="text-[10px] text-gray-400 tracking-wider uppercase">Sisingaan Booking</p>
            </div>
            {{-- Close button (mobile) --}}
            <button @click="sidebarOpen = false" class="ml-auto lg:hidden p-1 rounded-lg hover:bg-white/5 text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Role Badge --}}
        <div class="px-6 py-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wider
                @if($role === 'admin') bg-red-500/10 text-red-400 border border-red-500/20
                @elseif($role === 'owner') bg-purple-500/10 text-purple-400 border border-purple-500/20
                @elseif($role === 'karyawan') bg-blue-500/10 text-blue-400 border border-blue-500/20
                @else bg-gold-500/10 text-gold-400 border border-gold-500/20
                @endif">
                <span class="w-1.5 h-1.5 rounded-full
                    @if($role === 'admin') bg-red-400
                    @elseif($role === 'owner') bg-purple-400
                    @elseif($role === 'karyawan') bg-blue-400
                    @else bg-gold-400
                    @endif"></span>
                {{ ucfirst($role) }}
            </span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto">
            @foreach($currentMenus as $menu)
                <a href="{{ route($menu['route']) }}"
                   class="group flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                          {{ request()->routeIs($menu['route']) ? 'bg-gradient-to-r from-gold-500/15 to-gold-500/5 text-gold-400 shadow-sm' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">

                    @if($menu['icon'] === 'home')
                        <svg class="w-5 h-5 transition-colors {{ request()->routeIs($menu['route']) ? 'text-gold-400' : 'text-gray-500 group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    @elseif($menu['icon'] === 'order')
                        <svg class="w-5 h-5 transition-colors {{ request()->routeIs($menu['route']) ? 'text-gold-400' : 'text-gray-500 group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    @elseif($menu['icon'] === 'calendar')
                        <svg class="w-5 h-5 transition-colors {{ request()->routeIs($menu['route']) ? 'text-gold-400' : 'text-gray-500 group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    @elseif($menu['icon'] === 'users')
                        <svg class="w-5 h-5 transition-colors {{ request()->routeIs($menu['route']) ? 'text-gold-400' : 'text-gray-500 group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    @elseif($menu['icon'] === 'money')
                        <svg class="w-5 h-5 transition-colors {{ request()->routeIs($menu['route']) ? 'text-gold-400' : 'text-gray-500 group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    @elseif($menu['icon'] === 'chart')
                        <svg class="w-5 h-5 transition-colors {{ request()->routeIs($menu['route']) ? 'text-gold-400' : 'text-gray-500 group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    @elseif($menu['icon'] === 'user')
                        <svg class="w-5 h-5 transition-colors {{ request()->routeIs($menu['route']) ? 'text-gold-400' : 'text-gray-500 group-hover:text-gray-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    @endif

                    {{ $menu['label'] }}

                    @if(request()->routeIs($menu['route']))
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-gold-400"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- User Info Bottom --}}
        <div class="border-t border-white/5 p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center text-sm font-bold text-navy-900">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email ?? '' }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-1.5 rounded-lg hover:bg-red-500/10 text-gray-400 hover:text-red-400 transition-colors" title="Logout">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
