<?php

namespace App\Actions\Fortify;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\LoginResponse;

class AuthenticateUser
{
    public function authenticate(Request $request)
    {
        
        $loginRequest = new LoginRequest();
        $loginRequest->setContainer(app())->setRedirector(app('redirect'));

        
        $loginRequest->merge($request->only('email', 'password'));

      
        $validated = $loginRequest->validateResolved();

        $credentials = $loginRequest->only('email', 'password');

        if (! Auth::attempt($credentials, $request->filled('remember'))) {
            throw ValidationException::withMessages([
                'email' => '認証情報が一致しません。',
            ]);
        }

        return app(LoginResponse::class);
    }
}
