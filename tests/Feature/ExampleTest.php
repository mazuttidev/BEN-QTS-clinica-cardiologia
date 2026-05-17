<?php

namespace Tests\Feature;

use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitante_e_redirecionado_para_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_atendente_consegue_manter_paciente(): void
    {
        $atendente = $this->criarUsuario('atendente');

        $this->actingAs($atendente)
            ->post(route('pacientes.store'), [
                'cpf' => '123.456.789-10',
                'nome' => 'Paciente Teste',
                'telefone' => '(11) 99999-1111',
                'data_nascimento' => '1990-05-10',
            ])
            ->assertRedirect(route('pacientes.index'));

        $paciente = Paciente::where('cpf', '123.456.789-10')->firstOrFail();

        $this->actingAs($atendente)
            ->put(route('pacientes.update', $paciente), [
                'cpf' => '123.456.789-10',
                'nome' => 'Paciente Atualizado',
                'telefone' => '(11) 99999-2222',
                'data_nascimento' => '1990-05-10',
            ])
            ->assertRedirect(route('pacientes.show', $paciente));

        $this->assertDatabaseHas('pacientes', [
            'cpf' => '123.456.789-10',
            'nome' => 'Paciente Atualizado',
        ]);

        $this->actingAs($atendente)
            ->delete(route('pacientes.destroy', $paciente))
            ->assertRedirect(route('pacientes.index'));

        $this->assertDatabaseMissing('pacientes', ['cpf' => '123.456.789-10']);
    }

    public function test_atendente_consegue_manter_medico_com_usuario(): void
    {
        $atendente = $this->criarUsuario('atendente');

        $this->actingAs($atendente)
            ->post(route('medicos.store'), [
                'cpf' => '222.333.444-55',
                'crm' => 'CRM-SP-99999',
                'nome' => 'Dra. Teste',
                'telefone' => '(11) 98888-1111',
                'endereco' => 'Rua Teste, 100',
                'email' => 'medico.teste@clinica.com',
                'senha' => 'password',
                'senha_confirmation' => 'password',
                'ativo' => '1',
            ])
            ->assertRedirect(route('medicos.index'));

        $medico = Medico::where('crm', 'CRM-SP-99999')->firstOrFail();

        $this->assertDatabaseHas('usuarios', [
            'cpf' => '222.333.444-55',
            'email' => 'medico.teste@clinica.com',
            'perfil' => 'medico',
        ]);

        $this->actingAs($atendente)
            ->put(route('medicos.update', $medico), [
                'cpf' => '222.333.444-55',
                'crm' => 'CRM-SP-99999',
                'nome' => 'Dra. Teste Atualizada',
                'telefone' => '(11) 98888-2222',
                'endereco' => 'Rua Teste, 200',
                'email' => 'medico.atualizado@clinica.com',
                'senha' => '',
                'senha_confirmation' => '',
                'ativo' => '1',
            ])
            ->assertRedirect(route('medicos.show', $medico));

        $this->assertDatabaseHas('medicos', [
            'crm' => 'CRM-SP-99999',
            'nome' => 'Dra. Teste Atualizada',
        ]);

        $this->assertDatabaseHas('usuarios', [
            'email' => 'medico.atualizado@clinica.com',
        ]);

        $this->actingAs($atendente)
            ->delete(route('medicos.destroy', $medico))
            ->assertRedirect(route('medicos.index'));

        $this->assertDatabaseMissing('medicos', ['crm' => 'CRM-SP-99999']);
        $this->assertDatabaseMissing('usuarios', ['email' => 'medico.atualizado@clinica.com']);
    }

    public function test_medico_nao_acessa_cadastros_de_apoio(): void
    {
        $medicoUsuario = $this->criarUsuario('medico');

        $this->actingAs($medicoUsuario)
            ->get(route('pacientes.index'))
            ->assertForbidden();

        $this->actingAs($medicoUsuario)
            ->get(route('medicos.index'))
            ->assertForbidden();
    }

    private function criarUsuario(string $perfil): Usuario
    {
        return Usuario::create([
            'cpf' => match ($perfil) {
                'atendente' => '111.111.111-11',
                'medico' => '222.222.222-22',
                default => '333.333.333-33',
            },
            'nome' => ucfirst($perfil) . ' Teste',
            'email' => $perfil . '@teste.com',
            'senha_hash' => Hash::make('password'),
            'perfil' => $perfil,
            'ativo' => true,
        ]);
    }
}
