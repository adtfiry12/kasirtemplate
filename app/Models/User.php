<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use app\Enum\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active'])]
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
            'is_active' => 'boolean'
        ];
    }

    // Helper Methods
    public function hasRole(UserRole|string ...$roles): bool {
        foreach ($roles as $role) {
            $roleValue = $role instanceof UserRole ? $role->value : $role;
            if ($this->role?->value === $roleValue) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool {
        return $this->role === UserRole::ADMIN;
    }

    public function isKurir(): bool {
        return $this->role === UserRole::KURIR;
    }

    public function isKasir(): bool {
        return $this->role === UserRole::KASIR;
    }

    public function isPelanggan(): bool {
        return $this->role === UserRole::PELANGGAN;
    }
}
