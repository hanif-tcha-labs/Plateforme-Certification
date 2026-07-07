<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    // Afficher toutes les formations
    public function index()
    {
        $formations = Formation::with('professeur')->get();
        return view('admin.formations.index', compact('formations'));
    }

    // Valider une formation
    public function valider($id)
    {
        $formation = Formation::findOrFail($id);
        $formation->statut = 'validee';
        $formation->save();

        return redirect()->route('admin.formations.index')
                        ->with('success', 'Formation validee avec succes !');
    }

    // Rejeter une formation
    public function rejeter($id)
    {
        $formation = Formation::findOrFail($id);
        $formation->statut = 'rejetee';
        $formation->save();

        return redirect()->route('admin.formations.index')
                        ->with('success', 'Formation rejetee !');
    }
}