<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    const ROLE_ADMIN = 'admin';
    const ROLE_PROFESSOR = 'revisor';
    const ROLE_USER = 'autor';

    const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_PROFESSOR,
        self::ROLE_USER
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo',
        'ativo',
        'especialidade',
        'universidade',
        'foto',
        'comissao_internacional',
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
            'email_verified_at'       => 'datetime',
            'password'                => 'hashed',
            'comissao_internacional'  => 'boolean',
        ];
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto && Storage::disk('public')->exists($this->foto)) {
            return asset('storage/' . $this->foto);
        }

        $initials = urlencode(substr($this->name, 0, 2));
        return "https://ui-avatars.com/api/?name={$initials}&background=011835&color=ffbb70&size=200&bold=true";
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function isAdmin(): bool
    {
        return $this->tipo === self::ROLE_ADMIN;
    }

    public function isProfessor(): bool
    {
        return $this->tipo === self::ROLE_PROFESSOR;
    }
}
