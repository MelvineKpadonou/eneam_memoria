@extends('layout')

@section('titre', 'Rejeter le mémoire')

@section('content')
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="pe-7s-close-circle icon-gradient bg-ripe-malin"></i>
                </div>
                <div>
                    Rejeter le mémoire
                    <div class="page-title-subheading">Veuillez indiquer le motif du rejet.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="main-card mb-3 card">
                <div class="card-body">
                    <h5 class="card-title">Mémoire : {{ $memoire->titre }}</h5>
                    <p class="text-muted">Auteur : {{ $memoire->auteur->prenom }} {{ $memoire->auteur->nom }}</p>

                    <hr>

                    <form action="{{ route('admin.memoires.rejeter', $memoire) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="motif_rejet" class="form-label fw-bold">Motif du rejet (obligatoire)</label>
                            <textarea name="motif_rejet" id="motif_rejet" rows="5" class="form-control" required
                                placeholder="Expliquez pourquoi ce mémoire est rejeté..."></textarea>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.memoires.index') }}" class="btn btn-secondary">
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-danger">
                                Confirmer le rejet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
