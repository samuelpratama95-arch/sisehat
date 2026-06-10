<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilAnalisisKesehatan extends Model
{
    protected $table = 'hasil_analisis_kesehatan';
    protected $primaryKey = 'id_analisis';

    protected $fillable = [
        'id_umkm',
        'periode',
        'skor_total_kesehatan',
        'avg_ov', 'sd_ov',
        'avg_ldi', 'sd_ldi',
        'avg_ins', 'sd_ins',
        'avg_ops', 'sd_ops',
        'avg_weq', 'sd_weq',
        'avg_ect', 'sd_ect',
        'total_responden',
        'total_laki_laki',
        'total_perempuan',
        'status_keseluruhan',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }
}
