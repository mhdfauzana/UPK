<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
            'role' => UserRole::class,
        ];
    }

    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    public function isVerifikator(): bool
    {
        return $this->hasRole(UserRole::Verifikator) || $this->hasRole(UserRole::Admin);
    }

    public function isKurator(): bool
    {
        return $this->hasRole(UserRole::Kurator) || $this->hasRole(UserRole::Admin);
    }

    public function isBendahara(): bool
    {
        return $this->hasRole(UserRole::Bendahara) || $this->hasRole(UserRole::Admin);
    }

    public function isPimpinan(): bool
    {
        return $this->hasRole(UserRole::Pimpinan) || $this->hasRole(UserRole::Admin);
    }

    public function perkaras(): HasMany
    {
        return $this->hasMany(Perkara::class, 'kurator_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
