<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Consulta extends Model
{
    protected $table = 'consultas';
    protected $primaryKey = 'id_consulta';
    public $timestamps = false;

    protected $fillable = [
        'codigo_unico',
        'data_horario',
        'id_medico',
        'id_paciente',
        'descricao_sintomas',
        'temperatura',
        'peso',
        'diagnostico',
        'tratamento_sugerido',
        'status_pagamento',
    ];

    protected function casts(): array
    {
        return [
            'data_horario' => 'datetime',
            'criado_em' => 'datetime',
            'temperatura' => 'decimal:1',
            'peso' => 'decimal:2',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Consulta $consulta) {
            $consulta->codigo_unico = 'CONS-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(6));
            $consulta->data_horario = now();
            $consulta->status_pagamento = 'pendente';
        });
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class, 'id_medico', 'id_medico');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente', 'id_paciente');
    }
}
