<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ENGINEER = 0;
    public const ROLE_CHIEF_ENGINEER = 1;
    public const ROLE_ADMIN = 2;


    public function canCreateSpd(): bool
    {
        return $this->role >= self::ROLE_CHIEF_ENGINEER; // 1 atau 2
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN; // role 2 doang
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ENGINEER => 'Engineer',
            self::ROLE_CHIEF_ENGINEER => 'Chief Engineer',
            self::ROLE_ADMIN => 'Admin',
            default => 'Unknown',
        };
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'role' => 'integer',
        ];
    }
}