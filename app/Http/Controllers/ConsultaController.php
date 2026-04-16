<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultaController extends Controller
{
    public function create()
    {
        $medico = Auth::user()->medico;

        return view('consultas.create', compact('medico'));
    }

    public function buscarPaciente(Request $request)
    {
        $cpf = trim($request->input('cpf', ''));

        if (! preg_match('/^\d{3}\.\d{3}\.\d{3}-\d{2}$/', $cpf)) {
            return response()->json(
                ['erro' => 'CPF inválido. Use o formato 000.000.000-00.'],
                422
            );
        }

        $paciente = Paciente::where('cpf', $cpf)->first();

        if (! $paciente) {
            return response()->json(
                ['erro' => 'Cliente não está cadastrado no sistema.'],
                404
            );
        }

        return response()->json([
            'id_paciente' => $paciente->id_paciente,
            'nome'        => $paciente->nome,
            'cpf'         => $paciente->cpf,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_paciente'        => ['required', 'integer', 'exists:pacientes,id_paciente'],
            'descricao_sintomas' => ['required', 'string', 'max:2000'],
            'temperatura'        => ['required', 'numeric', 'between:30,45'],
            'peso'               => ['required', 'numeric', 'between:1,500'],
            'diagnostico'        => ['required', 'string', 'max:2000'],
            'tratamento_sugerido' => ['nullable', 'string', 'max:2000'],
        ], [
            'id_paciente.required'        => 'Busque e selecione um paciente antes de salvar.',
            'descricao_sintomas.required' => 'A descrição dos sintomas é obrigatória.',
            'temperatura.required'        => 'A temperatura é obrigatória.',
            'temperatura.between'         => 'A temperatura deve ser entre 30°C e 45°C.',
            'peso.required'               => 'O peso é obrigatório.',
            'peso.between'                => 'O peso deve ser entre 1 kg e 500 kg.',
            'diagnostico.required'        => 'O diagnóstico é obrigatório.',
        ]);

        $medico = Auth::user()->medico;

        $consulta = Consulta::create([
            'id_medico'          => $medico->id_medico,
            'id_paciente'        => $validated['id_paciente'],
            'descricao_sintomas' => $validated['descricao_sintomas'],
            'temperatura'        => $validated['temperatura'],
            'peso'               => $validated['peso'],
            'diagnostico'        => $validated['diagnostico'],
            'tratamento_sugerido' => $validated['tratamento_sugerido'] ?? null,
        ]);

        return redirect()
            ->route('consultas.show', $consulta->id_consulta)
            ->with('sucesso', 'Consulta incluída com sucesso!');
    }

    public function show(int $id)
    {
        $medico = Auth::user()->medico;

        $consulta = Consulta::where('id_consulta', $id)
            ->where('id_medico', $medico->id_medico)
            ->with(['paciente', 'medico'])
            ->firstOrFail();

        return view('consultas.show', compact('consulta'));
    }

    public function index()
    {
        $medico = Auth::user()->medico;

        $consultas = Consulta::where('id_medico', $medico->id_medico)
            ->with('paciente')
            ->orderByDesc('data_horario')
            ->get();

        return view('consultas.index', compact('consultas'));
    }
}
