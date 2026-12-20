<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Mencabut sesi aktif satu pengguna (SESSION_DRIVER=database) dengan menghapus
 * barisnya di tabel sessions. Dipanggil saat password di-reset atau akun dinonaktifkan.
 */
class SessionRevoker
{
    public static function cabutSemua(
        Pengguna $target,
        ?Pengguna $pelaku,
        string $alasan,
        ?string $kecualiSessionId = null,
    ): int {
        if (config('session.driver') !== 'database') {
            Log::warning('SessionRevoker dilewati: driver sesi bukan database.', [
                'driver' => config('session.driver'),
            ]);

            return 0;
        }

        $query = DB::table('sessions')->where('user_id', $target->id_pengguna);

        if ($kecualiSessionId !== null) {
            $query->where('id', '!=', $kecualiSessionId);
        }

        $jumlah = $query->delete();

        if ($pelaku) {
            AuditLogService::catat(
                pengguna:    $pelaku,
                jenis:       AuditLog::JENIS_AKUN,
                idReferensi: $target->id_pengguna,
                aksi:        AuditLog::AKSI_UPDATE,
                catatan:     'Sesi aktif dicabut ('.$jumlah.' sesi): '.$alasan,
            );
        }

        return $jumlah;
    }
}