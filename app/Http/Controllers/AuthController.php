<?php

namespace App\Http\Controllers;

use App\Enums\AnalyticEvent;
use App\Http\Requests\RegisterRequest;
use App\Models\Analytic;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('pages.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            Analytic::record(AnalyticEvent::UserLoginFailed, meta: ['email' => $credentials['email']]);

            return back()->withErrors([
                'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        Analytic::record(AnalyticEvent::UserLogin);

        return redirect()->intended(route('home'))->with('success', 'Bienvenido de nuevo, '.$request->user()->name.'.');
    }

    public function showRegister(): View
    {
        return view('pages.auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']));

        Auth::login($user);
        $request->session()->regenerate();

        Analytic::record(AnalyticEvent::UserRegister, user: $user);

        return redirect()->intended(route('catalog'))->with('success', 'Cuenta creada. Bienvenido al arsenal, '.$user->name.'.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Analytic::record(AnalyticEvent::UserLogout);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Sesión cerrada.');
    }
}
