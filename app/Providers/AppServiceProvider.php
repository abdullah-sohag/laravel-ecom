<?php

namespace App\Providers;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Gate::define('user', function (User $user) {
            return $user->role === 'u' || $user->role === 's' || $user->role === 'e' || $user->role === 'a';
        });

        Gate::define('admin', function (User $user) {
            return $user->role === 'a' || $user->role === 's' || $user->role === 'e';
        });

        Gate::define('editor', function (User $user) {
            return $user->role === 'e' || $user->role === 's';
        });

        Gate::define('superAdmin', function (User $user) {
            return $user->role === 's';
        });
        
        $this->configureDefaults();

        VerifyCsrfToken::except([
        '/payment/success',
        '/payment/fail',
        '/payment/cancel',
        '/payment/ipn',
        
    ]);

    URL::forceRootUrl(config('app.url'));
        // URL::forceScheme('https');

    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null
        );
    }
}
