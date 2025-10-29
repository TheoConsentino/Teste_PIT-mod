<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\PresencaController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/dashboard', function () {
    if (Auth::user()->isProfessor()) {
        return redirect()->route('professor.dashboard');
    }
    return redirect()->route('aluno.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rotas do Aluno
Route::middleware(['auth'])->prefix('aluno')->name('aluno.')->group(function () {
    Route::get('/dashboard', [AlunoController::class, 'dashboard'])->name('dashboard');
    Route::get('/notifications/check', [AlunoController::class, 'checkNotifications'])->name('check-notifications');
});

// Rotas do Professor
Route::middleware(['auth'])->prefix('professor')->name('professor.')->group(function () {
    Route::get('/dashboard', [ProfessorController::class, 'dashboard'])->name('dashboard');
    Route::post('/turma/{turma}/iniciar-chamada', [ProfessorController::class, 'iniciarChamada'])->name('iniciar-chamada');
    Route::get('/chamada/{chamada}', [ProfessorController::class, 'chamada'])->name('chamada');
    Route::patch('/presenca/{presenca}', [ProfessorController::class, 'atualizarPresenca'])->name('atualizar-presenca');
    Route::post('/chamada/{chamada}/encerrar', [ProfessorController::class, 'encerrarChamada'])->name('encerrar-chamada');
    Route::get('/chamada/{chamada}/status', [ProfessorController::class, 'statusPresencas'])->name('status-presencas');
    Route::get('/turma/{turma}/historico', [ProfessorController::class, 'historico'])->name('historico');
    Route::delete('/chamada/{chamada}/reverter', [ProfessorController::class, 'reverterChamada'])->name('reverter-chamada');
});

// Rotas de Presença (públicas para QR Code)
Route::get('/presenca/{token}', [PresencaController::class, 'show'])->name('presenca.show');
Route::post('/presenca/{token}/confirmar', [PresencaController::class, 'confirmar'])->name('presenca.confirmar');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
