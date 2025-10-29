<?php

namespace App\Providers;

use App\Events\ChamadaIniciada;
use App\Listeners\NotificarAlunosChamada;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        ChamadaIniciada::class => [
            NotificarAlunosChamada::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}