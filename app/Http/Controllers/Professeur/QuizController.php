<?php
namespace App\Http\Controllers\Professeur;
use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\Formation;
use App\Models\Question;
use App\Models\ResultatQuiz;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\QuestionsImport;

class QuizController extends Controller
{
    public function index($formation_id)
    {
        $formation = Formation::where('id', $formation_id)
                              ->where('professeur_id', auth()->id())
                              ->firstOrFail();
        $quizzes = Quiz::where('formation_id', $formation_id)->get();
    
        return view('professeur.quiz.index', compact('formation', 'quizzes', 'formation_id'));
    }

    public function create($formation_id)
    {
        $formation = Formation::where('id', $formation_id)
                              ->where('professeur_id', auth()->id())
                              ->firstOrFail();
        
        return view('professeur.quiz.create', compact('formation', 'formation_id'));
    }

    public function store(Request $request, $formation_id)
    {
        $request->validate([
            'titre' => 'required|string|max:200',
            'nombre_questions' => 'required|integer|min:1',
            'note_totale' => 'required|numeric|min:0',
            'note_minimum' => 'required|numeric|min:0',
            'duree' => 'required|integer|min:1',
        ]);

        $quiz = Quiz::create([
            'formation_id' => $formation_id,
            'titre' => $request->titre,
            'nombre_questions' => $request->nombre_questions,
            'note_totale' => $request->note_totale,
            'note_minimum' => $request->note_minimum,
            'duree' => $request->duree,
        ]);

        return redirect()->route('professeur.quiz.index', $formation_id)
                        ->with('success', 'Quiz créé avec succès ! Vous pouvez maintenant ajouter des questions.');
    }

    public function edit($formation_id, $id)
    {
        $formation = Formation::where('id', $formation_id)
                              ->where('professeur_id', auth()->id())
                              ->firstOrFail();
        $quiz = Quiz::where('id', $id)
                    ->where('formation_id', $formation_id)
                    ->firstOrFail();
        return view('professeur.quiz.edit', compact('formation', 'quiz', 'formation_id'));
    }

    public function update(Request $request, $formation_id, $id)
    {
        $request->validate([
            'titre' => 'required|string|max:200',
            'nombre_questions' => 'required|integer|min:1',
            'note_totale' => 'required|numeric|min:0',
            'note_minimum' => 'required|numeric|min:0',
            'duree' => 'required|integer|min:1',
        ]);

        $quiz = Quiz::where('id', $id)
                    ->where('formation_id', $formation_id)
                    ->firstOrFail();

        $quiz->update([
            'titre' => $request->titre,
            'nombre_questions' => $request->nombre_questions,
            'note_totale' => $request->note_totale,
            'note_minimum' => $request->note_minimum,
            'duree' => $request->duree,
        ]);

        return redirect()->route('professeur.quiz.index', $formation_id)
                        ->with('success', 'Quiz modifié avec succès !');
    }

    public function destroy($formation_id, $id)
{
    $quiz = Quiz::where('id', $id)
                ->where('formation_id', $formation_id)
                ->firstOrFail();

    // Desactiver les cles etrangeres temporairement
    \DB::statement('SET FOREIGN_KEY_CHECKS=0');

    \DB::table('reponses_etudiants')
        ->whereIn('tentative_id', 
            \DB::table('tentatives_quiz')->where('quiz_id', $id)->pluck('id')
        )->delete();
    \DB::table('tentatives_quiz')->where('quiz_id', $id)->delete();
    \DB::table('resultats_quiz')->where('quiz_id', $id)->delete();
    \DB::table('questions')->where('quiz_id', $id)->delete();

    // Reactiver les cles etrangeres
    \DB::statement('SET FOREIGN_KEY_CHECKS=1');

    $quiz->delete();

    return redirect()->route('professeur.quiz.index', $formation_id)
                    ->with('success', 'Quiz supprime !');
}

    public function importForm($formation_id, $quiz_id)
    {
        $formation = Formation::where('id', $formation_id)
                              ->where('professeur_id', auth()->id())
                              ->firstOrFail();
        $quiz = Quiz::where('id', $quiz_id)
                    ->where('formation_id', $formation_id)
                    ->firstOrFail();
        return view('professeur.quiz.import', compact('formation', 'quiz'));
    }

    

    public function importExcel(Request $request, $formation_id, $quiz_id)
    {
        $request->validate([
            'fichier' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(
                new QuestionsImport($formation_id, $quiz_id),
                $request->file('fichier')
            );

            return redirect()->route('professeur.questions.index', [$formation_id, $quiz_id])
                            ->with('success', 'Questions importees avec succes !');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
        }
    }
}