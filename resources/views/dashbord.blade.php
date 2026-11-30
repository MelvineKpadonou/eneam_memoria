@extends('layout')

@section('titre', 'Tableau de bord')

@section('content')
    <div class="row">
        <!-- Carte 1 : Total -->
        <div class="col-md-6 col-xl-3">
            <div class="card mb-3 widget-content bg-midnight-bloom">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading">Total Mémoires</div>
                        <div class="widget-subheading">Tous les mémoires</div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-white"><span>{{ $stats['total'] }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte 2 : Validés -->
        <div class="col-md-6 col-xl-3">
            <div class="card mb-3 widget-content bg-arielle-smile">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading">Validés</div>
                        <div class="widget-subheading">Mémoires publiés</div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-white"><span>{{ $stats['valides'] }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte 3 : En Attente -->
        <div class="col-md-6 col-xl-3">
            <div class="card mb-3 widget-content bg-grow-early">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading">En Attente</div>
                        <div class="widget-subheading">À vérifier</div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-white"><span>{{ $stats['en_attente'] }}</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Carte 4 : Rejetés -->
        <div class="col-md-6 col-xl-3">
            <div class="card mb-3 widget-content bg-ripe-malin">
                <div class="widget-content-wrapper text-white">
                    <div class="widget-content-left">
                        <div class="widget-heading">Rejetés</div>
                        <div class="widget-subheading">Mémoires refusés</div>
                    </div>
                    <div class="widget-content-right">
                        <div class="widget-numbers text-white"><span>{{ $stats['rejetes'] }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION UTILISATEURS (Optionnelle) --}}
    <div class="row">
        <div class="col-md-12">
            <div class="main-card mb-3 card">
                <div class="card-header">Informations générales</div>
                <div class="card-body">
                    <p class="mb-0">Il y a actuellement <strong>{{ $stats['utilisateurs'] }}</strong> utilisateurs inscrits sur la plateforme.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
