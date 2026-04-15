<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $table = 'medicos';
    protected $primaryKey = 'id_medico';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'cpf',
        'crm',
        'nome',
        'telefone',
        'endereco',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    public function consultas()
    {
        return $this->hasMany(Consulta::class, 'id_medico', 'id_medico');
    }
}
