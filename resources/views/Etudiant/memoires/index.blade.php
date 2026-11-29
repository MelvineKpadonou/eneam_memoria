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
                    <a href="{{ route('memoires.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="bi bi-plus-lg"></i>
                        <span>Nouveau mémoire</span>
                    </a>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <!-- 👇 L'ID memoires-table est INDISPENSABLE pour DataTables -->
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
                                        <a href="{{ route('memoires.show', $memoire) }}" class="btn btn-sm btn-outline-primary me-1" title="Voir">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('memoires.edit', $memoire) }}" class="btn btn-sm btn-outline-secondary" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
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

                    <!-- ❌ On retire la pagination Laravel (car DataTables gère la sienne) -->
                    {{-- {{ $memoires->links() }} --}}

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
            "pageLength": 10, // Nombre d'éléments par page
            "order": [[ 3, "desc" ]], // Tri par défaut sur l'année (colonne 3) en ordre décroissant
            "responsive": true, // Rend le tableau adaptatif sur mobile
            "columnDefs": [
                { "orderable": false, "targets": 4 } // Désactive le tri sur la colonne "Actions"
            ]
        });
    });
</script>
@endpush
