<?php
namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;
use App\Models\Certification;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::with(['formation', 'quiz'])
            ->where('etudiant_id', auth()->id())
            ->where('statut', 'validee_admin')
            ->get();

        return view('etudiant.certifications.index', compact('certifications'));
    }
}
