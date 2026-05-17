<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MedicoController extends Controller
{
    public function index()
    {
        $medicos = Medico::with('usuario')
            ->orderBy('nome')
            ->get();

        return view('medicos.index', compact('medicos'));
    }

    public function create()
    {
        return view('medicos.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateMedico($request);

        DB::transaction(function () use ($validated) {
            $usuario = Usuario::create([
                'cpf' => $validated['cpf'],
                'nome' => $validated['nome'],
                'email' => $validated['email'],
                'senha_hash' => Hash::make($validated['senha']),
                'perfil' => 'medico',
                'ativo' => $validated['ativo'] ?? true,
            ]);

            Medico::create([
                'id_usuario' => $usuario->id_usuario,
                'cpf' => $validated['cpf'],
                'crm' => $validated['crm'],
                'nome' => $validated['nome'],
                'telefone' => $validated['telefone'],
                'endereco' => $validated['endereco'],
            ]);
        });

        return redirect()
            ->route('medicos.index')
            ->with('sucesso', 'Medico incluido com sucesso!');
    }

    public function show(Medico $medico)
    {
        $medico->load('usuario')->loadCount('consultas');

        return view('medicos.show', compact('medico'));
    }

    public function edit(Medico $medico)
    {
        $medico->load('usuario');

        return view('medicos.edit', compact('medico'));
    }

    public function update(Request $request, Medico $medico)
    {
        $medico->load('usuario');

        $validated = $this->validateMedico($request, $medico);

        DB::transaction(function () use ($validated, $medico) {
            $usuario = $medico->usuario;

            $usuario->fill([
                'cpf' => $validated['cpf'],
                'nome' => $validated['nome'],
                'email' => $validated['email'],
                'ativo' => $validated['ativo'] ?? false,
            ]);

            if (! empty($validated['senha'])) {
                $usuario->senha_hash = Hash::make($validated['senha']);
            }

            $usuario->save();

            $medico->update([
                'cpf' => $validated['cpf'],
                'crm' => $validated['crm'],
                'nome' => $validated['nome'],
                'telefone' => $validated['telefone'],
                'endereco' => $validated['endereco'],
            ]);
        });

        return redirect()
            ->route('medicos.show', $medico)
            ->with('sucesso', 'Medico atualizado com sucesso!');
    }

    public function destroy(Medico $medico)
    {
        if ($medico->consultas()->exists()) {
            return back()->with('erro', 'Nao e possivel excluir um medico com consultas vinculadas.');
        }

        DB::transaction(function () use ($medico) {
            $usuario = $medico->usuario;

            if ($usuario) {
                $usuario->delete();
                return;
            }

            $medico->delete();
        });

        return redirect()
            ->route('medicos.index')
            ->with('sucesso', 'Medico excluido com sucesso!');
    }

    private function validateMedico(Request $request, ?Medico $medico = null): array
    {
        $usuarioId = $medico?->usuario?->id_usuario;
        $senhaRules = $medico
            ? ['nullable', 'string', 'min:6', 'confirmed']
            : ['required', 'string', 'min:6', 'confirmed'];

        return $request->validate([
            'cpf' => [
                'required',
                'regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$/',
                Rule::unique('medicos', 'cpf')->ignore($medico?->id_medico, 'id_medico'),
                Rule::unique('usuarios', 'cpf')->ignore($usuarioId, 'id_usuario'),
            ],
            'crm' => [
                'required',
                'string',
                'max:20',
                Rule::unique('medicos', 'crm')->ignore($medico?->id_medico, 'id_medico'),
            ],
            'nome' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:20'],
            'endereco' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('usuarios', 'email')->ignore($usuarioId, 'id_usuario'),
            ],
            'senha' => $senhaRules,
            'ativo' => ['boolean'],
        ], [
            'cpf.required' => 'O CPF e obrigatorio.',
            'cpf.regex' => 'Use o formato 000.000.000-00 para o CPF.',
            'cpf.unique' => 'Ja existe um usuario ou medico com este CPF.',
            'crm.required' => 'O CRM e obrigatorio.',
            'crm.unique' => 'Ja existe um medico cadastrado com este CRM.',
            'nome.required' => 'O nome e obrigatorio.',
            'telefone.required' => 'O telefone e obrigatorio.',
            'endereco.required' => 'O endereco e obrigatorio.',
            'email.required' => 'O e-mail e obrigatorio.',
            'email.email' => 'Informe um e-mail valido.',
            'email.unique' => 'Ja existe um usuario cadastrado com este e-mail.',
            'senha.required' => 'A senha e obrigatoria.',
            'senha.min' => 'A senha deve ter ao menos 6 caracteres.',
            'senha.confirmed' => 'A confirmacao da senha nao confere.',
        ]);
    }
}
