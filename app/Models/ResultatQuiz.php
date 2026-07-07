<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ResultatQuiz extends Model
{
    // La table réelle s'appelle `tentatives_quiz` dans les migrations
    protected $table = 'tentatives_quiz';

    protected $fillable = [
        'etudiant_id',
        'quiz_id',
        'questions_selectionnees',
        'ordre_reponses',
        'score_obtenu',
        'score_total',
        'note',
        'note_finale',
        'statut',
        'date_passage',
    ];

    protected $casts = [
        'questions_selectionnees' => 'array',
        'ordre_reponses' => 'array',
        'date_passage' => 'datetime',
        'score_obtenu' => 'float',
        'score_total' => 'float',
        'note' => 'float',
        'note_finale' => 'float',
    ];

    public function etudiant() {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function quiz() {
        return $this->belongsTo(Quiz::class);
    }
}