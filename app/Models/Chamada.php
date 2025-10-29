<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Chamada extends Model
{
    use HasFactory;

    protected $fillable = [
        'turma_id',
        'token',
        'expires_at',
        'ativa',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'ativa' => 'boolean',
    ];

    public function turma()
    {
        return $this->belongsTo(Turma::class);
    }

    public function presencas()
    {
        return $this->hasMany(Presenca::class);
    }

    public static function criarChamada($turmaId, $duracaoMinutos = 15)
    {
        return self::create([
            'turma_id' => $turmaId,
            'token' => Str::random(32),
            'expires_at' => Carbon::now()->addMinutes($duracaoMinutos),
            'ativa' => true,
        ]);
    }

    public function isValida()
    {
        return $this->ativa && $this->expires_at->isFuture();
    }

    public function encerrar()
    {
        $this->update(['ativa' => false]);
    }
}