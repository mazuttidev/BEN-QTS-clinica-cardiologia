<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = [
        'cpf',
        'nome',
        'email',
        'senha_hash',
        'perfil',
        'ativo',
    ];

    protected $hidden = [
        'senha_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'criado_em' => 'datetime',
            'senha_hash' => 'hashed',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->senha_hash;
    }

    public function medico()
    {
        return $this->hasOne(Medico::class, 'id_usuario', 'id_usuario');
    }

    public function funcionario()
    {
        return $this->hasOne(Funcionario::class, 'id_usuario', 'id_usuario');
    }

    public function isMedico(): bool
    {
        return $this->perfil === 'medico';
    }

    public function isAdmin(): bool
    {
        return $this->perfil === 'admin';
    }

    public function isAtendente(): bool
    {
        return $this->perfil === 'atendente';
    }
}
