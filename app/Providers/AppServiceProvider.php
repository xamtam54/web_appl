<?php

namespace App\Providers;

use App\Models\Solicitud;
use App\Policies\SolicitudPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Solicitud::class => SolicitudPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
