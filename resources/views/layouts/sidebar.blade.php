<div class="app-sidebar sidebar-shadow">
    @include('layouts.logo')

    <div class="scrollbar-sidebar">
        <div class="app-sidebar__inner">
            <ul class="vertical-nav-menu">

                <li class="app-sidebar__heading">Accueil</li>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-home"></i>
                        Tableau de bord
                    </a>
                </li>

                {{-- ========================================== --}}
                {{-- SECTION : VALIDATION (Admin ET Validateur) --}}
                {{-- ========================================== --}}
                @if (in_array(auth()->user()?->role, ['validateur', 'admin']))
                    <li class="app-sidebar__heading">Validation</li>

                    {{-- Lien spécifique au validateur --}}
                    @if(auth()->user()->role === 'validateur')
                        <li>
                            <a href="{{ route('validateur.index') }}" class="{{ request()->routeIs('validateur.index') ? 'mm-active' : '' }}">
                                <i class="metismenu-icon pe-7s-check"></i>
                                Mémoires à valider
                            </a>
                        </li>
                    @endif

                    {{-- Lien spécifique à l'admin pour la validation --}}
                    @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.memoires.index') }}" class="{{ request()->routeIs('admin.memoires.*') ? 'mm-active' : '' }}">
                                <i class="metismenu-icon pe-7s-check"></i>
                                Mémoires à valider
                            </a>
                        </li>
                    @endif
                @endif


            </ul>
        </div>
    </div>
</div>
