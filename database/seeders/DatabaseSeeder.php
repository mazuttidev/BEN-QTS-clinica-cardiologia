<?php

namespace Database\Seeders;

use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $usuarioMedico = Usuario::create([
            'cpf'        => '111.111.111-11',
            'nome'       => 'Dr. Carlos Silva',
            'email'      => 'carlos.silva@clinica.com',
            'senha_hash' => Hash::make('password'),
            'perfil'     => 'medico',
            'ativo'      => true,
        ]);

        Medico::create([
            'id_usuario' => $usuarioMedico->id_usuario,
            'cpf'        => '111.111.111-11',
            'crm'        => 'CRM-SP-12345',
            'nome'       => 'Dr. Carlos Silva',
            'telefone'   => '(11) 99999-0001',
            'endereco'   => 'Rua das Flores, 100 - São Paulo/SP',
        ]);

        $usuarioAdmin = Usuario::create([
            'cpf'        => '222.222.222-22',
            'nome'       => 'Admin Sistema',
            'email'      => 'admin@clinica.com',
            'senha_hash' => Hash::make('password'),
            'perfil'     => 'admin',
            'ativo'      => true,
        ]);

        $usuarioAtendente = Usuario::create([
            'cpf'        => '333.333.333-33',
            'nome'       => 'Ana Souza',
            'email'      => 'ana.souza@clinica.com',
            'senha_hash' => Hash::make('password'),
            'perfil'     => 'atendente',
            'ativo'      => true,
        ]);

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
