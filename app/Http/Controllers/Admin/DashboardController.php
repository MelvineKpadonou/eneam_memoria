<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Memoire;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total' => Memoire::count(),
            'valides' => Memoire::where('statut', 'valide')->count(),
            'en_attente' => Memoire::where('statut', 'soumis')->count(),
            'rejetes' => Memoire::where('statut', 'rejete')->count(),
            'utilisateurs' => User::count(),
        ];


        return view('dashbord', compact('stats'));
    }
}
