@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    {{-- Back to Home --}}
    <a href="{{ route('landing') }}" class="absolute top-6 left-6 flex items-center gap-2 text-sm text-gray-400 hover:text-gold-400 transition-colors group">
        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>

    <div class="w-full max-w-md animate-slide-up">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 shadow-lg shadow-gold-500/25 mb-4">
                <svg class="w-8 h-8 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold font-[Poppins] text-white">Masuk ke SIGANTARA</h1>
            <p class="text-sm text-gray-400 mt-1">Selamat datang kembali! Silakan masuk ke akun Anda.</p>
        </div>

        {{-- Login Form --}}
        <div class="glass rounded-2xl p-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500/40 transition-all duration-200"
                               placeholder="nama@email.com">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
                    <div class="relative" x-data="{ show: false }">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input :type="show ? 'text' : 'password'" id="password" name="password" required
                               class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500/40 transition-all duration-200"
                               placeholder="••••••••">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-500 hover:text-gray-300 transition-colors">
                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-white/20 bg-white/5 text-gold-500 focus:ring-gold-500/40 focus:ring-offset-0">
                        <span class="text-sm text-gray-400">Ingat saya</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 font-semibold text-sm
                               hover:from-gold-400 hover:to-gold-500 focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:ring-offset-2 focus:ring-offset-navy-900
                               transform hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 shadow-lg shadow-gold-500/20">
                    Masuk
                </button>
            </form>

            {{-- Demo Accounts --}}
            <div class="mt-6 pt-5 border-t border-white/5">
                <p class="text-xs text-gray-500 text-center mb-3">Akun Demo:</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="px-3 py-2 rounded-lg bg-white/5 text-gray-400">
                        <p class="font-medium text-white">Admin</p>
                        <p>admin@sigantara.com</p>
                    </div>
                    <div class="px-3 py-2 rounded-lg bg-white/5 text-gray-400">
                        <p class="font-medium text-white">Owner</p>
                        <p>owner@sigantara.com</p>
                    </div>
                    <div class="px-3 py-2 rounded-lg bg-white/5 text-gray-400">
                        <p class="font-medium text-white">Karyawan</p>
                        <p>karyawan@sigantara.com</p>
                    </div>
                    <div class="px-3 py-2 rounded-lg bg-white/5 text-gray-400">
                        <p class="font-medium text-white">Pelanggan</p>
                        <p>pelanggan@sigantara.com</p>
                    </div>
                </div>
                <p class="text-xs text-gray-600 text-center mt-2">Password: <span class="text-gray-400">password</span></p>
            </div>

            {{-- Register Link --}}
            <p class="mt-6 text-center text-sm text-gray-400">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-gold-400 hover:text-gold-300 font-medium transition-colors">Daftar sekarang</a>
            </p>
        </div>
    </div>
@endsection
