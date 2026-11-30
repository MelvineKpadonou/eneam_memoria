@extends('layouts.auth')

@section('titre', 'Inscription')

@section('content')
    <h5 class="card-title mb-4">Créer un compte</h5>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nom et Prénom -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror"
                    value="{{ old('nom') }}" required autofocus>
                @error('nom')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control @error('prenom') is-invalid @enderror"
                    value="{{ old('prenom') }}" required>
                @error('prenom')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Adresse e-mail</label>
            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required>
            <small class="text-muted">Utilisez votre e-mail professionnel si vous êtes admin/validateur.</small>
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Matricule -->
        <div class="mb-3">
            <label for="matricule" class="form-label">Matricule (Étudiants uniquement)</label>
            <input type="text" name="matricule" id="matricule" class="form-control @error('matricule') is-invalid @enderror"
                value="{{ old('matricule') }}">
            <small class="text-muted">Laissez vide si vous êtes administrateur ou validateur.</small>
            @error('matricule')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Rôle demandé -->
        <div class="mb-3">
            <label class="form-label fw-bold">Je suis :</label>
            <select name="role_demande" id="role_demande" class="form-select @error('role_demande') is-invalid @enderror"
                required>
                <option value="lecteur" {{ old('role_demande') == 'lecteur' ? 'selected' : '' }}>
                    Étudiant en 1ère ou 2ème année (Lecteur)
                </option>
                <option value="auteur" {{ old('role_demande') == 'auteur' ? 'selected' : '' }}>
                    Étudiant en 3ème année (Auteur)
                </option>
            </select>
            @error('role_demande')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Mot de passe -->
        <div class="row mb-4">
            <div class="col-md-6">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror" required>
                <small class="text-muted">Admins : tapez n'importe quoi.</small>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Confirmer</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                    required>
                <small class="text-muted">Admins : retapez n'importe quoi.</small>
            </div>
        </div>

        <!-- Bouton -->
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-primary">S'inscrire</button>
        </div>

        <!-- Lien vers connexion -->
        <p class="text-center mb-0">
            Déjà un compte ?
            <a href="{{ route('login') }}">Se connecter</a>
        </p>
    </form>
@endsection
