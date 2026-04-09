@extends('layouts.app')
@section('title', 'Booking Baru')
@section('page-title', 'Booking Baru')
@section('page-subtitle', 'Pesan pertunjukan sisingaan untuk acara Anda')

@section('content')
<div x-data="bookingWizard()" class="max-w-4xl mx-auto animate-fade-in">

    {{-- Progress Steps --}}
    <div class="glass rounded-2xl p-6 mb-8">
        <div class="flex items-center justify-between relative">
            {{-- Progress Line --}}
            <div class="absolute top-5 left-0 right-0 h-0.5 bg-white/10 mx-10"></div>
            <div class="absolute top-5 left-0 h-0.5 bg-gradient-to-r from-gold-500 to-gold-400 mx-10 transition-all duration-500"
                 :style="'width: ' + ((step - 1) / 3 * 100) + '%'"></div>

            <template x-for="(s, i) in steps" :key="i">
                <div class="relative z-10 flex flex-col items-center gap-2 cursor-pointer" @click="goToStep(i + 1)">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300"
                         :class="step > i + 1 ? 'bg-gold-500 text-navy-900 shadow-lg shadow-gold-500/20' :
                                  step === i + 1 ? 'bg-gradient-to-br from-gold-500 to-gold-600 text-navy-900 shadow-lg shadow-gold-500/30 scale-110' :
                                  'bg-white/5 text-gray-500 border border-white/10'">
                        <template x-if="step > i + 1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="step <= i + 1">
                            <span x-text="i + 1"></span>
                        </template>
                    </div>
                    <span class="text-xs font-medium transition-colors hidden sm:block"
                          :class="step >= i + 1 ? 'text-gold-400' : 'text-gray-500'" x-text="s"></span>
                </div>
            </template>
        </div>
    </div>

    <form method="POST" action="{{ route('pelanggan.booking.store') }}" @submit="handleSubmit($event)">
        @csrf

        {{-- STEP 1: Pilih Paket --}}
        <div x-show="step === 1" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Pilih Paket Sisingaan</h2>
                <p class="text-sm text-gray-400 mt-1">Pilih paket yang sesuai dengan kebutuhan acara Anda</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                @foreach($pakets as $index => $paket)
                <div @click="selectPaket({{ $paket->id }}, '{{ addslashes($paket->nama) }}', {{ $paket->harga }})"
                     :class="selectedPaketId === {{ $paket->id }} ? 'ring-2 ring-gold-500 border-gold-500/30 bg-gold-500/5' : 'border-white/10 hover:border-white/20'"
                     class="glass rounded-2xl p-6 cursor-pointer transition-all duration-300 hover:scale-[1.02] border relative group">

                    @if($index === 1)
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-0.5 rounded-full bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 text-[10px] font-bold shadow-lg">POPULER</div>
                    @endif

                    {{-- Check indicator --}}
                    <div x-show="selectedPaketId === {{ $paket->id }}"
                         class="absolute top-3 right-3 w-7 h-7 rounded-full bg-gold-500 flex items-center justify-center">
                        <svg class="w-4 h-4 text-navy-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>

                    <h3 class="text-lg font-bold text-white">{{ $paket->nama }}</h3>
                    <p class="text-sm text-gray-400 mt-1">{{ $paket->deskripsi }}</p>

                    @if($paket->jumlah_pemain || $paket->durasi)
                    <div class="flex items-center gap-3 mt-3">
                        @if($paket->jumlah_pemain)
                        <span class="inline-flex items-center gap-1 text-xs text-gray-400 bg-white/5 px-2 py-1 rounded-lg">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                            {{ $paket->jumlah_pemain }} Pemain
                        </span>
                        @endif
                        @if($paket->durasi)
                        <span class="inline-flex items-center gap-1 text-xs text-gray-400 bg-white/5 px-2 py-1 rounded-lg">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $paket->durasi }}
                        </span>
                        @endif
                    </div>
                    @endif

                    @if($paket->inklusi && count($paket->inklusi) > 0)
                    <ul class="mt-3 space-y-1">
                        @foreach($paket->inklusi as $item)
                        <li class="flex items-center gap-2 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $item }}
                        </li>
                        @endforeach
                    </ul>
                    @endif

                    <div class="mt-4 pt-3 border-t border-white/5">
                        @if($paket->harga > 0)
                        <p class="text-xl font-bold text-gold-400">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
                        @else
                        <p class="text-xl font-bold text-gold-400">Custom</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <input type="hidden" name="paket_id" :value="selectedPaketId">

            @error('paket_id')
                <p class="mt-3 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- STEP 2: Pilih Tanggal --}}
        <div x-show="step === 2" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Pilih Tanggal Acara</h2>
                <p class="text-sm text-gray-400 mt-1">Pilih tanggal yang tersedia untuk acara Anda</p>
            </div>

            <div class="glass rounded-2xl p-6">
                <div class="mb-4">
                    <label for="tanggal_acara" class="block text-sm font-medium text-gray-300 mb-2">Tanggal Acara</label>
                    <input type="date" id="tanggal_acara" name="tanggal_acara"
                           :min="minDate"
                           x-model="tanggalAcara"
                           @change="checkDateAvailability()"
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm
                                  focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500/40 transition-all"
                           required>
                </div>

                {{-- Availability Status --}}
                <div x-show="dateMessage" class="mt-4 p-4 rounded-xl transition-all" x-transition
                     :class="dateAvailable ? 'bg-emerald-500/10 border border-emerald-500/20' : 'bg-red-500/10 border border-red-500/20'">
                    <div class="flex items-center gap-3">
                        <template x-if="dateAvailable">
                            <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </template>
                        <template x-if="!dateAvailable">
                            <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </template>
                        <span class="text-sm" :class="dateAvailable ? 'text-emerald-400' : 'text-red-400'" x-text="dateMessage"></span>
                    </div>
                </div>

                {{-- Info Box --}}
                <div class="mt-4 p-4 rounded-xl bg-blue-500/5 border border-blue-500/10">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="text-sm text-blue-300 font-medium">Informasi</p>
                            <p class="text-xs text-gray-400 mt-1">Maksimal 3 pemesanan per tanggal. Pilih tanggal minimal H+1 dari hari ini.</p>
                        </div>
                    </div>
                </div>
            </div>

            @error('tanggal_acara')
                <p class="mt-3 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- STEP 3: Lokasi + Maps --}}
        <div x-show="step === 3" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Detail Lokasi Acara</h2>
                <p class="text-sm text-gray-400 mt-1">Tentukan lokasi acara Anda dengan menandai di peta</p>
            </div>

            <div class="space-y-4">
                {{-- Nama Lokasi --}}
                <div class="glass rounded-2xl p-6">
                    <label for="lokasi" class="block text-sm font-medium text-gray-300 mb-2">Nama Lokasi / Gedung</label>
                    <input type="text" id="lokasi" name="lokasi" x-model="lokasi"
                           placeholder="Contoh: Rumah Bapak Ahmad, Gedung Serbaguna"
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500/40 transition-all"
                           required>
                </div>

                {{-- Maps --}}
                <div class="glass rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-medium text-gray-300">Tandai Lokasi di Peta</label>
                        <button type="button" @click="getMyLocation()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-500/10 text-blue-400 text-xs font-medium hover:bg-blue-500/20 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span x-text="gpsLoading ? 'Mencari...' : 'Lokasi Saya'"></span>
                        </button>
                    </div>

                    {{-- Map Container --}}
                    <div id="map" class="w-full h-72 sm:h-80 rounded-xl border border-white/10 overflow-hidden z-0" x-init="initMap()"></div>

                    {{-- Coordinates Display --}}
                    <div x-show="latitude && longitude" class="mt-3 flex items-center gap-2 text-xs text-gray-400">
                        <svg class="w-4 h-4 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        <span>Koordinat: <span x-text="latitude"></span>, <span x-text="longitude"></span></span>
                    </div>

                    <input type="hidden" name="latitude" :value="latitude">
                    <input type="hidden" name="longitude" :value="longitude">
                </div>

                {{-- Alamat Lengkap --}}
                <div class="glass rounded-2xl p-6">
                    <label for="alamat_lengkap" class="block text-sm font-medium text-gray-300 mb-2">Alamat Lengkap</label>
                    <textarea id="alamat_lengkap" name="alamat_lengkap" rows="3" x-model="alamatLengkap"
                              placeholder="Jl. Contoh No. 123, RT 01/RW 02, Kelurahan, Kecamatan, Kota/Kabupaten"
                              class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm
                                     focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500/40 transition-all resize-none"></textarea>
                </div>

                {{-- Catatan --}}
                <div class="glass rounded-2xl p-6">
                    <label for="catatan" class="block text-sm font-medium text-gray-300 mb-2">Catatan Tambahan <span class="text-gray-500">(opsional)</span></label>
                    <textarea id="catatan" name="catatan" rows="2" x-model="catatan"
                              placeholder="Contoh: Acara dimulai jam 10 pagi, parkiran luas, dll."
                              class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 text-sm
                                     focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500/40 transition-all resize-none"></textarea>
                </div>
            </div>

            @error('lokasi')
                <p class="mt-3 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        {{-- STEP 4: Review --}}
        <div x-show="step === 4" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-8" x-transition:enter-end="opacity-100 translate-x-0">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Review Pesanan</h2>
                <p class="text-sm text-gray-400 mt-1">Periksa kembali detail pesanan Anda sebelum konfirmasi</p>
            </div>

            <div class="glass rounded-2xl overflow-hidden">
                {{-- Paket --}}
                <div class="p-6 border-b border-white/5">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-gold-500/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Paket Dipilih</p>
                            <p class="text-white font-semibold" x-text="selectedPaketNama"></p>
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-gold-400">Rp <span x-text="formatRupiah(selectedPaketHarga)"></span></p>
                </div>

                {{-- Tanggal --}}
                <div class="p-6 border-b border-white/5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Tanggal Acara</p>
                            <p class="text-white font-semibold" x-text="formatTanggal(tanggalAcara)"></p>
                        </div>
                    </div>
                </div>

                {{-- Lokasi --}}
                <div class="p-6 border-b border-white/5">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Lokasi</p>
                            <p class="text-white font-semibold" x-text="lokasi"></p>
                        </div>
                    </div>
                    <p x-show="alamatLengkap" class="text-sm text-gray-400 ml-[52px]" x-text="alamatLengkap"></p>
                    <p x-show="latitude" class="text-xs text-gray-500 ml-[52px] mt-1">📍 GPS: <span x-text="latitude"></span>, <span x-text="longitude"></span></p>
                </div>

                {{-- Catatan --}}
                <div x-show="catatan" class="p-6 border-b border-white/5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-wider">Catatan</p>
                            <p class="text-white text-sm" x-text="catatan"></p>
                        </div>
                    </div>
                </div>

                {{-- Warning --}}
                <div class="p-6 bg-amber-500/5">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <p class="text-sm text-amber-300">Setelah konfirmasi, pesanan akan ditinjau oleh admin. Anda akan menerima notifikasi untuk melakukan pembayaran.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigation Buttons --}}
        <div class="flex items-center justify-between mt-8">
            <button type="button" x-show="step > 1" @click="prevStep()"
                    class="px-6 py-2.5 rounded-xl border border-white/10 text-gray-300 text-sm font-medium hover:bg-white/5 transition-all">
                ← Kembali
            </button>
            <div x-show="step === 1"></div>

            <button type="button" x-show="step < 4" @click="nextStep()"
                    :disabled="!canProceed()"
                    :class="canProceed() ? 'bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 hover:from-gold-400 hover:to-gold-500 shadow-lg shadow-gold-500/20' : 'bg-white/5 text-gray-500 cursor-not-allowed'"
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                Lanjutkan →
            </button>

            <button type="submit" x-show="step === 4" x-cloak
                    :disabled="submitting"
                    class="px-8 py-3 rounded-xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 font-bold text-sm
                           hover:from-gold-400 hover:to-gold-500 transform hover:scale-[1.02] active:scale-[0.98]
                           transition-all duration-200 shadow-lg shadow-gold-500/20 disabled:opacity-50 disabled:cursor-not-allowed">
                <span x-show="!submitting" class="flex items-center gap-2">
                    Konfirmasi Pesanan
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
                <span x-show="submitting" class="flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    Memproses...
                </span>
            </button>
        </div>

    </form>
</div>

{{-- Leaflet CSS & JS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
function bookingWizard() {
    return {
        step: 1,
        steps: ['Pilih Paket', 'Pilih Tanggal', 'Lokasi', 'Review'],
        submitting: false,

        // Step 1
        selectedPaketId: null,
        selectedPaketNama: '',
        selectedPaketHarga: 0,

        // Step 2
        tanggalAcara: '',
        dateAvailable: false,
        dateMessage: '',
        dateChecking: false,
        minDate: new Date(Date.now() + 86400000).toISOString().split('T')[0],

        // Step 3
        lokasi: '',
        latitude: '',
        longitude: '',
        alamatLengkap: '',
        catatan: '',
        gpsLoading: false,

        // Map
        map: null,
        marker: null,

        selectPaket(id, nama, harga) {
            this.selectedPaketId = id;
            this.selectedPaketNama = nama;
            this.selectedPaketHarga = harga;
        },

        async checkDateAvailability() {
            if (!this.tanggalAcara) return;
            this.dateChecking = true;
            this.dateMessage = '';

            try {
                const res = await fetch('{{ route("pelanggan.booking.checkDate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ tanggal: this.tanggalAcara }),
                });
                const data = await res.json();
                this.dateAvailable = data.available;
                this.dateMessage = data.message;
            } catch (e) {
                this.dateMessage = 'Gagal memeriksa ketersediaan.';
                this.dateAvailable = false;
            }
            this.dateChecking = false;
        },

        initMap() {
            this.$nextTick(() => {
                setTimeout(() => {
                    if (this.map) return;

                    // Default: Subang, Jawa Barat
                    this.map = L.map('map').setView([-6.5706, 107.7564], 13);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 19,
                    }).addTo(this.map);

                    this.map.on('click', (e) => {
                        this.setMarker(e.latlng.lat, e.latlng.lng);
                    });
                }, 300);
            });
        },

        setMarker(lat, lng) {
            this.latitude = lat.toFixed(7);
            this.longitude = lng.toFixed(7);

            if (this.marker) {
                this.marker.setLatLng([lat, lng]);
            } else {
                this.marker = L.marker([lat, lng], {
                    draggable: true,
                }).addTo(this.map);

                this.marker.on('dragend', (e) => {
                    const pos = e.target.getLatLng();
                    this.latitude = pos.lat.toFixed(7);
                    this.longitude = pos.lng.toFixed(7);
                    this.reverseGeocode(pos.lat, pos.lng);
                });
            }

            this.map.setView([lat, lng], 16);
            this.reverseGeocode(lat, lng);
        },

        async reverseGeocode(lat, lng) {
            try {
                const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
                const data = await res.json();
                if (data.display_name) {
                    this.alamatLengkap = data.display_name;
                }
            } catch (e) {
                // Silently fail
            }
        },

        getMyLocation() {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung GPS.');
                return;
            }

            this.gpsLoading = true;

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.setMarker(pos.coords.latitude, pos.coords.longitude);
                    this.gpsLoading = false;
                },
                (err) => {
                    alert('Gagal mendapatkan lokasi. Pastikan GPS aktif dan izin lokasi diberikan.');
                    this.gpsLoading = false;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },

        canProceed() {
            if (this.step === 1) return this.selectedPaketId !== null;
            if (this.step === 2) return this.tanggalAcara && this.dateAvailable;
            if (this.step === 3) return this.lokasi.trim() !== '';
            return true;
        },

        nextStep() {
            if (!this.canProceed()) return;
            if (this.step < 4) {
                this.step++;
                if (this.step === 3) {
                    this.$nextTick(() => {
                        if (this.map) {
                            this.map.invalidateSize();
                        } else {
                            this.initMap();
                        }
                    });
                }
            }
        },

        prevStep() {
            if (this.step > 1) this.step--;
        },

        goToStep(s) {
            if (s < this.step) this.step = s;
        },

        handleSubmit(e) {
            if (!this.canProceed()) {
                e.preventDefault();
                return;
            }
            this.submitting = true;
        },

        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        },

        formatTanggal(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            return d.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        },
    }
}
</script>
@endsection
