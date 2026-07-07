<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Quiz;

class Certification extends Model
{
    protected $table = 'certifications';

    public $timestamps = false;

    protected $fillable = [

        'etudiant_id',
        'formation_id',
        'quiz_id',
        'statut',
        'note_finale',
        'date_obtention',
        'numero_certificat',
        'fichier_pdf',
        'pdf_path'

    ];

    public function etudiant()
    {
        return $this->belongsTo(
            User::class,
            'etudiant_id'
        );
    }

    public function formation()
    {
        return $this->belongsTo(
            Formation::class
        );
    }

    public function quiz()
    {
        return $this->belongsTo(
            Quiz::class
        );
    }
}