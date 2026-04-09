@extends('layouts.guest')
@section('title', 'Daftar')
@section('content')
<a href="{{ route('landing') }}" class="absolute top-6 left-6 flex items-center gap-2 text-sm text-gray-400 hover:text-gold-400 transition-colors group">
    <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    Kembali
</a>
<div class="w-full max-w-md animate-slide-up">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 shadow-lg shadow-gold-500/25 mb-4">
            <svg class="w-8 h-8 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
        </div>
        <h1 class="text-2xl font-bold font-[Poppins] text-white">Daftar Akun Baru</h1>
        <p class="text-sm text-gray-400 mt-1">Buat akun untuk memesan pertunjukan sisingaan.</p>
    </div>
    <div class="glass rounded-2xl p-8">
        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1.5">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 transition-all" placeholder="Nama lengkap">
                @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 transition-all" placeholder="nama@email.com">
                @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-300 mb-1.5">No. HP</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 transition-all" placeholder="08xxxxxxxxxx">
            </div>
            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-300 mb-1.5">Alamat</label>
                <textarea id="alamat" name="alamat" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-gold-500/40 transition-all" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
                <input type="password" id="password" name="password" required class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 transition-all" placeholder="Minimal 8 karakter">
                @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1.5">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm focus:outline-none focus:ring-2 focus:ring-gold-500/40 transition-all" placeholder="Ulangi password">
            </div>
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 font-semibold text-sm hover:from-gold-400 hover:to-gold-500 transform hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 shadow-lg shadow-gold-500/20 mt-2">Daftar Sekarang</button>
        </form>
        <p class="mt-6 text-center text-sm text-gray-400">Sudah punya akun? <a href="{{ route('login') }}" class="text-gold-400 hover:text-gold-300 font-medium">Masuk di sini</a></p>
    </div>
</div>
@endsection
