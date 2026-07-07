<?php

namespace App\Http\Controllers\Professeur;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\Question;
use App\Models\Reponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function index($formation_id)
    {
        $formation = $this->formationForCurrentProf($formation_id);
        $questions = Question::where('formation_id', $formation_id)
            ->with('reponses')
            ->get();

        return view('professeur.questions.index', compact('formation', 'questions', 'formation_id'));
    }

    public function create($formation_id)
    {
        $formation = $this->formationForCurrentProf($formation_id);

        return view('professeur.questions.create', compact('formation', 'formation_id'));
    }

    public function store(Request $request, $formation_id)
    {
        $this->formationForCurrentProf($formation_id);
        $validated = $this->validateQuestionPayload($request);

        $question = Question::create([
            'formation_id' => $formation_id,
            'quiz_id' => null,
            'question' => $validated['question'],
            'choix' => $validated['choix'],
            'bonne_reponse' => $this->correctResponseKeys($request),
            'note' => $validated['note'],
        ]);

        $this->syncReponses($question, $validated['choix'], $request);

        return redirect()->route('professeur.questions.index', $formation_id)
            ->with('success', 'Question ajoutee avec succes !');
    }

    public function edit($formation_id, $id)
    {
        $formation = $this->formationForCurrentProf($formation_id);
        $question = Question::where('id', $id)
            ->where('formation_id', $formation_id)
            ->with('reponses')
            ->firstOrFail();

        return view('professeur.questions.edit', compact('formation', 'question', 'formation_id'));
    }

    public function update(Request $request, $formation_id, $id)
    {
        $this->formationForCurrentProf($formation_id);
        $validated = $this->validateQuestionPayload($request);

        $question = Question::where('id', $id)
            ->where('formation_id', $formation_id)
            ->firstOrFail();

        $question->update([
            'question' => $validated['question'],
            'choix' => $validated['choix'],
            'bonne_reponse' => $this->correctResponseKeys($request),
            'note' => $validated['note'],
        ]);

        $this->syncReponses($question, $validated['choix'], $request);

        return redirect()->route('professeur.questions.index', $formation_id)
            ->with('success', 'Question modifiee avec succes !');
    }

    public function destroy($formation_id, $id)
    {
        $this->formationForCurrentProf($formation_id);

        $question = Question::where('id', $id)
            ->where('formation_id', $formation_id)
            ->firstOrFail();

        $question->delete();

        return redirect()->route('professeur.questions.index', $formation_id)
            ->with('success', 'Question supprimee !');
    }

    private function formationForCurrentProf($formation_id): Formation
    {
        return Formation::where('id', $formation_id)
            ->where('professeur_id', auth()->id())
            ->firstOrFail();
    }

    private function validateQuestionPayload(Request $request): array
    {
        $validated = $request->validate([
            'question' => 'required|string',
            'choix' => 'required|array|min:2',
            'choix.*' => 'required|string',
            'reponses_correctes' => 'required|array|min:1',
            'reponses_correctes.*' => 'required|string',
            'notes_accordees' => 'nullable|array',
            'notes_accordees.*' => 'nullable|numeric|min:0',
            'notes_retranchees' => 'nullable|array',
            'notes_retranchees.*' => 'nullable|numeric|min:0',
            'note' => 'required|numeric|min:0.01',
        ]);

        $correctKeys = $this->correctResponseKeys($request);
        $sumNotesAccordees = collect($correctKeys)
            ->sum(fn ($key) => (float) $request->input("notes_accordees.$key", 0));

        if (abs($sumNotesAccordees - (float) $validated['note']) > 0.01) {
            throw ValidationException::withMessages([
                'notes_accordees' => 'La somme des notes accordees aux bonnes reponses doit etre egale a la note de la question.',
            ]);
        }

        return $validated;
    }

    private function correctResponseKeys(Request $request): array
    {
        return collect($request->input('reponses_correctes', []))
            ->map(fn ($key) => strtolower(trim($key)))
            ->filter()
            ->values()
            ->all();
    }

    private function syncReponses(Question $question, array $choix, Request $request): void
    {
        $question->reponses()->delete();
        $correctKeys = $this->correctResponseKeys($request);

        foreach ($choix as $lettre => $texte) {
            $isCorrect = in_array($lettre, $correctKeys, true);
            $noteAccordee = $isCorrect ? (float) $request->input("notes_accordees.$lettre", 0) : 0;
            $noteRetranchee = $isCorrect ? 0 : (float) $request->input("notes_retranchees.$lettre", 0);

            Reponse::create([
                'question_id' => $question->id,
                'texte' => $texte,
                'note_accordee' => $noteAccordee,
                'note_retranchee' => $noteRetranchee,
                'pourcentage' => $question->note > 0
                    ? (($noteAccordee - $noteRetranchee) / $question->note) * 100
                    : 0,
                'est_correcte' => $isCorrect,
                'points' => (int) round($noteAccordee - $noteRetranchee),
            ]);
        }
    }
}
