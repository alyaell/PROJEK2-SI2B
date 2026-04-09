<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Pelanggan;
use App\Models\Karyawan;
use App\Models\Paket;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Jadwal;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // === ADMIN ===
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sigantara.com',
            'phone' => '08123456789',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // === OWNER ===
        User::create([
            'name' => 'Pemilik Sigantara',
            'email' => 'owner@sigantara.com',
            'phone' => '08123456780',
            'password' => 'password',
            'role' => 'owner',
        ]);

        // === KARYAWAN ===
        $karyawanUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'karyawan@sigantara.com',
            'phone' => '08123456781',
            'password' => 'password',
            'role' => 'karyawan',
        ]);

        Karyawan::create([
            'user_id' => $karyawanUser->id,
            'nama' => 'Budi Santoso',
            'no_hp' => '08123456781',
            'peran' => 'pemain utama',
            'status' => 'aktif',
        ]);

        Karyawan::create([
            'nama' => 'Asep Sunarya',
            'no_hp' => '08123456782',
            'peran' => 'penabuh',
            'status' => 'aktif',
        ]);

        Karyawan::create([
            'nama' => 'Dede Kurnia',
            'no_hp' => '08123456783',
            'peran' => 'pemain',
            'status' => 'aktif',
        ]);

        // === PELANGGAN ===
        $pelangganUser = User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'pelanggan@sigantara.com',
            'phone' => '08123456784',
            'password' => 'password',
            'role' => 'pelanggan',
        ]);

        $pelanggan = Pelanggan::create([
            'user_id' => $pelangganUser->id,
            'alamat' => 'Jl. Siliwangi No. 45, Subang',
            'no_hp' => '08123456784',
        ]);

        // === PAKET SISINGAAN (Dynamic) ===
        $paketBasic = Paket::create([
            'nama' => 'Paket Hemat',
            'deskripsi' => 'Paket dasar sisingaan dengan 2 sisingaan, 5 pemain, dan musik tradisional. Durasi 2 jam. Cocok untuk acara kecil dan khitanan sederhana.',
            'harga' => 2500000,
            'is_active' => true,
        ]);

        $paketStandard = Paket::create([
            'nama' => 'Paket Standard',
            'deskripsi' => 'Paket lengkap sisingaan dengan 4 sisingaan, 10 pemain, musik tradisional, dan dekorasi. Durasi 3 jam. Ideal untuk khitanan dan perayaan.',
            'harga' => 5000000,
            'is_active' => true,
        ]);

        $paketPremium = Paket::create([
            'nama' => 'Paket Premium',
            'deskripsi' => 'Paket eksklusif sisingaan dengan 6 sisingaan, 15 pemain, musik lengkap, dekorasi mewah, dokumentasi foto & video. Durasi 4 jam. Pengalaman terbaik.',
            'harga' => 8500000,
            'is_active' => true,
        ]);

        Paket::create([
            'nama' => 'Paket Custom',
            'deskripsi' => 'Paket yang bisa disesuaikan dengan kebutuhan Anda. Jumlah sisingaan, pemain, dan durasi bisa diatur. Hubungi kami untuk negosiasi harga.',
            'harga' => 0,
            'is_active' => true,
        ]);

        // === SAMPLE PEMESANAN ===
        $pemesanan1 = Pemesanan::create([
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paketStandard->id,
            'tanggal_acara' => now()->addDays(7),
            'lokasi' => 'Jl. Otista No. 12, Subang',
            'harga' => 5000000,
            'status' => 'dikonfirmasi',
            'catatan' => 'Acara khitanan anak, mulai jam 09:00',
        ]);

        Pembayaran::create([
            'pemesanan_id' => $pemesanan1->id,
            'metode' => 'transfer_bank',
            'total' => 2500000,
            'status' => 'dp',
            'tanggal_bayar' => now()->subDays(2),
        ]);

        Jadwal::create([
            'pemesanan_id' => $pemesanan1->id,
            'tanggal' => now()->addDays(7),
            'acara' => 'Khitanan - Ahmad Fauzi',
            'lokasi' => 'Jl. Otista No. 12, Subang',
            'status' => 'dipesan',
        ]);

        $pemesanan2 = Pemesanan::create([
            'pelanggan_id' => $pelanggan->id,
            'paket_id' => $paketBasic->id,
            'tanggal_acara' => now()->subDays(14),
            'lokasi' => 'Jl. Sukarno Hatta No. 88, Subang',
            'harga' => 2500000,
            'status' => 'selesai',
            'catatan' => 'Acara sunatan massal',
        ]);

        Pembayaran::create([
            'pemesanan_id' => $pemesanan2->id,
            'metode' => 'transfer_bank',
            'total' => 2500000,
            'status' => 'lunas',
            'tanggal_bayar' => now()->subDays(16),
        ]);

        Jadwal::create([
            'pemesanan_id' => $pemesanan2->id,
            'tanggal' => now()->subDays(14),
            'acara' => 'Sunatan Massal - Desa Karanganyar',
            'lokasi' => 'Jl. Sukarno Hatta No. 88, Subang',
            'status' => 'selesai',
        ]);
    }
}
