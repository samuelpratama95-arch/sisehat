<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\HasilAnalisisKesehatan;
use App\Models\Umkm;

class AnalisisKesehatanService
{
    public function hitungStatistikUmkm($idUmkm, $periode)
    {
        // 1. Cari profil UMKM untuk mengambil kode sektor industry-nya
        $profil = Umkm::find($idUmkm);
        if (!$profil) {
            return null;
        }

        // 2. Hitung statistik deskriptif dari tabel raw_dataset berdasarkan kode industry UMKM
        $meanData = DB::table('raw_dataset')
            ->where('Industry', $profil->industry) 
            ->select([
                DB::raw('COUNT(id) as total_n'),
                DB::raw('SUM(CASE WHEN Managed_by = 1 THEN 1 ELSE 0 END) as total_l'),
                DB::raw('SUM(CASE WHEN Managed_by = 2 THEN 1 ELSE 0 END) as total_p'),
                
                DB::raw('AVG(OV) as ov'),
                DB::raw('AVG(LDI) as ldi'),
                DB::raw('AVG(INS) as ins'),
                DB::raw('AVG(OPS) as ops'),
                DB::raw('AVG(WEQ) as weq'),
                DB::raw('AVG(ECT) as ect'),
                
                DB::raw('STDDEV(OV) as sd_ov'),
                DB::raw('STDDEV(LDI) as sd_ldi'),
                DB::raw('STDDEV(INS) as sd_ins'),
                DB::raw('STDDEV(OPS) as sd_ops'),
                DB::raw('STDDEV(WEQ) as sd_weq'),
                DB::raw('STDDEV(ECT) as sd_ect'),
            ])->first();

        if (!$meanData || $meanData->total_n == 0) {
            return null;
        }

        // Hitung skor total konversi skala 100
        $skorTotal = ($meanData->ov + $meanData->ldi + $meanData->ins + $meanData->ops + $meanData->weq + $meanData->ect) / 6;
        $skorTotalSeratus = $skorTotal * 20;

        $status = ($skorTotalSeratus >= 75) ? 'STABIL' : (($skorTotalSeratus >= 50) ? 'PERLU PERHATIAN' : 'KRITIS');

        // 3. Simpan ringkasan ke tabel hasil_analisis_kesehatan
        return HasilAnalisisKesehatan::updateOrCreate(
            [
                'id_umkm' => $idUmkm,
                'periode' => $periode
            ],
            [
                'skor_total_kesehatan' => $skorTotalSeratus,
                'avg_ov'  => $meanData->ov,  'sd_ov'  => $meanData->sd_ov ?? 0,
                'avg_ldi' => $meanData->ldi, 'sd_ldi' => $meanData->sd_ldi ?? 0,
                'avg_ins' => $meanData->ins, 'sd_ins' => $meanData->sd_ins ?? 0,
                'avg_ops' => $meanData->ops, 'sd_ops' => $meanData->sd_ops ?? 0,
                'avg_weq' => $meanData->weq, 'sd_weq' => $meanData->sd_weq ?? 0,
                'avg_ect' => $meanData->ect, 'sd_ect' => $meanData->sd_ect ?? 0,
                'total_responden'              => $meanData->total_n,
                'total_laki_laki'              => $meanData->total_l,
                'total_perempuan'              => $meanData->total_p,
                'status_keseluruhan'           => $status
            ]
        );
    }
}