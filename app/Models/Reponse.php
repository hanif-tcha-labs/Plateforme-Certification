<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reponse extends Model
{
    protected $table = 'reponses';

    protected $fillable = [
        'question_id',
        'texte',
        'pourcentage',
        'est_correcte',
        'points',
        'note_accordee',
        'note_retranchee',
    ];

    protected $casts = [
        'pourcentage' => 'float',
        'points' => 'float',
        'note_accordee' => 'float',
        'note_retranchee' => 'float',
        'est_correcte' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
