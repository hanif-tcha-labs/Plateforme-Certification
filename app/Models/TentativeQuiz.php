<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentativeQuiz extends Model
{
    protected $table = 'tentatives_quiz';

    protected $fillable = [
        'etudiant_id',
        'quiz_id',
        'score_obtenu',
        'score_total',
        'note',
        'note_finale',
        'statut',
        'date_passage',
        'questions_selectionnees',
        'ordre_reponses',
    ];

    protected $casts = [
        'questions_selectionnees' => 'array',
        'ordre_reponses' => 'array',
        'date_passage' => 'datetime',
    ];

    public function etudiant()
    {
        return $this->belongsTo(User::class, 'etudiant_id');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
