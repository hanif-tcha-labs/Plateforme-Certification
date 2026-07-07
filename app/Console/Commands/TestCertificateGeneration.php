<?php

namespace App\Console\Commands;

use App\Http\Controllers\CertificationController as MainCertificationController;
use App\Models\Certification;
use App\Models\ResultatQuiz;
use Illuminate\Console\Command;

class TestCertificateGeneration extends Command
{
    protected $signature = 'test:generate-certificate {--certification-id= : ID de la certification à tester}';
    protected $description = 'Test de génération de certificat avec FPDI';

    public function handle()
    {
        $this->info('🧪 Test de génération de certificat avec FPDI');
        $this->line(str_repeat('=', 60));

        // Récupérer l'ID de la certification
        $certificationId = $this->option('certification-id');
        
        if ($certificationId) {
            $certification = Certification::with(['etudiant', 'formation'])->find($certificationId);
        } else {
            $certification = Certification::with(['etudiant', 'formation'])->first();
        }

        if (!$certification) {
            $this->error('❌ Aucune certification trouvée.');
            return Command::FAILURE;
        }

        $evaluation = ResultatQuiz::with(['quiz'])
            ->where('etudiant_id', $certification->etudiant_id)
            ->where('quiz_id', $certification->quiz_id)
            ->first();

        if (!$evaluation) {
            $this->error('❌ Aucune évaluation trouvée pour cette certification.');
            return Command::FAILURE;
        }

        $this->line('');
        $this->info('📋 Données de test:');
        $this->line('  Étudiant: ' . $certification->etudiant->nom . ' ' . $certification->etudiant->prenom);
        $this->line('  Formation: ' . $certification->formation->titre);
        $this->line('  Certification ID: ' . $certification->id);
        $this->line('');

        try {
            $this->info('Génération en cours...');

            $fileName = app(MainCertificationController::class)->createPdfFile($certification);
            $filePath = storage_path('app/public/certifications/' . $fileName);
            
            if (file_exists($filePath)) {
                $fileSize = filesize($filePath);
                $this->info('✅ Certificat généré avec succès!');
                $this->line('  Fichier: ' . $fileName);
                $this->line('  Taille: ' . round($fileSize / 1024, 2) . ' KB');
                $this->line('  Chemin: ' . $filePath);
                
                return Command::SUCCESS;
            } else {
                $this->error('❌ Le fichier généré n\'existe pas.');
                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de la génération:');
            $this->line('   ' . $e->getMessage());
            $this->line('   ' . $e->getFile() . ':' . $e->getLine());
            return Command::FAILURE;
        }
    }
}
