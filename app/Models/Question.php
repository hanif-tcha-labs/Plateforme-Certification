<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'questions';
    
    protected $fillable = [
        'formation_id',
        'quiz_id',
        'question',
        'choix',
        'bonne_reponse',
        'note'
    ];

    protected $casts = [
        'note' => 'float',
    ];

    public function getChoixAttribute($value): array
    {
        return $this->decodeJsonArray($value);
    }

    public function setChoixAttribute($value): void
    {
        $this->attributes['choix'] = json_encode($this->decodeJsonArray($value));
    }

    public function getBonneReponseAttribute($value): array
    {
        return $this->decodeJsonArray($value);
    }

    public function setBonneReponseAttribute($value): void
    {
        $this->attributes['bonne_reponse'] = json_encode($this->decodeJsonArray($value));
    }

    private function decodeJsonArray($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        for ($i = 0; $i < 2 && is_string($value); $i++) {
            $decoded = json_decode($value, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                break;
            }

            $value = $decoded;
        }

        return is_array($value) ? $value : [];
    }

    public function quiz() {
        return $this->belongsTo(Quiz::class);
    }

    public function formation() {
        return $this->belongsTo(Formation::class);
    }

    public function reponses() {
        return $this->hasMany(Reponse::class);
    }
}