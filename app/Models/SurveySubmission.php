<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveySubmission extends Model
{
    protected $table = 'survey_submissions';
    protected $primaryKey = 'id_submission';

    public $timestamps = false;

    protected $fillable = [
        'id_umkm',
        'id_user',
        'nama_responden',
        'gender',
        'periode',
        'tipe',
        'created_at',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(SurveyAnswer::class, 'id_submission', 'id_submission');
    }
}
