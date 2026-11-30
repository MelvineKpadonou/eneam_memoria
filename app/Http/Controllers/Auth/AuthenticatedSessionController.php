<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('Auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
  public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();
    $request->session()->regenerate();

    $user = auth()->user();

    // 1. Redirection pour l'ADMIN
    if ($user->role === 'admin') {
        return redirect()->intended(route('admin.dashboard'));
    }

    // 2. Redirection pour le VALIDATEUR
    if ($user->role === 'validateur') {
        return redirect()->intended(route('validation.index')); // ou la route de votre choix
    }

    // 3. Redirection par défaut pour les ÉTUDIANTS
    return redirect()->intended(route('welcome'));
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
