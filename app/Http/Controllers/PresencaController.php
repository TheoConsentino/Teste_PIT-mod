<?php

namespace App\Http\Controllers;

use App\Models\Chamada;
use App\Models\Presenca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PresencaController extends Controller
{
    public function show($token)
    {
        $chamada = Chamada::where('token', $token)->first();

        if (! $chamada || ! $chamada->isValida()) {
            return view('presenca.expirada');
        }

        return view('presenca.confirmar', compact('chamada'));
    }

    public function confirmar(Request $request, $token)
    {
        $chamada = Chamada::where('token', $token)->first();

        if (! $chamada || ! $chamada->isValida()) {
            return response()->json(['error' => 'Chamada expirada ou inválida'], 400);
        }

        if (! Auth::check()) {
            return response()->json(['error' => 'Usuário não autenticado'], 401);
        }

        $user = Auth::user(); // Esta linha agora é segura

        if (! $user->isAluno()) {
            return response()->json(['error' => 'Apenas alunos podem registrar presença'], 403);
        }

        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $presenca = Presenca::where('chamada_id', $chamada->id)
            ->where('aluno_id', $user->id)
            ->first();

        if (! $presenca) {
            return response()->json(['error' => 'Aluno não está matriculado nesta turma'], 403);
        }

        $status = Presenca::validarLocalizacao($request->latitude, $request->longitude);
        $status = 'presente';

        $presenca->update([
            'status' => $status,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return response()->json([
            'success' => true,
            'status' => $status,
            'message' => $status == 'presente' ? 'Presença confirmada!' : 'Localização suspeita - aguarde validação do professor',
        ]);
    }
}
