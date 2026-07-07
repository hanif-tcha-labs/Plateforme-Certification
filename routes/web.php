<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\FormationController as AdminFormation;
use App\Http\Controllers\Admin\EvaluationController as AdminEvaluation;
use App\Http\Controllers\Admin\UserManagementController as AdminUserManagement;
use App\Http\Controllers\Professeur\DashboardController as ProfDashboard;
use App\Http\Controllers\Professeur\EvaluationController as ProfEvaluation;
use App\Http\Controllers\Professeur\FormationController as ProfFormation;
use App\Http\Controllers\Professeur\QuizController as ProfQuiz;
use App\Http\Controllers\Professeur\QuestionController as ProfQuestion;
use App\Http\Controllers\Etudiant\DashboardController as EtudiantDashboard;
use App\Http\Controllers\Etudiant\FormationController as EtudiantFormation;
use App\Http\Controllers\Etudiant\QuizController as EtudiantQuiz;
use App\Http\Controllers\Etudiant\CertificationController as EtudiantCertification;
use App\Http\Controllers\CertificationController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// Redirection selon le rôle
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif (auth()->user()->isProfesseur()) {
        return redirect()->route('professeur.dashboard');
    } elseif (auth()->user()->isEtudiant()) {
        return redirect()->route('etudiant.dashboard');
    } else {
        return redirect('/');
    }
})->middleware('auth')->name('dashboard');

Route::get('/home', function () {
    return redirect()->route('dashboard');
})->middleware('auth');

// Routes Auth
require __DIR__.'/auth.php';

// =====================
// Routes Admin (1 seul groupe !)
// =====================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    Route::get('/formations', [AdminFormation::class, 'index'])->name('admin.formations.index');
    Route::post('/formations/{id}/valider', [AdminFormation::class, 'valider'])->name('admin.formations.valider');
    Route::post('/formations/{id}/rejeter', [AdminFormation::class, 'rejeter'])->name('admin.formations.rejeter');
    Route::get('/evaluations', [AdminEvaluation::class, 'index'])->name('admin.evaluations.index');
    Route::post('/evaluations/{id}/valider', [AdminEvaluation::class, 'valider'])->name('admin.evaluations.valider');
    Route::post('/evaluations/{id}/rejeter', [AdminEvaluation::class, 'rejeter'])->name('admin.evaluations.rejeter');

    // Gestion des professeurs
    Route::get('/professeurs', [AdminUserManagement::class, 'indexProfesseurs'])->name('admin.professeurs.index');
    Route::get('/professeurs/create', [AdminUserManagement::class, 'createProfesseur'])->name('admin.professeurs.create');
    Route::post('/professeurs', [AdminUserManagement::class, 'storeProfesseur'])->name('admin.professeurs.store');
    Route::get('/professeurs/{id}/edit', [AdminUserManagement::class, 'editProfesseur'])->name('admin.professeurs.edit');
    Route::get('/professeurs/{id}/password', [AdminUserManagement::class, 'editPasswordProfesseur'])->name('admin.professeurs.password.edit');
    Route::post('/professeurs/{id}/password', [AdminUserManagement::class, 'updatePasswordProfesseur'])->name('admin.professeurs.password.update');
    Route::put('/professeurs/{id}', [AdminUserManagement::class, 'updateProfesseur'])->name('admin.professeurs.update');
    Route::delete('/professeurs/{id}', [AdminUserManagement::class, 'destroyProfesseur'])->name('admin.professeurs.destroy');

    // Gestion des étudiants
    Route::get('/etudiants', [AdminUserManagement::class, 'indexEtudiants'])->name('admin.etudiants.index');
    Route::get('/etudiants/create', [AdminUserManagement::class, 'createEtudiant'])->name('admin.etudiants.create');
    Route::post('/etudiants', [AdminUserManagement::class, 'storeEtudiant'])->name('admin.etudiants.store');
    Route::get('/etudiants/{id}/edit', [AdminUserManagement::class, 'editEtudiant'])->name('admin.etudiants.edit');
    Route::get('/etudiants/{id}/password', [AdminUserManagement::class, 'editPasswordEtudiant'])->name('admin.etudiants.password.edit');
    Route::post('/etudiants/{id}/password', [AdminUserManagement::class, 'updatePasswordEtudiant'])->name('admin.etudiants.password.update');
    Route::put('/etudiants/{id}', [AdminUserManagement::class, 'updateEtudiant'])->name('admin.etudiants.update');
    Route::delete('/etudiants/{id}', [AdminUserManagement::class, 'destroyEtudiant'])->name('admin.etudiants.destroy');
    Route::get('/etudiants/import', [AdminUserManagement::class, 'importEtudiantsForm'])->name('admin.etudiants.import.form');
    Route::post('/etudiants/import', [AdminUserManagement::class, 'importEtudiants'])->name('admin.etudiants.import');
    Route::get('/etudiants/exporter', [AdminUserManagement::class, 'exporterEtudiants'])->name('admin.etudiants.exporter');

    // Changer mot de passe (admin)
    Route::get('/change-password', [\App\Http\Controllers\ChangePasswordController::class, 'show'])->name('admin.change_password');
    Route::post('/change-password', [\App\Http\Controllers\ChangePasswordController::class, 'update'])->name('admin.change_password.update');
});

// =====================
// Routes Professeur
// =====================
Route::middleware(['auth', 'professeur'])->prefix('professeur')->group(function () {
    Route::get('/dashboard', [ProfDashboard::class, 'index'])->name('professeur.dashboard');

    // Formations
    Route::get('/formations', [ProfFormation::class, 'index'])->name('professeur.formations.index');
    Route::get('/formations/create', [ProfFormation::class, 'create'])->name('professeur.formations.create');
    Route::post('/formations', [ProfFormation::class, 'store'])->name('professeur.formations.store');
    Route::get('/formations/{id}/edit', [ProfFormation::class, 'edit'])->name('professeur.formations.edit');
    Route::put('/formations/{id}', [ProfFormation::class, 'update'])->name('professeur.formations.update');
    Route::delete('/formations/{id}', [ProfFormation::class, 'destroy'])->name('professeur.formations.destroy');

    // Banque de questions au niveau formation
    Route::get('/formations/{formation_id}/questions', [ProfQuestion::class, 'index'])->name('professeur.questions.index');
    Route::get('/formations/{formation_id}/questions/create', [ProfQuestion::class, 'create'])->name('professeur.questions.create');
    Route::post('/formations/{formation_id}/questions', [ProfQuestion::class, 'store'])->name('professeur.questions.store');
    Route::get('/formations/{formation_id}/questions/{id}/edit', [ProfQuestion::class, 'edit'])->name('professeur.questions.edit');
    Route::put('/formations/{formation_id}/questions/{id}', [ProfQuestion::class, 'update'])->name('professeur.questions.update');
    Route::delete('/formations/{formation_id}/questions/{id}', [ProfQuestion::class, 'destroy'])->name('professeur.questions.destroy');

    // Quiz
    Route::get('/formations/{formation_id}/quiz', [ProfQuiz::class, 'index'])->name('professeur.quiz.index');
    Route::get('/formations/{formation_id}/quiz/create', [ProfQuiz::class, 'create'])->name('professeur.quiz.create');
    Route::post('/formations/{formation_id}/quiz', [ProfQuiz::class, 'store'])->name('professeur.quiz.store');
    Route::get('/formations/{formation_id}/quiz/{id}/edit', [ProfQuiz::class, 'edit'])->name('professeur.quiz.edit');
    Route::put('/formations/{formation_id}/quiz/{id}', [ProfQuiz::class, 'update'])->name('professeur.quiz.update');
    Route::delete('/formations/{formation_id}/quiz/{id}', [ProfQuiz::class, 'destroy'])->name('professeur.quiz.destroy');
    
    // Import Questions depuis Excel
    Route::get('/formations/{formation_id}/quiz/{quiz_id}/import', [ProfQuiz::class, 'importForm'])->name('professeur.quiz.import.form');
    Route::post('/formations/{formation_id}/quiz/{quiz_id}/import', [ProfQuiz::class, 'importExcel'])->name('professeur.quiz.import');
    Route::get('/evaluations', [ProfEvaluation::class, 'index'])->name('professeur.evaluations.index');
    // Changer mot de passe (professeur)
    Route::get('/change-password', [\App\Http\Controllers\ChangePasswordController::class, 'show'])->name('professeur.change_password');
    Route::post('/change-password', [\App\Http\Controllers\ChangePasswordController::class, 'update'])->name('professeur.change_password.update');
    });

// =====================
// Routes Etudiant
// =====================
Route::middleware(['auth', 'etudiant'])->prefix('etudiant')->group(function () {
    Route::get('/dashboard', [EtudiantDashboard::class, 'index'])->name('etudiant.dashboard');

    // Formations disponibles + inscription
    Route::get('/formations', [EtudiantFormation::class, 'index'])->name('etudiant.formations.index');
    Route::post('/formations/{id}/inscrire', [EtudiantFormation::class, 'inscrire'])->name('etudiant.formations.inscrire');
    Route::get('/formations/{formation_id}/contenu', [EtudiantFormation::class, 'contenu'])->name('etudiant.formations.contenu');

    // Quiz
    Route::get('/formations/{formation_id}/quiz', [EtudiantQuiz::class, 'index'])->name('etudiant.quiz.index');
    Route::post('/formations/{formation_id}/quiz/{quiz_id}/commencer', [EtudiantQuiz::class, 'commencer'])->name('etudiant.quiz.commencer');
    Route::post('/formations/{formation_id}/quiz/{quiz_id}/soumettre', [EtudiantQuiz::class, 'soumettre'])->name('etudiant.quiz.soumettre');
    Route::get('/certifications', [EtudiantCertification::class, 'index'])->name('etudiant.certifications.index');
    // Changer mot de passe (etudiant)
    Route::get('/change-password', [\App\Http\Controllers\ChangePasswordController::class, 'show'])->name('etudiant.change_password');
    Route::post('/change-password', [\App\Http\Controllers\ChangePasswordController::class, 'update'])->name('etudiant.change_password.update');

    });

    // Routes pour afficher ou télécharger le certificat PDF
Route::middleware(['auth'])->get(
    '/certifications/{id}/voir',
    [CertificationController::class, 'voir']
)->name('certifications.voir');

Route::middleware(['auth'])->get(
    '/certifications/{id}/telecharger',
    [CertificationController::class, 'telecharger']
)->name('certifications.telecharger');

Route::middleware(['auth'])->get(
    '/certifications/{id}/generer',
    [CertificationController::class, 'generer']
)->name('certifications.generer');

Route::get(
    '/certifications/{id}/verifier',
    [CertificationController::class, 'verifier']
)->name('certifications.verifier');