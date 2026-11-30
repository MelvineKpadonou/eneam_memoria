<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Consultation; // 👈 N'oubliez pas l'import
use Illuminate\Contracts\View\View;

class HistoriqueController extends Controller
{
    public function index(): View
    {
        // On récupère les consultations de l'utilisateur connecté
        $consultations = Consultation::with('memoire.filiere')
            ->where('user_id', auth()->id())
            ->latest('date_lecture')
            ->get(); // ou ->paginate(15)

        // On les envoie à la vue
        return view('Etudiant.historique.index', compact('consultations'));
    }
}
