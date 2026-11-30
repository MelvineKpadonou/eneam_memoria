<style>
    /* Empêche le chevauchement du logo et du bouton hamburger quand le menu est replié */
    .closed-sidebar .app-header .app-header__logo {
        width: auto !important;
        min-width: 80px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 1rem;
        gap: 10px;
        flex-shrink: 0;
        z-index: 10;
    }

    .closed-sidebar .app-header .app-header__logo .header__pane {
        margin-left: auto;
        flex-shrink: 0;
    }

    /* Évite que le contenu central du header n'écrase la zone du logo */
    .app-header .app-header__content {
        flex: 1;
        min-width: 0;
    }

    /* Force l'affichage du nom et du rôle même quand le menu est replié */
    .closed-sidebar .app-header-right .header-user-info,
    .app-header-right .header-user-info {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        white-space: nowrap;
    }

    .app-header-right .widget-content-wrapper {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
    }

    /* Débloque l'ouverture et la visibilité du menu déroulant utilisateur */
    .app-header,
    .app-header .app-header__content,
    .app-header-right,
    .app-header-right .header-btn-lg,
    .app-header-right .widget-content,
    .app-header-right .widget-content-wrapper {
        overflow: visible !important;
    }

    .app-header-right .btn-group {
        position: relative;
        z-index: 1050;
    }

    .app-header-right .dropdown-menu {
        position: absolute !important;
        top: 100% !important;
        right: 0 !important;
        left: auto !important;
        z-index: 9999 !important;
        margin-top: 0.5rem !important;
    }

    .app-header-right .dropdown-menu.show {
        display: block !important;
    }
</style>

@php
    $profileUrl = \Illuminate\Support\Facades\Route::has('profile.edit')
        ? route('profile.edit')
        : (\Illuminate\Support\Facades\Route::has('profil')
            ? route('profil')
            : url('/profil'));
@endphp

<div class="app-header header-shadow">
    @include('layouts.logo')

    <div class="app-header__content">

        {{-- Partie gauche : recherche et liens --}}
        <div class="app-header-left">
            <div class="search-wrapper">
                <div class="input-holder">
                    <input type="text" class="search-input" placeholder="Rechercher un mémoire">
                    <button class="search-icon"><span></span></button>
                </div>
                <button class="btn-close"></button>
            </div>
        </div>

        {{-- Partie droite : utilisateur connecté --}}
        <div class="app-header-right">
            @auth
                <div class="header-btn-lg pe-0">
                    <div class="widget-content p-0">
                        <div class="widget-content-wrapper">
                            <div class="widget-content-left">
                                <div class="btn-group">
                                    <a id="userDropdownToggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false" class="p-0 btn">
                                        <img width="42" class="rounded-circle"
                                            src="{{ asset('eneam-memoria/assets/images/avatars/1.jpg') }}" alt="">
                                        <i class="fa fa-angle-down ms-2 opacity-8"></i>
                                    </a>
                                    <div id="userDropdownMenu" tabindex="-1" role="menu" aria-hidden="true"
                                        class="dropdown-menu dropdown-menu-end">
                                        <a href="{{ route('admin.profile.edit') }}" class="dropdown-item">Mon profil</a>
                                        <div class="dropdown-divider"></div>
                                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                                            @csrf
                                            <button type="submit" class="dropdown-item w-100 text-start">Se
                                                déconnecter</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="widget-content-left ms-3 header-user-info">
                                <div class="widget-heading">{{ auth()->user()->nom }}</div>
                                <div class="widget-subheading">{{ ucfirst(auth()->user()->role) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endauth
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('userDropdownToggle');
        const menu = document.getElementById('userDropdownMenu');

        if (toggle && menu) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const isOpen = menu.classList.contains('show');
                document.querySelectorAll('.app-header-right .dropdown-menu.show').forEach(el => {
                    el.classList.remove('show');
                });

                if (!isOpen) {
                    menu.classList.add('show');
                    toggle.setAttribute('aria-expanded', 'true');
                } else {
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('click', function (e) {
                if (!menu.contains(e.target) && !toggle.contains(e.target)) {
                    menu.classList.remove('show');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>
