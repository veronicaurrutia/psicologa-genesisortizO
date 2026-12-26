<?php

namespace App\Providers;

use App\Enums\Rol;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('ver-mensajes', fn (User $user) => $user->rol === Rol::Psicologa);
        Gate::define('gestionar-usuarios', fn (User $user) => $user->rol === Rol::Administradora);

        RateLimiter::for('mensajes', fn (Request $request) => Limit::perMinutes(10, 5)->by($request->ip())
            ->response(fn () => redirect()->to(route('inicio').'#escribir')->withInput($request->except('_token'))
                ->withErrors(['envio' => 'Enviaste varios mensajes seguidos. Espera unos minutos y prueba de nuevo.'])));

        RateLimiter::for('entrar', fn (Request $request) => Limit::perMinute(5)->by($request->ip())
            ->response(fn () => redirect()->route('login')
                ->withErrors(['email' => 'Probaste muchas veces. Espera un minuto y vuelve a intentar.'])));
    }
}
