@extends('layouts.app')
@section('title', 'Upload Pembayaran')
@section('page-title', 'Upload Pembayaran')
@section('page-subtitle', 'Upload bukti pembayaran untuk pesanan #' . $pemesanan->id)

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-fade-in">

    {{-- Back --}}
    <a href="{{ route('pelanggan.booking.show', $pemesanan->id) }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-gold-400 transition-colors group">
        <svg class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>

    {{-- Order Summary --}}
    <div class="glass rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Ringkasan Pesanan</h3>
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-400">Paket</span>
            <span class="text-white font-medium">{{ $pemesanan->paket->nama }}</span>
        </div>
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-400">Total Harga</span>
            <span class="text-white font-semibold">Rp {{ number_format($pemesanan->harga, 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm text-gray-400">Sudah Dibayar</span>
            <span class="text-emerald-400">Rp {{ number_format($pemesanan->total_dibayar, 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between pt-2 border-t border-white/5">
            <span class="text-sm text-gray-400 font-medium">Sisa Pembayaran</span>
            <span class="text-gold-400 font-bold text-lg">Rp {{ number_format($pemesanan->sisa_bayar, 0, ',', '.') }}</span>
        </div>
    </div>

    {{-- Bank Info --}}
    <div class="glass-gold rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-gold-400 mb-3">Informasi Rekening</h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                <div>
                    <p class="text-xs text-gray-500">Bank BCA</p>
                    <p class="text-white font-mono font-semibold">1234 5678 9012</p>
                </div>
                <p class="text-sm text-gray-400">a.n SIGANTARA</p>
            </div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-white/5">
                <div>
                    <p class="text-xs text-gray-500">Bank BRI</p>
                    <p class="text-white font-mono font-semibold">9876 5432 1098</p>
                </div>
                <p class="text-sm text-gray-400">a.n SIGANTARA</p>
            </div>
        </div>
    </div>

    {{-- Upload Form --}}
    <div class="glass rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-white mb-4">Upload Bukti Pembayaran</h3>

        <form method="POST" action="{{ route('pelanggan.pembayaran.store', $pemesanan->id) }}" enctype="multipart/form-data" class="space-y-5"
              x-data="paymentForm()">

            @csrf

            {{-- Tipe Pembayaran --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Tipe Pembayaran</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="relative cursor-pointer">
                        <input type="radio" name="tipe" value="dp" x-model="tipe" class="peer sr-only" required>
                        <div class="p-4 rounded-xl border border-white/10 text-center transition-all peer-checked:border-gold-500/50 peer-checked:bg-gold-500/5">
                            <p class="text-white font-semibold">DP (50%)</p>
                            <p class="text-xs text-gray-500 mt-1">Bayar setengah dulu</p>
                            <p class="text-gold-400 font-bold mt-2">Rp {{ number_format($pemesanan->sisa_bayar / 2, 0, ',', '.') }}</p>
                        </div>
                    </label>
                    <label class="relative cursor-pointer">
                        <input type="radio" name="tipe" value="lunas" x-model="tipe" class="peer sr-only">
                        <div class="p-4 rounded-xl border border-white/10 text-center transition-all peer-checked:border-gold-500/50 peer-checked:bg-gold-500/5">
                            <p class="text-white font-semibold">Lunas</p>
                            <p class="text-xs text-gray-500 mt-1">Bayar sekaligus</p>
                            <p class="text-gold-400 font-bold mt-2">Rp {{ number_format($pemesanan->sisa_bayar, 0, ',', '.') }}</p>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Total Hidden --}}
            <input type="hidden" name="total" :value="tipe === 'dp' ? {{ $pemesanan->sisa_bayar / 2 }} : {{ $pemesanan->sisa_bayar }}">

            {{-- Metode --}}
            <div>
                <label for="metode" class="block text-sm font-medium text-gray-300 mb-2">Metode Pembayaran</label>
                <select id="metode" name="metode" required
                        class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm
                               focus:outline-none focus:ring-2 focus:ring-gold-500/40 focus:border-gold-500/40 transition-all appearance-none">
                    <option value="" class="bg-navy-800">Pilih metode...</option>
                    <option value="transfer_bank" class="bg-navy-800">Transfer Bank</option>
                    <option value="e_wallet" class="bg-navy-800">E-Wallet (GoPay, OVO, Dana)</option>
                    <option value="tunai" class="bg-navy-800">Tunai</option>
                </select>
                @error('metode')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bukti Bayar --}}
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Upload Bukti Bayar</label>
                <div class="relative">
                    <input type="file" name="bukti_bayar" accept="image/*" required @change="previewFile($event)"
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white text-sm
                                  focus:outline-none focus:ring-2 focus:ring-gold-500/40 file:mr-4 file:py-1 file:px-3
                                  file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500/10 file:text-gold-400
                                  hover:file:bg-gold-500/20 transition-all cursor-pointer">
                </div>
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WebP. Maksimal 5MB</p>

                {{-- Preview --}}
                <div x-show="preview" class="mt-3">
                    <img :src="preview" class="max-w-xs rounded-xl border border-white/10" alt="Preview">
                </div>

                @error('bukti_bayar')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full py-3 rounded-xl bg-gradient-to-r from-gold-500 to-gold-600 text-navy-900 font-bold text-sm
                           hover:from-gold-400 hover:to-gold-500 transform hover:scale-[1.01] active:scale-[0.99]
                           transition-all duration-200 shadow-lg shadow-gold-500/20">
                Kirim Bukti Pembayaran
            </button>
        </form>
    </div>
</div>

<script>
function paymentForm() {
    return {
        tipe: '',
        preview: null,
        previewFile(event) {
            const file = event.target.files[0];
            if (file) {
                this.preview = URL.createObjectURL(file);
            }
        },
    }
}
</script>
@endsection
