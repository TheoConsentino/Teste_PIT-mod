<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Turma extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'disciplina',
        'professor_id',
    ];

    public function professor()
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function alunos()
    {
        return $this->belongsToMany(User::class, 'alunos', 'turma_id', 'user_id');
    }

    public function chamadas()
    {
        return $this->hasMany(Chamada::class);
    }
}