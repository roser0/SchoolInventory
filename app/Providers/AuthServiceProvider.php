<?php

namespace App\Providers;

use App\Models\Aula;
use App\Models\Objeto;
use App\Models\Asignacion;
use App\Models\User;
use App\Policies\AulaPolicy;
use App\Policies\ObjetoPolicy;
use App\Policies\AsignacionPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Aula::class => AulaPolicy::class,
        Objeto::class => ObjetoPolicy::class,
        Asignacion::class => AsignacionPolicy::class,
        User::class => UserPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
