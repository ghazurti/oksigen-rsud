<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class KhanzaService
{
    /**
     * Fetch active patients from both IGD and Rawat Inap.
     */
    public function getActivePatients()
    {
        // 1. Fetch Inpatients (Rawat Inap)
        $inpatients = DB::connection('sik')->table('kamar_inap')
            ->join('reg_periksa', 'kamar_inap.no_rawat', '=', 'reg_periksa.no_rawat')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('kamar', 'kamar_inap.kd_kamar', '=', 'kamar.kd_kamar')
            ->join('bangsal', 'kamar.kd_bangsal', '=', 'bangsal.kd_bangsal')
            ->where(function ($query) {
                $query->where('kamar_inap.stts_pulang', '-')
                      ->orWhere('kamar_inap.stts_pulang', 'Pindah Kamar');
            })
            ->where(function($query) {
                $query->where('kamar_inap.tgl_keluar', '0000-00-00')
                      ->orWhereNull('kamar_inap.tgl_keluar');
            })
            ->select(
                'reg_periksa.no_rawat',
                'pasien.nm_pasien',
                'bangsal.nm_bangsal as room_name',
                DB::raw("'Ranap' as source")
            )
            ->get();

        // 2. Fetch IGD Patients (Rawat Jalan but in IGD unit)
        // Usually, IGD is a specific poliklinik. We'll use 'IGDK' as common default code.
        $igdPatients = DB::connection('sik')->table('reg_periksa')
            ->join('pasien', 'reg_periksa.no_rkm_medis', '=', 'pasien.no_rkm_medis')
            ->join('poliklinik', 'reg_periksa.kd_poli', '=', 'poliklinik.kd_poli')
            ->where('reg_periksa.stts', 'Belum') // Status 'Belum' usually means hasn't been processed/closed
            ->where('reg_periksa.status_lanjut', 'Ralan') // Rawat Jalan (shared with IGD)
            ->where('poliklinik.nm_poli', 'LIKE', '%IGD%')
            ->select(
                'reg_periksa.no_rawat',
                'pasien.nm_pasien',
                DB::raw("'IGD' as room_name"),
                DB::raw("'IGD' as source")
            )
            ->get();

        return $inpatients->concat($igdPatients);
    }
}
