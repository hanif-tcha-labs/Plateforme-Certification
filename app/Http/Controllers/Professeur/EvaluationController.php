<?php
namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\ResultatQuiz;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = ResultatQuiz::with(['etudiant', 'quiz.formation'])
            ->whereHas('quiz.formation', fn($query) => $query->where('professeur_id', auth()->id()))
            ->get();

        $formationIds = $evaluations->pluck('quiz.formation_id')->filter()->unique();
        $etudiantIds = $evaluations->pluck('etudiant_id')->unique();

        $certifications = Certification::whereIn('etudiant_id', $etudiantIds)
            ->whereIn('formation_id', $formationIds)
            ->get()
            ->keyBy(fn ($certification) => $certification->etudiant_id . '-' . $certification->formation_id . '-' . $certification->quiz_id);

        return view('professeur.evaluations.index', compact('evaluations', 'certifications'));
    }
}
