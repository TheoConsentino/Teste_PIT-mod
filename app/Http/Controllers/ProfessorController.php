<?php

namespace App\Http\Controllers;

use App\Models\Turma;
use App\Models\Chamada;
use App\Models\Presenca;
use App\Events\ChamadaIniciada;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProfessorController extends Controller
{
    public function dashboard()
    {
        $turmas = auth()->user()->turmas()->with('alunos')->get();
        return view('professor.dashboard', compact('turmas'));
    }

    public function iniciarChamada(Turma $turma)
    {
        // Encerrar chamadas ativas anteriores
        $turma->chamadas()->where('ativa', true)->update(['ativa' => false]);
        
        $chamada = Chamada::criarChamada($turma->id);
        
        // Criar presenças para todos os alunos da turma
        foreach ($turma->alunos as $aluno) {
            Presenca::create([
                'chamada_id' => $chamada->id,
                'aluno_id' => $aluno->id,
                'status' => 'ausente'
            ]);
        }
        
        // Disparar evento para notificar alunos
        ChamadaIniciada::dispatch($chamada);
        
        return redirect()->route('professor.chamada', $chamada);
    }

    public function chamada(Chamada $chamada)
    {
        if (!$chamada->isValida()) {
            return redirect()->route('professor.dashboard')->with('error', 'Chamada expirada ou inválida');
        }

        $qrCodeUrl = route('presenca.show', $chamada->token);
        $qrCode = QrCode::size(300)->generate($qrCodeUrl);
        
        $presencas = $chamada->presencas()->with('aluno')->get();
        
        return view('professor.chamada', compact('chamada', 'qrCode', 'presencas'));
    }

    public function atualizarPresenca(Request $request, Presenca $presenca)
    {
        $request->validate([
            'status' => 'required|in:presente,ausente,suspeito'
        ]);

        $presenca->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }

    public function encerrarChamada(Chamada $chamada)
    {
        $chamada->encerrar();
        return redirect()->route('professor.dashboard')->with('success', 'Chamada encerrada');
    }

    public function statusPresencas(Chamada $chamada)
    {
        $presencas = $chamada->presencas()->with('aluno')->get();
        return response()->json($presencas);
    }

    public function historico(Turma $turma)
    {
        $chamadas = $turma->chamadas()
            ->with(['presencas.aluno'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('professor.historico', compact('turma', 'chamadas'));
    }

    public function reverterChamada(Chamada $chamada)
    {
        $chamada->presencas()->delete();
        $chamada->delete();
        
        return redirect()->back()->with('success', 'Chamada revertida com sucesso');
    }
}