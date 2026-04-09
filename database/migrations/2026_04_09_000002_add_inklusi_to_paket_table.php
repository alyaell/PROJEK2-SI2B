<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paket', function (Blueprint $table) {
            $table->json('inklusi')->nullable()->after('deskripsi');
            $table->string('durasi')->nullable()->after('inklusi');
            $table->integer('jumlah_pemain')->nullable()->after('durasi');
        });
    }

    public function down(): void
    {
        Schema::table('paket', function (Blueprint $table) {
            $table->dropColumn(['inklusi', 'durasi', 'jumlah_pemain']);
        });
    }
};
