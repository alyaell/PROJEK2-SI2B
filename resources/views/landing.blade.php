<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGANTARA — Sistem Pemesanan Sisingaan Online</title>
    <meta name="description" content="SIGANTARA - Pesan pertunjukan sisingaan untuk acara khitanan dan perayaan Anda. Booking online mudah dan cepat.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-navy-900 text-white font-sans">

{{-- NAVBAR --}}
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" x-data="{ scrolled: false, mobileOpen: false }" @scroll.window="scrolled = window.scrollY > 50">
    <div :class="scrolled ? 'bg-navy-900/95 backdrop-blur-xl border-b border-white/5 shadow-lg' : 'bg-transparent'" class="transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center shadow-lg shadow-gold-500/20">
                        <svg class="w-6 h-6 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    </div>
                    <span class="text-xl font-bold font-[Poppins] bg-gradient-to-r from-gold-400 to-gold-200 bg-clip-text text-transparent">SIGANTARA</span>
                </div>
                <div class="hidden md:flex items-center gap-8">
                    <a href="#tentang" class="text-sm text-gray-300 hover:text-gold-400 transition-colors">Tentang</a>
                    <a href="#paket" class="text-sm text-gray-300 hover:text-gold-400 transition-colors">Paket</a>
                    <a href="#alur" class="text-sm text-gray-300 hover:text-gold-400 transition-colors">Cara Pesan</a>
                </div>
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-300 hover:text-white transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 text-sm font-semibold hover:from-gold-400 hover:to-gold-500 transform hover:scale-105 transition-all duration-200 shadow-lg shadow-gold-500/20">Daftar</a>
                </div>
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-xl hover:bg-white/5 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>
        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-transition class="md:hidden border-t border-white/5 bg-navy-900/95 backdrop-blur-xl px-4 py-4 space-y-3">
            <a href="#tentang" class="block text-sm text-gray-300 py-2">Tentang</a>
            <a href="#paket" class="block text-sm text-gray-300 py-2">Paket</a>
            <a href="#alur" class="block text-sm text-gray-300 py-2">Cara Pesan</a>
            <div class="flex gap-3 pt-2">
                <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 rounded-xl border border-white/10 text-sm text-gray-300">Masuk</a>
                <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 text-sm font-semibold">Daftar</a>
            </div>
        </div>
    </div>
</nav>

{{-- HERO --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
    <div class="absolute inset-0 -z-10">
        <div class="absolute top-20 left-10 w-72 h-72 bg-gold-500/10 rounded-full blur-3xl animate-float"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-gold-600/5 rounded-full blur-3xl animate-float" style="animation-delay:1.5s"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-navy-700/20 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="animate-slide-up">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gold-500/10 border border-gold-500/20 text-gold-400 text-xs font-medium mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-gold-400 animate-pulse"></span>
                Booking Online — Mudah & Cepat
            </span>

            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold font-[Poppins] leading-tight mb-6">
                Pesan Pertunjukan<br>
                <span class="bg-gradient-to-r from-gold-400 via-gold-300 to-gold-500 bg-clip-text text-transparent animate-gradient">Sisingaan</span><br>
                <span class="text-3xl sm:text-4xl lg:text-5xl text-gray-400 font-semibold">untuk Acara Spesial Anda</span>
            </h1>

            <p class="max-w-2xl mx-auto text-gray-400 text-lg mb-10 leading-relaxed">
                SIGANTARA hadir untuk memudahkan Anda memesan pertunjukan seni budaya sisingaan.
                Pilih paket, tentukan tanggal, dan nikmati pertunjukan terbaik!
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="group px-8 py-3.5 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 font-bold text-base hover:from-gold-400 hover:to-gold-500 transform hover:scale-105 transition-all duration-300 shadow-xl shadow-gold-500/25 animate-pulse-gold flex items-center gap-2">
                    Booking Sekarang
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="#tentang" class="px-8 py-3.5 rounded-2xl border border-white/10 text-gray-300 font-medium text-base hover:bg-white/5 hover:border-white/20 transition-all duration-200">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>

        {{-- Floating Stats --}}
        <div class="mt-20 grid grid-cols-3 gap-4 max-w-lg mx-auto animate-fade-in" style="animation-delay: 0.5s">
            <div class="glass rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-gold-400">100+</p>
                <p class="text-xs text-gray-500 mt-1">Acara Sukses</p>
            </div>
            <div class="glass rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-gold-400">50+</p>
                <p class="text-xs text-gray-500 mt-1">Pemain Profesional</p>
            </div>
            <div class="glass rounded-xl p-4 text-center">
                <p class="text-2xl font-bold text-gold-400">4.9</p>
                <p class="text-xs text-gray-500 mt-1">Rating Pelanggan</p>
            </div>
        </div>
    </div>
</section>

{{-- TENTANG --}}
<section id="tentang" class="py-24 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold-400 text-sm font-semibold uppercase tracking-widest">Tentang Kami</span>
            <h2 class="text-3xl sm:text-4xl font-bold font-[Poppins] mt-3">Seni Budaya <span class="text-gold-400">Sisingaan</span></h2>
            <p class="text-gray-400 mt-4 max-w-2xl mx-auto">Sisingaan adalah kesenian tradisional khas Subang, Jawa Barat. Pertunjukan yang meriah dan penuh semangat, cocok untuk acara khitanan, perayaan, dan event budaya.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="glass rounded-2xl p-8 text-center hover:scale-[1.03] transition-all duration-300 group">
                <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-gold-500/10 flex items-center justify-center group-hover:bg-gold-500/20 transition-colors">
                    <svg class="w-7 h-7 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Pertunjukan Meriah</h3>
                <p class="text-sm text-gray-400">Musik tradisional yang energik dengan pemain profesional berpengalaman puluhan tahun.</p>
            </div>
            <div class="glass rounded-2xl p-8 text-center hover:scale-[1.03] transition-all duration-300 group">
                <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-blue-500/10 flex items-center justify-center group-hover:bg-blue-500/20 transition-colors">
                    <svg class="w-7 h-7 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Booking Mudah</h3>
                <p class="text-sm text-gray-400">Pesan online kapan saja, pilih tanggal di kalender, dan konfirmasi dalam hitungan menit.</p>
            </div>
            <div class="glass rounded-2xl p-8 text-center hover:scale-[1.03] transition-all duration-300 group">
                <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-emerald-500/10 flex items-center justify-center group-hover:bg-emerald-500/20 transition-colors">
                    <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-lg font-semibold text-white mb-2">Terpercaya</h3>
                <p class="text-sm text-gray-400">Ratusan acara sukses dengan rating tinggi. Kepuasan pelanggan adalah prioritas kami.</p>
            </div>
        </div>
    </div>
</section>

{{-- PAKET --}}
<section id="paket" class="py-24 relative">
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-transparent via-gold-500/[0.02] to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold-400 text-sm font-semibold uppercase tracking-widest">Paket Kami</span>
            <h2 class="text-3xl sm:text-4xl font-bold font-[Poppins] mt-3">Pilih Paket <span class="text-gold-400">Sisingaan</span></h2>
            <p class="text-gray-400 mt-4">Kami menyediakan berbagai paket sesuai kebutuhan acara Anda</p>
        </div>
        @php $pakets = \App\Models\Paket::active()->get(); @endphp
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($pakets as $index => $paket)
            <div class="relative group {{ $index === 1 ? 'glass-gold' : 'glass' }} rounded-2xl p-6 hover:scale-[1.03] transition-all duration-300 flex flex-col">
                @if($index === 1)
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 text-xs font-bold shadow-lg">POPULER</div>
                @endif
                <h3 class="text-lg font-bold text-white mt-2">{{ $paket->nama }}</h3>
                <p class="text-sm text-gray-400 mt-2 flex-1">{{ $paket->deskripsi }}</p>
                <div class="mt-4 pt-4 border-t border-white/5">
                    @if($paket->harga > 0)
                    <p class="text-2xl font-bold text-gold-400">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
                    @else
                    <p class="text-2xl font-bold text-gold-400">Custom</p>
                    @endif
                </div>
                <a href="{{ route('register') }}" class="mt-4 block text-center py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ $index === 1 ? 'bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 hover:from-gold-400' : 'border border-white/10 text-gray-300 hover:bg-white/5' }}">
                    Pesan Sekarang
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ALUR PEMESANAN --}}
<section id="alur" class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold-400 text-sm font-semibold uppercase tracking-widest">Cara Pesan</span>
            <h2 class="text-3xl sm:text-4xl font-bold font-[Poppins] mt-3">Mudah & <span class="text-gold-400">Cepat</span></h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @php $steps = [
                ['num' => '01', 'title' => 'Daftar Akun', 'desc' => 'Buat akun gratis dalam hitungan detik'],
                ['num' => '02', 'title' => 'Pilih Tanggal', 'desc' => 'Lihat ketersediaan dan pilih tanggal acara'],
                ['num' => '03', 'title' => 'Pilih Paket', 'desc' => 'Pilih paket yang sesuai budget dan kebutuhan'],
                ['num' => '04', 'title' => 'Bayar & Selesai', 'desc' => 'Lakukan pembayaran dan terima konfirmasi'],
            ]; @endphp
            @foreach($steps as $step)
            <div class="text-center group">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-gold-500/20 to-gold-600/10 border border-gold-500/20 flex items-center justify-center text-2xl font-bold text-gold-400 group-hover:from-gold-500/30 group-hover:scale-110 transition-all duration-300">
                    {{ $step['num'] }}
                </div>
                <h3 class="text-white font-semibold mb-2">{{ $step['title'] }}</h3>
                <p class="text-sm text-gray-400">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass-gold rounded-3xl p-10 sm:p-16 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-gold-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            <div class="relative">
                <h2 class="text-3xl sm:text-4xl font-bold font-[Poppins] text-white mb-4">Siap Booking Sisingaan?</h2>
                <p class="text-gray-400 mb-8 max-w-lg mx-auto">Jangan lewatkan kesempatan untuk menghadirkan pertunjukan sisingaan terbaik di acara Anda!</p>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 font-bold hover:from-gold-400 hover:to-gold-500 transform hover:scale-105 transition-all duration-300 shadow-xl shadow-gold-500/25">
                    Mulai Booking
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- FOOTER --}}
<footer class="border-t border-white/5 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-gold-400 to-gold-600 flex items-center justify-center">
                    <svg class="w-4 h-4 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <span class="font-bold font-[Poppins] text-white">SIGANTARA</span>
            </div>
            <p class="text-sm text-gray-500">&copy; {{ date('Y') }} SIGANTARA. Sistem Informasi Pemesanan Sisingaan.</p>
        </div>
    </div>
</footer>

</body>
</html>
