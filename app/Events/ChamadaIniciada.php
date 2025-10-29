<?php

namespace App\Events;

use App\Models\Chamada;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChamadaIniciada
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public Chamada $chamada
    ) {}
}