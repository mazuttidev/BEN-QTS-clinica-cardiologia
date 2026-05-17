<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PacienteController extends Controller
{
    public function index()
    {
        $pacientes = Paciente::orderBy('nome')->get();

        return view('pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        return view('pacientes.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePaciente($request);

        Paciente::create($validated);

        return redirect()
            ->route('pacientes.index')
            ->with('sucesso', 'Paciente incluido com sucesso!');
    }

    public function show(Paciente $paciente)
    {
        $paciente->loadCount('consultas');

        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente)
    {
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente)
    {
        $validated = $this->validatePaciente($request, $paciente);

        $paciente->update($validated);

        return redirect()
            ->route('pacientes.show', $paciente)
            ->with('sucesso', 'Paciente atualizado com sucesso!');
    }

    public function destroy(Paciente $paciente)
    {
        if ($paciente->consultas()->exists()) {
            return back()->with('erro', 'Nao e possivel excluir um paciente com consultas vinculadas.');
        }

        $paciente->delete();

        return redirect()
            ->route('pacientes.index')
            ->with('sucesso', 'Paciente excluido com sucesso!');
    }

    private function validatePaciente(Request $request, ?Paciente $paciente = null): array
    {
        return $request->validate([
            'cpf' => [
                'required',
                'regex:/^\d{3}\.\d{3}\.\d{3}-\d{2}$/',
                Rule::unique('pacientes', 'cpf')->ignore($paciente?->id_paciente, 'id_paciente'),
            ],
            'nome' => ['required', 'string', 'max:255'],
            'telefone' => ['required', 'string', 'max:20'],
            'data_nascimento' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'cpf.required' => 'O CPF e obrigatorio.',
            'cpf.regex' => 'Use o formato 000.000.000-00 para o CPF.',
            'cpf.unique' => 'Ja existe um paciente cadastrado com este CPF.',
            'nome.required' => 'O nome e obrigatorio.',
            'telefone.required' => 'O telefone e obrigatorio.',
            'data_nascimento.required' => 'A data de nascimento e obrigatoria.',
            'data_nascimento.before_or_equal' => 'A data de nascimento nao pode ser futura.',
        ]);
    }
}
