<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    public $timestamps = false;

    protected $fillable = [
        'id_umkm',
        'nama_user',
        'name',
        'email',
        'password',
        'role',
        'gender',
        'age',
        'business_type',
        'company_age',
        'bio',
        'created_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'id_umkm', 'id_umkm');
    }

    public function getAuthIdentifierName(): string
    {
        return 'id_user';
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->name ?: $this->nama_user;
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Admin',
            'owner' => 'Owner',
            'employee' => 'Employee',
            default => ucfirst((string) $this->role),
        };
    }

    public function getGenderLabelAttribute(): string
    {
        return match ((int) $this->gender) {
            1 => 'Male',
            2 => 'Female',
            default => '-',
        };
    }

    public function getBusinessTypeLabelAttribute(): string
    {
        if ($this->relationLoaded('umkm') && $this->umkm?->jenis_bisnis) {
            return $this->umkm->jenis_bisnis;
        }

        return $this->business_type ?: '-';
    }

    public function getCompanyAgeLabelAttribute(): ?int
    {
        if ($this->relationLoaded('umkm') && $this->umkm?->umur_perusahaan !== null) {
            return (int) $this->umkm->umur_perusahaan;
        }

        return $this->company_age !== null ? (int) $this->company_age : null;
    }

    public function getAvatarNameAttribute(): string
    {
        return urlencode($this->display_name);
    }
}
