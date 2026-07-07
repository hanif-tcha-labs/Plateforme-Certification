<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\Inscription;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    // Liste des formations validées
    public function index()
    {
        $formations = Formation::with('professeur')
            ->where('statut', 'validee')
            ->get();

        // Récupérer les IDs des formations où l'étudiant est déjà inscrit
        $inscriptions = Inscription::where('etudiant_id', auth()->id())
            ->pluck('formation_id')
            ->toArray();

        return view('etudiant.formations.index', compact('formations', 'inscriptions'));
    }

    // Inscrire l'étudiant
    public function inscrire($id)
    {
        $dejaInscrit = Inscription::where('etudiant_id', auth()->id())
            ->where('formation_id', $id)
            ->exists();

        if ($dejaInscrit) {
            return redirect()->route('etudiant.formations.index')
                ->with('error', 'Vous êtes déjà inscrit à cette formation.');
        }

        Inscription::create([
            'etudiant_id' => auth()->id(),
            'formation_id' => $id,
            'date_inscription' => now()->toDateString(),
        ]);

        return redirect()->route('etudiant.formations.index')
            ->with('success', 'Inscription réussie !');
    }


    public function contenu($formation_id)
    {
        $formation = Formation::findOrFail($formation_id);

        $inscrit = Inscription::where('etudiant_id', auth()->id())
            ->where('formation_id', $formation_id)
            ->exists();

        if (!$inscrit) {
            return redirect()->route('etudiant.formations.index')
                ->with('error', 'Vous devez etre inscrit pour voir cette formation.');
        }

        return view('etudiant.formations.contenu', compact('formation'));
    }
}