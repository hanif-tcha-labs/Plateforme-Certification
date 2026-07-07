<?php
namespace App\Http\Controllers\Professeur;
use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::where('professeur_id', auth()->id())->get();
        return view('professeur.formations.index', compact('formations'));
    }

    public function create()
    {
        return view('professeur.formations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:200',
            'description' => 'required|string',
        ]);

        Formation::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'professeur_id' => auth()->id(),
            'statut' => 'en_attente',
        ]);

        return redirect()->route('professeur.formations.index')
                        ->with('success', 'Formation creee avec succes !');
    }

    public function edit($id)
    {
        $formation = Formation::where('id', $id)
                              ->where('professeur_id', auth()->id())
                              ->firstOrFail();
        return view('professeur.formations.edit', compact('formation'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required|string|max:200',
            'description' => 'required|string',
        ]);

        $formation = Formation::where('id', $id)
                              ->where('professeur_id', auth()->id())
                              ->firstOrFail();

        $formation->update([
            'titre' => $request->titre,
            'description' => $request->description,
        ]);

        return redirect()->route('professeur.formations.index')
                        ->with('success', 'Formation modifiee avec succes !');
    }

    public function destroy($id)
{
    $formation = Formation::where('id', $id)
        ->where('professeur_id', auth()->id())
        ->firstOrFail();

    // Supprimer les donnees liees d'abord
    foreach ($formation->quiz as $quiz) {
        $quiz->resultats()->delete();
        $quiz->questions()->delete();
        $quiz->delete();
    }
    // Supprimer les inscriptions
    $formation->inscriptions()->delete();

    // Supprimer la formation
    $formation->delete();

    return redirect()->route('professeur.formations.index')
        ->with('success', 'Formation supprimee avec succes.');
}
}