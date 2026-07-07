<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Inscription;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\ResultatQuiz;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    public function index($formation_id)
    {
        $this->ensureInscrit($formation_id);

        $quiz = Quiz::where('formation_id', $formation_id)
            ->first();

        if (! $quiz) {
            return redirect()->route('etudiant.formations.index')
                ->with('error', 'Aucun quiz disponible pour cette formation.');
        }

        $tentative = ResultatQuiz::where('etudiant_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->first();

        $questions = $tentative && $tentative->statut === 'en_cours'
            ? $this->questionsForTentative($tentative)
            : collect();

        return view('etudiant.quiz.index', compact('quiz', 'formation_id', 'tentative', 'questions'));
    }

    public function commencer($formation_id, $quiz_id)
    {
        $this->ensureInscrit($formation_id);

        $quiz = Quiz::where('id', $quiz_id)
            ->where('formation_id', $formation_id)
            ->firstOrFail();

        $quiz->setRelation(
            'questions',
            Question::where('formation_id', $formation_id)->with('reponses')->get()
        );

        $tentativeExistante = ResultatQuiz::where('etudiant_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->latest()
            ->first();

        if ($tentativeExistante) {
            return redirect()->route('etudiant.quiz.index', $formation_id);
        }

        $questions = $this->selectQuestions($quiz);

        if ($questions->count() < $quiz->nombre_questions) {
            return redirect()->route('etudiant.quiz.index', $formation_id)
                ->with('error', 'Le professeur doit ajouter plus de questions avec des reponses pour lancer ce quiz.');
        }

        $ordreReponses = [];
        foreach ($questions as $question) {
            $ordreReponses[$question->id] = $question->reponses->shuffle()->pluck('id')->values()->all();
        }

        ResultatQuiz::create([
            'etudiant_id' => auth()->id(),
            'quiz_id' => $quiz->id,
            'questions_selectionnees' => $questions->pluck('id')->values()->all(),
            'ordre_reponses' => $ordreReponses,
            'score_obtenu' => 0,
            'score_total' => $questions->sum('note'),
            'note_finale' => 0,
            'statut' => 'en_cours',
        ]);

        return redirect()->route('etudiant.quiz.index', $formation_id);
    }

    public function soumettre($formation_id, $quiz_id)
    {
        $this->ensureInscrit($formation_id);

        $quiz = Quiz::where('id', $quiz_id)
            ->where('formation_id', $formation_id)
            ->firstOrFail();

        $tentative = ResultatQuiz::where('etudiant_id', auth()->id())
            ->where('quiz_id', $quiz->id)
            ->where('statut', 'en_cours')
            ->latest()
            ->firstOrFail();

        $questions = $this->questionsForTentative($tentative);
        $scoreObtenu = 0;

        DB::table('reponses_etudiants')->where('tentative_id', $tentative->id)->delete();

        foreach ($questions as $question) {
            $reponsesCochees = collect(request()->input("reponses.{$question->id}", []))
                ->map(fn ($id) => (int) $id)
                ->values();

            $pointsQuestion = $question->reponses
                ->whereIn('id', $reponsesCochees)
                ->sum(fn ($reponse) => (float) $reponse->note_accordee - (float) $reponse->note_retranchee);

            $pointsQuestion = max(0, $pointsQuestion);
            $scoreObtenu += $pointsQuestion;

            foreach ($question->reponses->whereIn('id', $reponsesCochees) as $reponse) {
                DB::table('reponses_etudiants')->insert([
                    'tentative_id' => $tentative->id,
                    'question_id' => $question->id,
                    'reponse_id' => $reponse->id,
                    'points_obtenus' => (int) round((float) $reponse->note_accordee - (float) $reponse->note_retranchee),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $scoreTotal = max(1, (float) $tentative->score_total);
        $noteTotale = (float) ($quiz->note_totale ?? 20);
        $noteFinale = round(($scoreObtenu / $scoreTotal) * $noteTotale, 2);

        $tentative->update([
            'score_obtenu' => round($scoreObtenu, 2),
            'note_finale' => $noteFinale,
            'statut' => 'termine',
            'date_passage' => now(),
        ]);

        if ($noteFinale >= (float) $quiz->note_minimum) {
            Certification::updateOrCreate(
                [
                    'etudiant_id' => auth()->id(),
                    'formation_id' => $formation_id,
                    'quiz_id' => $quiz->id,
                ],
                [
                    'statut' => 'validee_prof',
                    'note_finale' => $noteFinale,
                    'date_obtention' => now(),
                ]
            );
        }

        return redirect()->route('etudiant.quiz.index', $formation_id)
            ->with('success', "Quiz termine ! Votre note : {$noteFinale} / {$noteTotale}");
    }

    private function ensureInscrit($formation_id): void
    {
        $inscrit = Inscription::where('etudiant_id', auth()->id())
            ->where('formation_id', $formation_id)
            ->exists();

        abort_unless($inscrit, 403, 'Vous devez etre inscrit pour passer le quiz.');
    }

    private function selectQuestions(Quiz $quiz): Collection
    {
        $questions = $quiz->questions
            ->filter(fn ($question) => $question->reponses->isNotEmpty())
            ->values();

        $target = min((int) $quiz->nombre_questions, $questions->count());

        if ($target === 0) {
            return collect();
        }

        $groups = $questions->groupBy('note');
        $quotas = [];

        foreach ($groups as $note => $group) {
            $quotas[$note] = max(1, (int) round(($group->count() / $questions->count()) * $target));
        }

        while (array_sum($quotas) > $target) {
            arsort($quotas);
            foreach ($quotas as $note => $quota) {
                if ($quota > 1) {
                    $quotas[$note]--;
                    break;
                }
            }
        }

        while (array_sum($quotas) < $target) {
            foreach ($groups as $note => $group) {
                if (($quotas[$note] ?? 0) < $group->count()) {
                    $quotas[$note]++;
                    break;
                }
            }
        }

        $selected = collect();
        foreach ($groups as $note => $group) {
            $selected = $selected->merge($group->shuffle()->take($quotas[$note] ?? 0));
        }

        if ($selected->count() < $target) {
            $selectedIds = $selected->pluck('id')->all();
            $selected = $selected->merge(
                $questions->whereNotIn('id', $selectedIds)->shuffle()->take($target - $selected->count())
            );
        }

        return $selected->shuffle()->take($target)->values();
    }

    private function questionsForTentative(ResultatQuiz $tentative): Collection
    {
        $questionIds = $tentative->questions_selectionnees ?? [];
        $ordreReponses = $tentative->ordre_reponses ?? [];

        $questions = Question::whereIn('id', $questionIds)
            ->with('reponses')
            ->get()
            ->keyBy('id');

        return collect($questionIds)
            ->map(function ($questionId) use ($questions, $ordreReponses) {
                $question = $questions->get($questionId);

                if (! $question) {
                    return null;
                }

                $orderedIds = $ordreReponses[$question->id] ?? $question->reponses->pluck('id')->all();
                $orderedReponses = collect($orderedIds)
                    ->map(fn ($reponseId) => $question->reponses->firstWhere('id', $reponseId))
                    ->filter()
                    ->values();

                $question->setRelation('reponses', $orderedReponses);

                return $question;
            })
            ->filter()
            ->values();
    }
}
