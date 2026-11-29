@extends('layout')

@section('titre', 'Gestion des mémoires')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="main-card mb-3 card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Tous les mémoires</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="memoires-table" class="table table-hover table-striped align-middle w-100"
                            style="width:100%">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Auteur</th>
                                    <th>Filière</th>
                                    <th>Année</th>
                                    <th>Statut</th>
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
                                        <td>
                                            @if($memoire->statut === 'valide')
                                                <span class="badge bg-success">Validé</span>
                                            @elseif($memoire->statut === 'rejete')
                                                <span class="badge bg-danger">Rejeté</span>
                                            @else
                                                <span class="badge bg-warning text-dark">En attente</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-1">
                                                <!-- Voir -->
                                                <a href="{{ route('admin.memoires.show', $memoire) }}"
                                                    class="btn btn-sm btn-outline-primary" title="Voir la fiche">
                                                    <i class="pe-7s-look"></i>
                                                </a>

                                                <!-- Lire -->
                                                <a href="{{ route('admin.memoires.lire', $memoire) }}"
                                                    class="btn btn-sm btn-outline-info" title="Lire en ligne" target="_blank">
                                                    <i class="fa fa-book"></i>
                                                </a>

                                                @if($memoire->statut === 'soumis')
                                                    <!-- Valider (Formulaire direct) -->
                                                    <form action="{{ route('admin.memoires.valider', $memoire) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success" title="Valider">
                                                            <i class="pe-7s-check"></i>
                                                        </button>
                                                    </form>

                                                    <!-- Rejeter (Ouvre la modale) -->
                                                   <a href="{{ route('admin.memoires.formRejet', $memoire) }}" class="btn btn-sm btn-danger" title="Rejeter">
    <i class="pe-7s-close"></i>
</a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>




                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="pe-7s-info fs-1 d-block mb-3"></i>
                                            Aucun mémoire trouvé.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $memoires->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    <style>
        /* Forcer la modale à passer AU-DESSUS de l'écran gris */
        .modal {
            z-index: 1060 !important;
        }

        .modal-backdrop {
            z-index: 1050 !important;
        }

        .modal-content {
            z-index: 1061 !important;
            position: relative;
        }
    </style>



@endsection

@push('scripts')
    <!-- jQuery (nécessaire pour DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        $(document).ready(function () {
            $('#memoires-table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/fr-FR.json"
                },
                "pageLength": 10,
                "order": [[3, "desc"]],
                "responsive": true,
                "columnDefs": [
                    { "orderable": false, "targets": 5 } // Désactive le tri sur la colonne Actions
                ]
            });
        });
    </script>
@endpush
