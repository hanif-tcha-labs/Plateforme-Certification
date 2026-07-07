<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $table = 'quiz';

    protected $fillable = [
        'formation_id',
        'titre',
        'note_minimum',
        'nombre_questions',
        'note_totale',
        'duree',
    ];

    protected $casts = [
        'note_minimum' => 'float',
        'note_totale' => 'float',
        'nombre_questions' => 'integer',
    ];

    public function formation() {
        return $this->belongsTo(Formation::class);
    }

    public function questions() {
        return $this->hasMany(Question::class);
    }

    public function resultats() {
        return $this->hasMany(ResultatQuiz::class);
    }
}