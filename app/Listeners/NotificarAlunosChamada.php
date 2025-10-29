<?php

namespace App\Listeners;

use App\Events\ChamadaIniciada;
use Illuminate\Support\Facades\Cache;

class NotificarAlunosChamada
{
    public function handle(ChamadaIniciada $event): void
    {
        $chamada = $event->chamada;
        $turma = $chamada->turma;
        
        // Armazenar notificação no cache para cada aluno
        foreach ($turma->alunos as $aluno) {
            $notificationKey = "notificacao_aluno_{$aluno->id}";
            
            Cache::put($notificationKey, [
                'type' => 'nova_chamada',
                'turma' => $turma->nome,
                'token' => $chamada->token,
                'expires_at' => $chamada->expires_at->format('H:i:s'),
                'created_at' => now()
            ], now()->addMinutes(15));
        }
    }
}