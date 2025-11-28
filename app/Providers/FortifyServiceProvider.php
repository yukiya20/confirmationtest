<?php

namespace App\Providers;

use App\Models\User;
use App\Actions\Fortify\AuthenticateUser;
use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Http\Requests\LoginRequest as FortifyLoginRequest;
use Laravel\Fortify\Contracts\LoginResponse;
use App\Actions\Fortify\CustomLoginResponse;
use App\Http\Requests\LoginRequest as AppLoginRequest;
class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
         $this->app->bind(
            FortifyLoginRequest::class,
            AppLoginRequest::class,
        );

        $this->app->singleton(LoginResponse::class, CustomLoginResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Fortify 標準アクション
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::loginView(fn () => view('auth.login'));
        Fortify::registerView(fn () => view('auth.register'));
        Fortify::authenticateUsing(function (Request $request) {
            
            Validator::make(
                $request->all(),
                [
                    'email'    => ['required', 'email'],
                    'password' => ['required'],
                ],
                [
                    'email.required'    => 'メールアドレスを入力してください。',
                    'email.email'       => 'メールアドレスはメール形式で入力してください。',
                    'password.required' => 'パスワードを入力してください。',
                ]
            )->validate();
                    
                    $user = User::where('email', $request->email)->first();
                    
                    if (! $user) {
                        throw ValidationException::withMessages([
                            'email' => 'ログイン情報が登録されていません',
                        ]);
                    }
                    
                    if (! Hash::check($request->password, $user->password)) {
                        throw ValidationException::withMessages([
                            'email' => 'ログイン情報が登録されていません',
                        ]);
                    }
                    
                    return $user;
        });
                
                Fortify::loginView(fn () => view('auth.login'));
                
                Fortify::registerView(fn () => view('auth.register'));
                
                $this->app->singleton(LogoutResponse::class, function () {
                    return new class implements LogoutResponse {
                        
                        public function toResponse($request)
                        {
                            return redirect('/login');
                        }
                    };
                });
                
                RateLimiter::for('login', function (Request $request) {
                    $email = (string) $request->email;
                    
                    return Limit::perMinute(5)->by($email.$request->ip());
                });
    }
}
