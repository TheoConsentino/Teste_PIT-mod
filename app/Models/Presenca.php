<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presenca extends Model
{
    use HasFactory;

    protected $fillable = [
        'chamada_id',
        'aluno_id',
        'status',
        'latitude',
        'longitude',
    ];

    public function chamada()
    {
        return $this->belongsTo(Chamada::class);
    }

    public function aluno()
    {
        return $this->belongsTo(User::class, 'aluno_id');
    }

    public static function calcularDistancia($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // metros
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }

    public static function validarLocalizacao($latitude, $longitude)
    {
        // Coordenadas de Belo Horizonte - CEP 30431-228
        $latReferencia = -19.9245;
        $lonReferencia = -43.9352;
        $raioPermitido = 300; // metros
        
        $distancia = self::calcularDistancia($latitude, $longitude, $latReferencia, $lonReferencia);
        
        return $distancia <= $raioPermitido ? 'presente' : 'suspeito';
    }
}