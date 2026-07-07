<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Formation;
use App\Models\ResultatQuiz;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingFormations = Formation::where('statut', 'en_attente')->count();
        $evaluationsCount = ResultatQuiz::count();
        $certificationsCount = Certification::where('statut', 'validee_admin')->count();

        return view('admin.dashboard', compact('pendingFormations', 'evaluationsCount', 'certificationsCount'));
    }
    
}