<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'email',
        'telepon',
        'password',
        'temp_nis',
        'email_verified_at',
        'status',
        'pre_registered',
        'registered_at',
        'api_token_hash',
    ];

    protected $hidden = ['password', 'api_token_hash'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'registered_at' => 'datetime',
        'pre_registered' => 'boolean',
    ];

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isPendingApproval(): bool
    {
        return $this->status === 'pending_approval';
    }

    public function canBorrow(): bool
    {
        return $this->isActive();
    }

    /**
     * Peminjaman oleh anggota ini.
     *
     * @return HasMany<Peminjaman, $this>
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * Ulasan (rating) oleh anggota ini.
     *
     * @return HasMany<Ulasan, $this>
     */
    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'nis', 'nis');
    }
}
