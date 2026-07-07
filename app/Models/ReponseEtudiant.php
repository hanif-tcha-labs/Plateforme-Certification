<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReponseEtudiant extends Model
{
    protected $table = 'reponses_etudiants';

    protected $fillable = [
        'tentative_id',
        'question_id',
        'reponse_id',
        'points_obtenus',
    ];

    public function tentative()
    {
        return $this->belongsTo(ResultatQuiz::class, 'tentative_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function reponse()
    {
        return $this->belongsTo(Reponse::class);
    }
}
