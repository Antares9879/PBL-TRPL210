<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->boolean('pernah_terdeteksi_fake_gps')->default(false)->after('is_lokasi_valid_out');
            $table->json('detail_deteksi_fake_gps')->nullable()->after('pernah_terdeteksi_fake_gps');
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn(['pernah_terdeteksi_fake_gps', 'detail_deteksi_fake_gps']);
        });
    }
};