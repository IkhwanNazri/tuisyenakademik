<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    // Senarai role dalam sistem
    public const ROLE_SUPERADMIN = 'superadmin';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_GURU = 'guru';
    public const ROLE_USER = 'user';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'ic',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Kawal akses ke panel Filament ikut role user
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if ($panel->getId() === 'admin') {
            return $this->isStaff();
        }

        // Portal guru lama tidak dipakai lagi. Guru guna /guru
        if ($panel->getId() === 'guru') {
            return false;
        }

        return true;
    }

    /** Superadmin atau admin */
    public function isStaff(): bool
    {
        return in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN], true);
    }

    public function isSuperadmin(): bool
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isGuru(): bool
    {
        return $this->role === self::ROLE_GURU;
    }

    /** Nama kelas yang diajar oleh guru ini. */
    public function kelasDiajar(): array
    {
        return $this->guru?->kelas ?? [];
    }

    /** Halaman utama ikut role selepas login */
    public function homeUrl(): string
    {
        return match (true) {
            $this->isStaff() => '/panel',
            $this->isGuru() => '/guru',
            default => '/dashboard',
        };
    }

    /** 800101-10-1234 -> 800101101234. Kosong = null. */
    public static function bersihIc(mixed $ic): mixed
    {
        return is_string($ic) ? (preg_replace('/[\s-]/', '', $ic) ?: null) : $ic;
    }

    /** IC untuk akaun baru. Null jika sudah dipakai akaun lain, supaya akaun tetap dapat dibuka selepas bayaran. */
    public static function icBebas(?string $ic): ?string
    {
        return $ic && self::where('ic', $ic)->doesntExist() ? $ic : null;
    }

    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
