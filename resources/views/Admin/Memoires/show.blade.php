@extends('layout')

@section('titre', 'Détails du mémoire')

@section('content')
    <!-- En-tête de la page -->
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-look icon-gradient bg-mean-fruit"></i>
                </div>
                <div>
                    Détails du mémoire
                    <div class="page-title-subheading">Informations complètes sur le travail de recherche.</div>
                </div>
            </div>
            <div class="page-title-actions">
                <a href="{{ route('admin.memoires.index') }}" class="btn btn-secondary btn-shadow">
                    <i class="pe-7s-back"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="main-card mb-3 card">
                <div class="card-header">
                    <i class="pe-7s-note2 me-2"></i> Fiche du mémoire
                </div>
                <div class="card-body">

                    <!-- Titre -->
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase fw-bold mb-1">Titre du mémoire</h6>
                        <h3 class="text-primary fw-bold mb-0">{{ $memoire->titre }}</h3>
                    </div>

                    <!-- Auteur et Filière -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase fw-bold mb-1">Auteur</h6>
                            <p class="fs-6">
                                <i class="pe-7s-user text-primary me-1"></i>
                                {{ $memoire->auteur->nom ?? 'Inconnu' }} {{ $memoire->auteur->prenom ?? '' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase fw-bold mb-1">Filière</h6>
                            <p class="fs-6">
                                <i class="pe-7s-culture text-primary me-1"></i>
                                {{ $memoire->filiere->nom }}
                            </p>
                        </div>
                    </div>

                    <!-- Année et Statut -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase fw-bold mb-1">Année académique</h6>
                            <p class="fs-6">
                                <i class="pe-7s-date text-primary me-1"></i>
                                {{ $memoire->anneeAcademique->annee }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase fw-bold mb-1">Statut</h6>
                            <p class="fs-6">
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
                        <h6 class="text-muted text-uppercase fw-bold mb-1">Résumé</h6>
                        <p style="line-height: 1.8; text-align: justify;">
                            {{ $memoire->resume }}
                        </p>
                    </div>

                    <!-- Mots-clés -->
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase fw-bold mb-2">Mots-clés</h6>
                        <div>
                            @forelse ($memoire->motCles as $motCle)
                                <span class="badge bg-secondary me-2 mb-2 px-3 py-2">
                                    {{ $motCle->libelle }}
                                </span>
                            @empty
                                <span class="text-muted fst-italic">Aucun mot-clé défini.</span>
                            @endforelse
                        </div>
                    </div>

                    <!-- Motif de rejet (visible seulement si rejeté) -->
                    @if($memoire->statut === 'rejete' && $memoire->motif_rejet)
                        <div class="alert alert-danger mt-4">
                            <h6 class="fw-bold"><i class="pe-7s-attention me-1"></i> Motif du rejet :</h6>
                            <p class="mb-0">{{ $memoire->motif_rejet }}</p>
                        </div>
                    @endif

                </div>

                <!-- Pied de la carte (Actions) -->
                <div class="card-footer d-flex justify-content-end gap-2 bg-white">
                    <!-- Bouton Lire (PDF.js) -->
                    <a href="{{ route('admin.memoires.lire', $memoire) }}" class="btn btn-info text-white" target="_blank">
                        <i class="pe-7s-book-open me-1"></i> Lire en ligne
                    </a>

                    
                </div>
            </div>
        </div>
    </div>
@endsection
