<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'questions';
    protected $primaryKey = 'id_question';

    public $timestamps = false;

    protected $fillable = [
        'code',
        'pilar',
        'pertanyaan_en',
        'pertanyaan_id',
        'target_role',
        'created_at',
    ];

    public function scopeForRole(Builder $query, string $role): Builder
    {
        return $query->where('target_role', $role);
    }

    public static function pilarLabels(): array
    {
        return [
            'INS' => 'Institutional Resources',
            'OV' => 'Organizational Values',
            'OPS' => 'Operational Stability',
            'ECT' => 'Economic Performance',
            'LDI' => 'Leader Involvement',
            'WEQ' => 'Quality of Workplace',
        ];
    }

    public function getPilarLabelAttribute(): string
    {
        return self::pilarLabels()[$this->pilar] ?? $this->pilar;
    }
}
