<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    protected $table = 'formations';
    
    
    protected $fillable = ['titre', 'description', 'professeur_id', 'statut'];

    public function professeur() {
        return $this->belongsTo(User::class, 'professeur_id');
    }
    public function quiz() {
        return $this->hasMany(Quiz::class);
    }
    public function inscriptions() {
        return $this->hasMany(Inscription::class);
    }
    public function certifications() {
        return $this->hasMany(Certification::class);
    }
    
}