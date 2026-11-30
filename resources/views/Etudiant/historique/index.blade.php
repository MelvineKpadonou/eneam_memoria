@extends('Etudiant.includes.layout')

@section('titre', 'Historique de lecture')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-12">

            <div class="card shadow-sm border-0">
                <!-- En-tête de la carte -->
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-clock-history text-primary me-2"></i>
                        Historique de lecture
                    </h5>
                    <a href="{{ route('memoires.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Retour au catalogue
                    </a>
                </div>

                <!-- Corps de la carte -->
                <div class="card-body p-4">

                    @if($consultations->isNotEmpty())
                        <div class="table-responsive">
                            <table id="historique-table" class="table table-hover align-middle w-100" style="width:100%">
                                <thead class="table-light">
                                    <tr>
                                        <th>Mémoire</th>
                                        <th>Filière</th>
                                        <th>Date de lecture</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($consultations as $consultation)
                                    <tr>
                                        <td class="fw-medium">{{ $consultation->memoire->titre ?? 'Mémoire supprimé' }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $consultation->memoire->filiere->nom ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ \Carbon\Carbon::parse($consultation->date_lecture)->format('d/m/Y à H:i') }}
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-1">
                                                <!-- Bouton Voir -->
                                                <a href="{{ route('memoires.show', $consultation->memoire_id) }}" class="btn btn-sm btn-outline-primary" title="Voir la fiche">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <!-- Bouton Lire -->
                                                <a href="{{ route('memoires.lire', $consultation->memoire_id) }}" class="btn btn-sm btn-outline-info" title="Lire en ligne" target="_blank">
                                                    <i class="bi bi-book"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination (si vous utilisez paginate dans le contrôleur) -->
                        <div class="mt-3">
                            {{-- {{ $consultations->links() }} --}}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-clock fs-1 d-block mb-3 text-muted"></i>
                            <h4 class="text-muted">Aucune lecture pour le moment</h4>
                            <p class="text-muted mb-4">Commencez par explorer le catalogue pour lire des mémoires.</p>
                            <a href="{{ route('memoires.index') }}" class="btn btn-primary">
                                <i class="bi bi-search"></i> Parcourir le catalogue
                            </a>
                        </div>
                    @endif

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
        // On vérifie que le tableau existe pour éviter l'erreur DataTables
        if ($('#historique-table').length > 0) {
            $('#historique-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
                },
                "pageLength": 10,
                "order": [[ 2, "desc" ]], // Tri par date décroissante
                "responsive": true,
                "columnDefs": [
                    { "orderable": false, "targets": 3 } // Désactive le tri sur la colonne Actions
                ]
            });
        }
    });
</script>
@endpush
