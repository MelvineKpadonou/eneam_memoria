@extends('Etudiant.includes.layout')

@section('titre', 'Catalogue des mémoires')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <div class="card shadow-sm border-0">
                <!-- En-tête de la carte -->
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-journal-bookmark-fill text-primary me-2"></i>
                        Liste des mémoires
                    </h5>
                    
                </div>

                <!-- Corps de la carte -->
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table id="memoires-table" class="table table-hover align-middle w-100" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Titre</th>
                                    <th>Auteur</th>
                                    <th>Filière</th>
                                    <th>Année</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($memoires as $memoire)
                                <tr>
                                    <td class="fw-medium">{{ $memoire->titre }}</td>
                                    <td>
                                        {{ $memoire->auteur->nom ?? 'Inconnu' }}
                                        {{ $memoire->auteur->prenom ?? '' }}
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $memoire->filiere->nom }}</span>
                                    </td>
                                    <td>{{ $memoire->anneeAcademique->annee }}</td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <!-- 1. Bouton Voir (Fiche) -->
                                            <a href="{{ route('memoires.show', $memoire) }}" class="btn btn-sm btn-outline-primary" title="Voir la fiche">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <!-- 2. Bouton Lire (PDF.js) -->
                                            <a href="{{ route('memoires.lire', $memoire) }}" class="btn btn-sm btn-outline-info" title="Lire en ligne" target="_blank">
                                                <i class="bi bi-book"></i>
                                            </a>

                                            <!-- 3. Bouton Télécharger -->
                                            @if($memoire->telechargement_autorise || auth()->user()->role === 'admin' || auth()->id() === $memoire->auteur_id)
                                                <a href="{{ route('memoires.telecharger', $memoire) }}" class="btn btn-sm btn-outline-success" title="Télécharger le PDF">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            @else
                                                <button class="btn btn-sm btn-outline-secondary" disabled title="Téléchargement désactivé">
                                                    <i class="bi bi-lock"></i>
                                                </button>
                                            @endif

                                            <!-- 4. Bouton Favoris (Ajouter / Retirer) -->
                                            @if(auth()->user()->favoris->contains($memoire->id))
                                                {{-- Si déjà en favori : bouton pour retirer (cœur plein) --}}
                                                <form action="{{ route('favoris.destroy', $memoire) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Retirer des favoris">
                                                        <i class="bi bi-heart-fill"></i>
                                                    </button>
                                                </form>
                                            @else
                                                {{-- Si pas encore en favori : bouton pour ajouter (cœur vide) --}}
                                                <form action="{{ route('favoris.store', $memoire) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Ajouter aux favoris">
                                                        <i class="bi bi-heart"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                        Aucun mémoire trouvé.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery (nécessaire pour DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#memoires-table').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
            },
            "pageLength": 10,
            "order": [[ 3, "desc" ]],
            "responsive": true,
            "columnDefs": [
                { "orderable": false, "targets": 4 }
            ]
        });
    });
</script>
@endpush
