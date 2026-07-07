<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\CertificationController as MainCertificationController;
use App\Models\Certification;
use App\Models\ResultatQuiz;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = ResultatQuiz::with(['etudiant', 'quiz.formation'])->get();

        $formationIds = $evaluations->pluck('quiz.formation_id')->filter()->unique();
        $etudiantIds = $evaluations->pluck('etudiant_id')->unique();

        $certifications = Certification::whereIn('etudiant_id', $etudiantIds)
            ->whereIn('formation_id', $formationIds)
            ->get()
            ->keyBy(fn ($certification) => $certification->etudiant_id . '-' . $certification->formation_id . '-' . $certification->quiz_id);

        return view('admin.evaluations.index', compact('evaluations', 'certifications'));
    }

    public function valider($id)
    {
        $evaluation = ResultatQuiz::with(['etudiant', 'quiz.formation'])->findOrFail($id);

        if ($evaluation->statut !== 'termine') {
            return back()->with('error', 'Impossible de valider une évaluation non terminée.');
        }

        $formation = $evaluation->quiz->formation;

        $certification = Certification::updateOrCreate([
            'etudiant_id' => $evaluation->etudiant_id,
            'formation_id' => $formation->id,
            'quiz_id' => $evaluation->quiz_id,
        ], [
            'statut' => 'validee_admin',
            'note_finale' => $evaluation->note_finale ?? $evaluation->note,
            'date_obtention' => now(),
        ]);

        try {
            $fileName = app(MainCertificationController::class)->createPdfFile($certification);

            // Assurer la sauvegarde des métadonnées du certificat
            $certification->fichier_pdf = $fileName;
            $certification->pdf_path = $fileName;
            $certification->statut = 'validee_admin';
            $certification->date_obtention = now();
            $certification->save();

            return back()->with('success', 'Évaluation validée et certificat généré.');
        } catch (\Throwable $e) {
            // Journaliser l'erreur si possible et retourner un message lisible
            logger()->error('Erreur génération certificat: ' . $e->getMessage(), [
                'evaluation_id' => $evaluation->id,
                'certification_id' => $certification->id,
            ]);

            return back()->with('error', 'Erreur lors de la génération du certificat : ' . $e->getMessage());
        }
    }

    public function generatePendingCertifications()
    {
        $evaluations = ResultatQuiz::with(['etudiant', 'quiz.formation'])
            ->where('statut', 'termine')
            ->get();

        $count = 0;

        foreach ($evaluations as $evaluation) {
            $formation = $evaluation->quiz->formation;
            if (!$formation) continue;

            $cert = Certification::updateOrCreate([
                'etudiant_id' => $evaluation->etudiant_id,
                'formation_id' => $formation->id,
                'quiz_id' => $evaluation->quiz_id,
            ], [
                'statut' => 'en_attente',
                'note_finale' => $evaluation->note_finale ?? $evaluation->note,
                'date_obtention' => null,
            ]);

            $count++;
        }

        return back()->with('success', "$count certifications créées/confirmées pour les évaluations terminées.");
    }

    public function rejeter($id)
    {
        $evaluation = ResultatQuiz::with(['quiz.formation'])->findOrFail($id);
        $formation = $evaluation->quiz->formation;

        Certification::updateOrCreate([
            'etudiant_id' => $evaluation->etudiant_id,
            'formation_id' => $formation->id,
            'quiz_id' => $evaluation->quiz_id,
        ], [
            'statut' => 'rejetee',
            'note_finale' => $evaluation->note_finale ?? $evaluation->note,
            'date_obtention' => null,
            'fichier_pdf' => null,
            'pdf_path' => null,
        ]);

        return back()->with('success', 'Évaluation rejetée.');
    }

}

