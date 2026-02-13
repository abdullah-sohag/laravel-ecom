<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Contracts\VerifyEmailResponse;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // register response
        $this->app->instance(RegisterResponse::class, new class implements RegisterResponse
        {
            public function toResponse($request)
            {
                return redirect('/user');
            }
        });

        // log in response
        $this->app->instance(LoginResponse::class, new class implements LoginResponse
        {
            public function toResponse($request)
            {
                return redirect('/user');
            }
        });

        // log Out response
        $this->app->instance(LogoutResponse::class, new class implements LogoutResponse
        {
            public function toResponse($request)
            {
                return redirect('/');
            }
        });

        // email verify response
        $this->app->instance(VerifyEmailResponse::class, new class implements VerifyEmailResponse
        {
            public function toResponse($request)
            {
                return redirect('/email-veryfied');
            }
        });

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        // register
        Fortify::registerView(function () {
            return view('auth.register');
        });

        // login
        Fortify::loginView(function () {
            return view('auth.login');
        });

        // veryfy email
        Fortify::verifyEmailView(function () {
            return view('auth.emailVerify');
        });

        // confirm Password
        Fortify::confirmPasswordView(
            function () {
                return view('auth.confirm-password');
            }
        );

        // forget Password
        Fortify::requestPasswordResetLinkView(
            function () {
                return view('auth.forget-password');
            }
        );

        Fortify::resetPasswordView(
            function (Request $request) {
                return view('auth.reset-password', ['request' => $request]);
            }
        );

        // custom authentication
        Fortify::authenticateUsing(function (Request $request) {

            $user = User::where('email', $request->email)
                ->orWhere('username', $request->email)
                ->first();
            if ($user && Hash::check($request->password, $user->password)) {
                return $user;
            }
        });

        
        // two factor
        Fortify::twoFactorChallengeView(function () {
            return view('auth.two_factor_challenge');
        });

    }
}
