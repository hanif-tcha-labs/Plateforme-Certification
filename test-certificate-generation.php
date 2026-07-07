#!/usr/bin/env php
<?php

/**
 * Script de test pour la génération de certificat avec FPDI
 * Usage: php test-certificate-generation.php
 */

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use App\Http\Controllers\CertificationController as MainCertificationController;
use App\Models\Certification;
use App\Models\ResultatQuiz;

// Charger l'application Laravel
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle(
    $request = \Illuminate\Http\Request::capture()
);

// Vérifier qu'au moins une certification existe pour tester
$certification = Certification::with(['etudiant', 'formation'])
    ->first();

if (!$certification) {
    echo "❌ Aucune certification trouvée. Veuillez d'abord créer une certification.\n";
    exit(1);
}

$evaluation = ResultatQuiz::with(['quiz'])
    ->where('etudiant_id', $certification->etudiant_id)
    ->where('quiz_id', $certification->quiz_id)
    ->first();

if (!$evaluation) {
    echo "❌ Aucune évaluation trouvée pour cette certification.\n";
    exit(1);
}

echo "🧪 Test de génération de certificat\n";
echo str_repeat("=", 60) . "\n\n";

echo "📋 Données de test:\n";
echo "  - Étudiant: " . $certification->etudiant->nom . " " . $certification->etudiant->prenom . "\n";
echo "  - Formation: " . $certification->formation->titre . "\n";
echo "  - Certification ID: " . $certification->id . "\n\n";

try {
        $fileName = app(MainCertificationController::class)->createPdfFile($certification);
        $filePath = storage_path('app/public/certifications/' . $fileName);
    if (file_exists($filePath)) {
        $fileSize = filesize($filePath);
        echo "✅ Certificat généré avec succès!\n";
        echo "  - Fichier: " . $fileName . "\n";
        echo "  - Taille: " . round($fileSize / 1024, 2) . " KB\n";
        echo "  - Chemin: " . $filePath . "\n";
    } else {
        echo "❌ Le fichier généré n'existe pas.\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "❌ Erreur lors de la génération: " . $e->getMessage() . "\n";
    echo "   " . $e->getFile() . ":" . $e->getLine() . "\n";
    exit(1);
}

echo "\n✨ Test terminé avec succès!\n";
