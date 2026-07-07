<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    
    protected $table = 'users';
    public $timestamps = true;
    
    protected $fillable = [
        'nom',
        'prenom', 
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getAuthPassword()
    {
        return $this->password;
    }

    public function isAdmin() { return $this->role === 'admin'; }
    public function isProfesseur() { return $this->role === 'professeur'; }
    public function isEtudiant() { return $this->role === 'etudiant'; }

    public function formations() {
        return $this->hasMany(Formation::class, 'professeur_id');
    }
    public function inscriptions() {
        return $this->hasMany(Inscription::class, 'etudiant_id');
    }
    public function certifications() {
        return $this->hasMany(Certification::class, 'etudiant_id');
    }


        // Tentatives de quiz
    public function tentativesQuiz()
    {
        return $this->hasMany(TentativeQuiz::class, 'etudiant_id');
    }

    // Notifications
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }


    // AdminLTE

    public function adminlte_desc()
{
    return $this->role;
}

public function adminlte_image()
{
    return null;
}

public function adminlte_profile_url()
{
    return null;
}
}

