<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AlunoController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $turmas = $user->alunoTurmas()->with('professor')->get();
        
        $estatisticasGerais = [
            'total' => $user->presencas()->count(),
            'presentes' => $user->presencas()->where('status', 'presente')->count(),
            'ausentes' => $user->presencas()->where('status', 'ausente')->count(),
            'suspeitos' => $user->presencas()->where('status', 'suspeito')->count()
        ];
        
        $presencasPorTurma = $user->presencas()
            ->with(['chamada.turma'])
            ->get()
            ->groupBy('chamada.turma.disciplina');
        
        return view('aluno.dashboard', compact('turmas', 'estatisticasGerais', 'presencasPorTurma'));
    }

    public function checkNotifications()
    {
        $user = Auth::user();
        
        if (!$user->isAluno()) {
            return response()->json(null, 403);
        }
        
        $notificationKey = "notificacao_aluno_{$user->id}";
        $notification = Cache::get($notificationKey);
        
        if ($notification) {
            Cache::forget($notificationKey);
            return response()->json($notification);
        }
        
        return response()->json(null);
    }
}