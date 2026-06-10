<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Umkm extends Model
{
    protected $table = 'umkm';
    protected $primaryKey = 'id_umkm';

    protected $fillable = [
        'nama_umkm',
        'jenis_bisnis',
        'umur_perusahaan',
        'nomor_nib',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_umkm', 'id_umkm');
    }

    public function hasilAnalisis(): HasMany
    {
        return $this->hasMany(HasilAnalisisKesehatan::class, 'id_umkm', 'id_umkm');
    }
}
