@extends('Etudiant.includes.layout')

@section('titre', 'Fiche du mémoire')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- En-tête de la page -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Détails du mémoire</h2>
                    <p class="text-muted mb-0">Informations complètes sur le travail de recherche.</p>
                </div>
                <a href="{{ route('memoires.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Retour au catalogue
                </a>
            </div>

            <!-- Carte principale -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <!-- Titre -->
                    <div class="mb-4">
                        <h5 class="text-uppercase text-muted fw-bold mb-1">Titre du mémoire</h5>
                        <h3 class="fw-bold text-primary">{{ $memoire->titre }}</h3>
                    </div>

                    <!-- Auteur et Filière -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-uppercase text-muted fw-bold mb-1">Auteur</h5>
                            <p class="fs-5">
                                <i class="bi bi-person-circle me-2"></i>
                                {{ $memoire->auteur->nom ?? 'Inconnu' }} {{ $memoire->auteur->prenom ?? '' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-uppercase text-muted fw-bold mb-1">Filière</h5>
                            <p class="fs-5">
                                <i class="bi bi-building me-2"></i>
                                {{ $memoire->filiere->nom }}
                            </p>
                        </div>
                    </div>

                    <!-- Année et Statut -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-uppercase text-muted fw-bold mb-1">Année académique</h5>
                            <p class="fs-5">
                                <i class="bi bi-calendar3 me-2"></i>
                                {{ $memoire->anneeAcademique->annee }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-uppercase text-muted fw-bold mb-1">Statut</h5>
                            <p class="fs-5">
                                @if($memoire->statut === 'valide')
                                    <span class="badge bg-success">Validé</span>
                                @elseif($memoire->statut === 'rejete')
                                    <span class="badge bg-danger">Rejeté</span>
                                @else
                                    <span class="badge bg-warning text-dark">En attente</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Résumé -->
                    <div class="mb-4">
                        <h5 class="text-uppercase text-muted fw-bold mb-1">Résumé</h5>
                        <p class="text-justify" style="line-height: 1.8;">
                            {{ $memoire->resume }}
                        </p>
                    </div>

                    <!-- Mots-clés -->
                    <div class="mb-4">
                        <h5 class="text-uppercase text-muted fw-bold mb-2">Mots-clés</h5>
                        <div>
                            @forelse ($memoire->motCles as $motCle) {{-- ✅ Sans "s" --}}
                                <span class="badge bg-secondary me-2 mb-2 px-3 py-2">
                                    {{ $motCle->libelle }}
                                </span>
                            @empty
                                <span class="text-muted fst-italic">Aucun mot-clé défini.</span>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Pied de la carte (Actions) -->
                <div class="card-footer bg-light border-top p-4 d-flex justify-content-end gap-2">
                    <!-- Bouton Lire (PDF.js) -->
                    <a href="{{ route('memoires.lire', $memoire) }}" class="btn btn-info text-white" target="_blank">
                        <i class="bi bi-book"></i> Lire en ligne
                    </a>

                    <!-- Bouton Télécharger -->
                    @if($memoire->telechargement_autorise || auth()->user()->role === 'admin' || auth()->id() === $memoire->auteur_id)
                        <a href="{{ route('memoires.telecharger', $memoire) }}" class="btn btn-success">
                            <i class="bi bi-download"></i> Télécharger
                        </a>
                    @else
                        <button class="btn btn-secondary" disabled title="Téléchargement désactivé">
                            <i class="bi bi-lock"></i> Téléchargement désactivé
                        </button>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
