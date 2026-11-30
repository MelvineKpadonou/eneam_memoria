<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Memoire;
use App\Models\MotCle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MemoireController extends Controller
{
    // Catalogue des mémoires
    public function index(Request $request)
    {
        $memoires = Memoire::with(['auteur', 'filiere', 'anneeAcademique'])
            ->where('statut', 'valide')
            ->when($request->filiere, function ($query, $filiere) {
                $query->where('filiere_id', $filiere);
            })
            ->when($request->annee_academique, function ($query, $annee) {
                $query->where('annee_academique_id', $annee);
            })
            ->latest()
            ->paginate(9);

        return view('Etudiant.memoires.index', [
            'memoires' => $memoires,
            'filieres' => Filiere::orderBy('nom')->get(),
            'anneesAcademiques' => AnneeAcademique::orderByDesc('annee')->get(),
        ]);
    }

    // Fiche détaillée
    public function show(Memoire $memoire)
    {
        // On charge les relations pour éviter les requêtes inutiles (N+1)
        $memoire->load(['auteur', 'filiere', 'anneeAcademique', 'motCles']);

        return view('Etudiant.memoires.show', ['memoire' => $memoire]);
    }

    // Formulaire de dépôt
    public function create()
    {
        return view('Etudiant.memoires.create', $this->donneesFormulaire());
    }

    // Enregistrement
    public function store(Request $request)
    {
        $donnees = $request->validate($this->regles(creation: true));
        $chemin = $request->file('fichier')->store('memoires', 'local');

        $memoire = Memoire::create([
            'titre' => $donnees['titre'],
            'resume' => $donnees['resume'],
            'fichier_path' => $chemin,
            'filiere_id' => $donnees['filiere_id'],
            'annee_academique_id' => $donnees['annee_academique_id'],
            'encadreur_id' => $donnees['encadreur_id'] ?? null,
            'auteur_id' => auth()->id(),
            'statut' => 'soumis',
        ]);

        $memoire->motCles()->sync($donnees['mot_cles'] ?? []);

        return redirect()->route('memoires.mes')->with('success', 'Mémoire déposé avec succès.');
    }

    // Modification
    public function edit(Memoire $memoire)
    {
        return view('Etudiant.memoires.edit', $this->donneesFormulaire() + [
            'memoire' => $memoire->load('motCles'),
        ]);
    }

    public function update(Request $request, Memoire $memoire)
    {
        // ... logique de mise à jour ...
    }

    // Suppression
    public function destroy(Memoire $memoire)
    {
        // ... logique de suppression ...
    }

    // Mes mémoires
    public function mesMemoires()
    {
        $memoires = Memoire::with(['filiere', 'anneeAcademique'])
            ->where('auteur_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('Etudiant.memoires.mes-memoires', ['memoires' => $memoires]);
    }

    // Lecture en ligne (Affiche la vue avec l'iframe/PDF.js)
    public function lire(Memoire $memoire)
    {
        // Enregistrer la consultation dans l'historique
        $memoire->consultations()->create([
            'user_id' => auth()->id(),
            'date_lecture' => now(),
        ]);

        return view('Etudiant.memoires.lire', ['memoire' => $memoire]);
    }

    // Téléchargement du fichier PDF
    public function telecharger(Memoire $memoire): BinaryFileResponse
    {
        // On vérifie que le fichier existe physiquement
        abort_unless(
            filled($memoire->fichier_path) && Storage::disk('local')->exists($memoire->fichier_path),
            404,
            'Le fichier de ce mémoire est introuvable.'
        );

        return response()->download(
            Storage::disk('local')->path($memoire->fichier_path),
            Str::slug($memoire->titre).'.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    // Affichage brut du fichier PDF (pour l'iframe ou PDF.js)
    public function fichier(Memoire $memoire): BinaryFileResponse
    {
        // On vérifie que le fichier existe physiquement
        abort_unless(
            filled($memoire->fichier_path) && Storage::disk('local')->exists($memoire->fichier_path),
            404,
            'Le fichier de ce mémoire est introuvable.'
        );

        // On affiche le fichier "inline" (dans le navigateur) au lieu de le télécharger
        return response()->file(
            Storage::disk('local')->path($memoire->fichier_path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.Str::slug($memoire->titre).'.pdf"',
            ]
        );
    }

    // Méthodes privées
    private function regles(bool $creation): array
    {
        return [
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['required', 'string', 'min:50'],
            'fichier' => [$creation ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:20480'], // 20 Mo max
            'filiere_id' => ['required', 'exists:filieres,id'],
            'annee_academique_id' => ['required', 'exists:annee_academiques,id'],
            'encadreur_id' => ['nullable', 'exists:users,id'],
            'mot_cles' => ['nullable', 'array'],
            'mot_cles.*' => ['exists:mot_cles,id'],
        ];
    }

    private function donneesFormulaire(): array
    {
        return [
            'filieres' => Filiere::orderBy('nom')->get(),
            'anneesAcademiques' => AnneeAcademique::orderByDesc('annee')->get(),
            'motCles' => MotCle::orderBy('libelle')->get(),
            'encadreurs' => User::where('role', 'encadreur')->orderBy('nom')->get(),
        ];
    }
}
