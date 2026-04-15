<?php

namespace Database\Seeders;

use App\Models\Paciente;
use Illuminate\Database\Seeder;

class PacienteSeeder extends Seeder
{
    public function run(): void
    {
        Paciente::create([
            'cpf'             => '444.444.444-44',
            'nome'            => 'João Oliveira',
            'telefone'        => '(11) 98888-0001',
            'data_nascimento' => '1985-03-15',
        ]);

        Paciente::create([
            'cpf'             => '555.555.555-55',
            'nome'            => 'Maria Fernanda Costa',
            'telefone'        => '(11) 97777-0002',
            'data_nascimento' => '1990-07-22',
        ]);
    }
}
