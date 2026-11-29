@extends('Etudiant.includes.layout')

@section('titre', 'Mes mémoires')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- En-tête de la page -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Mes mémoires déposés</h2>
                        <p class="text-muted mb-0">Retrouvez ici tous les mémoires que vous avez soumis.</p>
                    </div>
                    <a href="{{ route('memoires.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Déposer un mémoire
                    </a>
                </div>

                <!-- Message de succès (si dépôt ou modification) -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Liste des mémoires -->
                <div class="row g-4">
                    @forelse($memoires as $memoire)
                        <div class="col-md-6">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold text-primary">{{ $memoire->titre }}</h5>
                                    <h6 class="card-subtitle mb-2 text-muted">
                                        <i class="bi bi-building"></i> {{ $memoire->filiere->nom }}
                                        <span class="mx-2">|</span>
                                        <i class="bi bi-calendar3"></i> {{ $memoire->anneeAcademique->annee }}
                                    </h6>
                                    <p class="card-text text-truncate" style="max-height: 60px;">{{ $memoire->resume }}</p>

                                    <!-- Statut du mémoire -->
                                    <div class="mb-3">
                                        @if($memoire->statut === 'valide')
                                            <span class="badge bg-success"><i class="bi bi-check-circle"></i> Validé</span>
                                        @elseif($memoire->statut === 'rejete')
                                            <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Rejeté</span>
                                            @if($memoire->motif_rejet)
                                                <div class="alert alert-danger mt-2 p-2 small">
                                                    <strong>Motif :</strong> {{ $memoire->motif_rejet }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="badge bg-warning text-dark"><i class="bi bi-clock-history"></i> En
                                                attente</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Actions (Voir, Lire, Télécharger) -->
                                <div class="card-footer bg-light border-top d-flex justify-content-between gap-2">
                                    <!-- Bouton Voir (Fiche détaillée) -->
                                    <a href="{{ route('memoires.show', $memoire) }}"
                                        class="btn btn-sm btn-outline-primary flex-fill" title="Voir la fiche">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <!-- Bouton Lire (PDF.js) -->
                                    <a href="{{ route('memoires.lire', $memoire) }}"
                                        class="btn btn-sm btn-outline-info flex-fill" title="Lire en ligne" target="_blank">
                                        <i class="bi bi-book"></i>
                                    </a>

                                    <!-- Bouton Télécharger -->
                                    @if($memoire->telechargement_autorise || auth()->user()->role === 'admin' || auth()->id() === $memoire->auteur_id)
                                        <a href="{{ route('memoires.telecharger', $memoire) }}"
                                            class="btn btn-sm btn-outline-success flex-fill" title="Télécharger le PDF">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @else
                                        <button class="btn btn-sm btn-outline-secondary flex-fill" disabled
                                            title="Téléchargement désactivé pour ce mémoire">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- Message si aucun mémoire -->
                        <div class="col-12 text-center py-5">
                            <div class="mb-3">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                            </div>
                            <h4 class="text-muted">Aucun mémoire déposé</h4>
                            <p class="text-muted mb-4">Vous n'avez encore soumis aucun mémoire.</p>
                            <a href="{{ route('memoires.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i> Déposer mon premier mémoire
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($memoires->hasPages())
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $memoires->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
