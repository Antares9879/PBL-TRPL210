<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan wajib mengikuti dependency FK antar tabel:
     *
     *   1. ShiftSeeder          → tabel shift (tidak ada FK)
     *   2. JenisIzinSeeder      → tabel jenis_izin (tidak ada FK)
     *   3. PenggunaSeeder       → tabel pengguna (tidak ada FK)
     *
     * Seeder berikut belum dibuat, akan ditambahkan saat fitur siap:
     *   - DepartemenSeeder
     *   - PerusahaanOutsourceSeeder
     *   - KonfigurasiAreaSeeder   (butuh id_pengguna dari PenggunaSeeder)
     *
     * GUARD: start.sh menjalankan `php artisan db:seed --force` di SETIAP
     * container start (bukan cuma migrate). Tanpa guard ini, tiap
     * restart/redeploy di Railway akan menjalankan ulang seluruh proses
     * seeding, termasuk PenggunaSeeder.
     *
     * Guard ini mengecek apakah tabel `pengguna` sudah berisi data.
     * Jika sudah, seluruh proses seeding di-skip (termasuk ShiftSeeder &
     * JenisIzinSeeder). Konsekuensinya: kalau nanti menambah data
     * referensi baru (misal shift ke-5), guard ini akan ikut men-skip-nya
     * juga — perlu dijalankan manual via
     * `php artisan db:seed --class=ShiftSeeder` saat deploy tersebut.
     */
    public function run(): void
    {
        if (DB::table('pengguna')->exists()) {
            $this->command->info('DatabaseSeeder: dilewati, tabel pengguna sudah berisi data (seed hanya jalan sekali).');
            return;
        }

        $this->call([
            ShiftSeeder::class,
            JenisIzinSeeder::class,
            PenggunaSeeder::class,
        ]);
    }
}