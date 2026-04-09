<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIGANTARA') — Sistem Pemesanan Sisingaan</title>
    <meta name="description" content="@yield('description', 'SIGANTARA - Sistem Informasi Pemesanan Sisingaan Online. Pesan pertunjukan sisingaan untuk acara khitanan dan perayaan Anda.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-navy-900 text-white font-sans min-h-screen" x-data="{ sidebarOpen: false }">

    {{-- Mobile Overlay --}}
    <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black/60 lg:hidden"></div>

    {{-- Sidebar --}}
    @include('components.sidebar')

    {{-- Main Content --}}
    <div class="lg:ml-64 min-h-screen flex flex-col">
        {{-- Navbar --}}
        @include('components.navbar')

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mx-4 mt-4 sm:mx-6">
                @include('components.alert', ['type' => 'success', 'message' => session('success')])
            </div>
        @endif
        @if(session('error'))
            <div class="mx-4 mt-4 sm:mx-6">
                @include('components.alert', ['type' => 'error', 'message' => session('error')])
            </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="border-t border-white/5 px-6 py-4">
            <p class="text-center text-xs text-gray-500">&copy; {{ date('Y') }} SIGANTARA. Sistem Informasi Pemesanan Sisingaan.</p>
        </footer>
    </div>

</body>
</html>
