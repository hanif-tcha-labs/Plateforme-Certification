<?php
namespace App\Imports;
use App\Models\Question;
use App\Models\Reponse;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    protected $formation_id;
    protected $quiz_id;

    public function __construct($formation_id, $quiz_id)
    {
        $this->formation_id = $formation_id;
        $this->quiz_id = $quiz_id;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Recuperer les choix dynamiquement
            $choix = [];
            $lettres = ['a', 'b', 'c', 'd', 'e', 'f', 'g', 'h'];

            foreach ($lettres as $lettre) {
                if (!empty($row[$lettre])) {
                    $choix[$lettre] = $row[$lettre];
                }
            }

            if (empty($choix)) continue;

            // Determiner les bonnes reponses
            $bonnesReponses = [];
            foreach ($lettres as $lettre) {
                $correct = strtolower(trim($row['correct_' . $lettre] ?? ''));
                if (in_array($correct, ['oui', 'yes', '1', 'true', 'vrai'])) {
                    $bonnesReponses[] = $lettre;
                }
            }

            // Creer la question
            $question = Question::create([
                'formation_id'  => $this->formation_id,
                'quiz_id'       => $this->quiz_id,
                'question'      => $row['question'],
                'choix'         => json_encode($choix),
                'bonne_reponse' => json_encode($bonnesReponses),
                'note'          => $row['note'] ?? 1,
            ]);

            // Creer les reponses
            foreach ($choix as $lettre => $texte) {
                $isCorrect = in_array($lettre, $bonnesReponses);
                $noteAccordee = $isCorrect ? (float) ($row['note_accordee_' . $lettre] ?? 0) : 0;
                $noteRetranchee = !$isCorrect ? (float) ($row['note_retranchee_' . $lettre] ?? 0) : 0;
                $noteQuestion = (float) ($row['note'] ?? 1);

                Reponse::create([
                    'question_id'       => $question->id,
                    'texte'             => $texte,
                    'note_accordee'     => $noteAccordee,
                    'note_retranchee'   => $noteRetranchee,
                    'pourcentage'       => $noteQuestion > 0
                        ? (($noteAccordee - $noteRetranchee) / $noteQuestion) * 100
                        : 0,
                    'est_correcte'      => $isCorrect,
                    'points'            => (int) round($noteAccordee - $noteRetranchee),
                ]);
            }
        }
    }
}