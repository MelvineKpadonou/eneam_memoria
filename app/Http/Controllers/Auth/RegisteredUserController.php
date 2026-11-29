<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminAutorise;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // 1. Validation
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'matricule' => [
                Rule::requiredIf(function () use ($request) {
                    return !AdminAutorise::where('email', $request->email)->exists();
                }),
                'nullable', 'string', 'unique:'.User::class
            ],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            // Le mot de passe n'est requis que pour les étudiants
            'password' => [
                Rule::requiredIf(function () use ($request) {
                    return !AdminAutorise::where('email', $request->email)->exists();
                }),
                'nullable',
                'confirmed',
                Rules\Password::defaults()
            ],
            'role_demande' => ['required', 'in:lecteur,auteur'],
        ]);

        $role = 'etudiant';
        $roleVerifie = false;
        $motDePasseTemp = null;

        // 2. Vérification de la whitelist
        $autorisation = AdminAutorise::where('email', $request->email)->first();

        if ($autorisation) {
            $role = $autorisation->role; // 'admin' ou 'validateur'
            $roleVerifie = true;
            $motDePasseTemp = 'Eneam-' . rand(1000, 9999);
        } else {
            $role = $request->role_demande;
            $roleVerifie = false;
        }

        // 3. Création de l'utilisateur
        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'matricule' => $request->matricule ?? 'ADMIN-' . uniqid(),
            'email' => $request->email,
            'password' => $autorisation
                ? Hash::make($motDePasseTemp)
                : Hash::make($request->password),
            'role' => $role,
            'role_verifie' => $roleVerifie,
        ]);

        event(new Registered($user));

        // 4. Si c'est un admin/validateur, on affiche le mot de passe et on redirige vers login
        if ($motDePasseTemp) {
            return redirect()->route('login')->with('success', "Compte créé ! Votre mot de passe temporaire est : $motDePasseTemp");
        }

        // 5. Connexion automatique pour les étudiants
        Auth::login($user);
        return redirect(route('welcome', absolute: false));
    }
}
