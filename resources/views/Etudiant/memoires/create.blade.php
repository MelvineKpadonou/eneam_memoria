@extends('Etudiant.includes.layout')

@section('titre', 'Déposer un mémoire')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <!-- En-tête de la carte -->
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Déposer un nouveau mémoire</h5>
                    <a href="{{ route('memoires.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Retour au catalogue
                    </a>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Le formulaire contient des erreurs. Corrigez les champs en rouge.
                        </div>
                    @endif

                    <form action="{{ route('memoires.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Auteur (non modifiable) -->
                        <div class="mb-3">
                            <label for="auteur" class="form-label fw-bold">Auteur</label>
                            <input type="text" id="auteur" class="form-control bg-light"
                                   value="{{ auth()->user()->prenom }} {{ auth()->user()->nom }}" disabled>
                        </div>

                        <!-- Titre -->
                        <div class="mb-3">
                            <label for="titre" class="form-label fw-bold">Titre du mémoire</label>
                            <input type="text" name="titre" id="titre" value="{{ old('titre') }}" required
                                   class="form-control @error('titre') is-invalid @enderror"
                                   placeholder="Entrez le titre de votre mémoire">
                            @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Résumé -->
                        <div class="mb-3">
                            <label for="resume" class="form-label fw-bold">Résumé</label>
                            <textarea name="resume" id="resume" rows="5" required minlength="50"
                                      class="form-control @error('resume') is-invalid @enderror"
                                      placeholder="Rédigez un résumé de votre mémoire (50 caractères minimum)...">{{ old('resume') }}</textarea>
                            <small class="form-text text-muted">50 caractères minimum.</small>
                            @error('resume') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Filière et Année -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="filiere_id" class="form-label fw-bold">Filière</label>
                                <select name="filiere_id" id="filiere_id" required
                                        class="form-select @error('filiere_id') is-invalid @enderror">
                                    <option value="" disabled {{ old('filiere_id') ? '' : 'selected' }}>Sélectionner une filière</option>
                                    @foreach ($filieres as $filiere)
                                        <option value="{{ $filiere->id }}" {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                            {{ $filiere->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('filiere_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="annee_academique_id" class="form-label fw-bold">Année académique</label>
                                <select name="annee_academique_id" id="annee_academique_id" required
                                        class="form-select @error('annee_academique_id') is-invalid @enderror">
                                    <option value="" disabled {{ old('annee_academique_id') ? '' : 'selected' }}>Sélectionner une année</option>
                                    @foreach ($anneesAcademiques as $annee)
                                        <option value="{{ $annee->id }}" {{ old('annee_academique_id') == $annee->id ? 'selected' : '' }}>
                                            {{ $annee->libelle ?? $annee->annee }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('annee_academique_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Mots-clés -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Mots-clés</label>
                            <div class="p-3 bg-light rounded border">
                                @foreach ($motCles as $motCle)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="mot_cles[]"
                                               id="mot_cle_{{ $motCle->id }}" value="{{ $motCle->id }}"
                                               {{ in_array($motCle->id, old('mot_cles', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="mot_cle_{{ $motCle->id }}">
                                            {{ $motCle->libelle }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('mot_cles') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <!-- Fichier PDF -->
                        <div class="mb-4">
                            <label for="fichier" class="form-label fw-bold">Fichier du mémoire (PDF)</label>
                            <input type="file" name="fichier" id="fichier" accept="application/pdf" required
                                   class="form-control @error('fichier') is-invalid @enderror">
                            <small class="form-text text-muted">Format PDF uniquement, 20 Mo maximum.</small>
                            @error('fichier') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-end gap-2 border-top pt-3">
                            <a href="{{ route('memoires.index') }}" class="btn btn-outline-secondary">
                                Annuler
                            </a>
                            <button type="reset" class="btn btn-outline-danger">
                                Effacer
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cloud-arrow-up"></i> Soumettre le mémoire
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
