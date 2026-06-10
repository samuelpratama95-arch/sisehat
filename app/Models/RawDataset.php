<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RawDataset extends Model
{
    use HasFactory;

    // Mengunci nama tabel agar Laravel membaca 'raw_dataset' (tanpa akhiran 's')
    protected $table = 'raw_dataset';

    // Karena tabel ini tidak memiliki kolom created_at dan updated_at bawaan Laravel
    public $timestamps = false;

    // Membuka proteksi kolom agar data fleksibel saat diolah
    protected $guarded = [];
}