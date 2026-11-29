<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Favori;
use App\Models\Memoire;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriController extends Controller
{
    public function index(): View
{

    $favoris = auth()->user()->favoris()->with(['filiere', 'anneeAcademique', 'auteur'])->get();

   
    $memoires = $favoris->pluck('memoire');

    return view('Etudiant.favoris.index', compact('memoires'));
}
    public function store(Request $request, Memoire $memoire): RedirectResponse
    {
        Favori::firstOrCreate([
            'user_id' => $request->user()->id,
            'memoire_id' => $memoire->id,
        ]);

        return redirect()->route('favoris.index')->with('success', 'Mémoire ajouté aux favoris.');
    }

    public function destroy(Request $request, Memoire $memoire): RedirectResponse
    {
        Favori::where('user_id', $request->user()->id)
            ->where('memoire_id', $memoire->id)
            ->delete();

        return redirect()->route('favoris.index')->with('success', 'Mémoire retiré des favoris.');
    }
}
