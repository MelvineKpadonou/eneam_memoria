@extends('Etudiant.includes.layout')

@section('titre', 'Lecture - ' . $memoire->titre)

@section('content')
<div class="container-fluid py-5">
    <div class="row">
        <div class="col-12">

            <!-- En-tête de la page -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">
                        <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                        {{ $memoire->titre }}
                    </h2>
                    <p class="text-muted mb-0">Lecture en ligne du document PDF</p>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('memoires.index', $memoire) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Retour à la fiche
                    </a>

                    @if ($memoire->telechargement_autorise)
                        <a href="{{ route('memoires.telecharger', $memoire) }}" class="btn btn-primary">
                            <i class="bi bi-download"></i> Télécharger
                        </a>
                    @endif
                </div>
            </div>

            <!-- Carte contenant le lecteur PDF -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-file-pdf text-danger me-2"></i> Document PDF
                    </h5>
                </div>
                <div class="card-body p-0 bg-secondary bg-opacity-10">
                    <!-- Le lecteur PDF (iframe) -->
                    <iframe
                        src="{{ route('memoires.fichier', $memoire) }}#toolbar=1&navpanes=0&view=FitH"
                        title="Lecture de {{ $memoire->titre }}"
                        class="w-100"
                        style="height: calc(100vh - 280px); min-height: 600px; border: 0;"
                    ></iframe>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
