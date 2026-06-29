<?php

namespace App\Models;

use App\Notifications\AutorPasswordResetNotification;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Autor extends Authenticatable implements CanResetPasswordContract
{
    use HasFactory, Notifiable, CanResetPassword;

    protected $table = 'autors';

    protected $fillable = [
        'nome',
        'email',
        'password',
        'telefone',
        'instituicao',
        'pais',
        'cidade',
        'orcid',
        'curriculo',
        'area',
        'conflito',
        'foto_perfil',
        'ativo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'conflito' => 'boolean',
        'termos' => 'boolean',
    ];

    public function artigos()
    {
        return $this->hasMany(Artigo::class, 'autor_id');
    }

    public function sendPasswordResetNotification($token): void
    {
        $expiry = config('auth.passwords.autores.expire', 60);
        $this->notify(new AutorPasswordResetNotification($token, $expiry));
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto_perfil && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->foto_perfil)) {
            return asset('storage/' . $this->foto_perfil);
        }

        $initials = urlencode(mb_substr($this->nome, 0, 2));
        return "https://ui-avatars.com/api/?name={$initials}&background=011835&color=ffbb70&size=200&bold=true";
    }
}
