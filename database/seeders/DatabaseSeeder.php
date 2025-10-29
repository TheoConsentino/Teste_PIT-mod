<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Turma;
use App\Models\Aluno;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Criar professor
        $professor = User::create([
            'name' => 'Professor João',
            'email' => 'professor@escola.com',
            'tipo' => 'professor',
            'password' => Hash::make('123456'),
        ]);

        // Criar alunos
        $aluno1 = User::create([
            'name' => 'Maria Silva',
            'matricula' => '2024001',
            'tipo' => 'aluno',
            'password' => Hash::make('123456'),
        ]);

        $aluno2 = User::create([
            'name' => 'João Santos',
            'matricula' => '2024002',
            'tipo' => 'aluno',
            'password' => Hash::make('123456'),
        ]);

        $aluno3 = User::create([
            'name' => 'Ana Costa',
            'matricula' => '2024003',
            'tipo' => 'aluno',
            'password' => Hash::make('123456'),
        ]);

        // Criar turma
        $turma = Turma::create([
            'nome' => '3ºA',
            'disciplina' => 'Matemática',
            'professor_id' => $professor->id,
        ]);

        // Matricular alunos na turma
        Aluno::create(['user_id' => $aluno1->id, 'turma_id' => $turma->id]);
        Aluno::create(['user_id' => $aluno2->id, 'turma_id' => $turma->id]);
        Aluno::create(['user_id' => $aluno3->id, 'turma_id' => $turma->id]);
    }
}
