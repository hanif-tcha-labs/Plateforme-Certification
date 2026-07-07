#!/usr/bin/env php
<?php

/**
 * Script d'analyse du PDF d'exemple pour déterminer les positions exactes
 * Usage: php analyze-pdf.php
 */

require __DIR__ . '/vendor/autoload.php';

use setasign\Fpdi\Fpdi;

$examplePdfPath = __DIR__ . '/public/certifications/Exemple-certificat.pdf';

if (!file_exists($examplePdfPath)) {
    echo "Erreur: Fichier PDF non trouvé: {$examplePdfPath}\n";
    exit(1);
}

echo "Analyse du PDF d'exemple: {$examplePdfPath}\n";
echo str_repeat("=", 60) . "\n\n";

try {
    $pdf = new Fpdi();
    $pageCount = $pdf->setSourceFile($examplePdfPath);
    
    echo "Nombre de pages: {$pageCount}\n\n";
    
    // Ajouter une page pour voir les dimensions
    $pdf->AddPage();
    $tplId = $pdf->importPage(1);
    $size = $pdf->getTemplateSize($tplId);
    
    echo "Dimensions du template (page 1):\n";
    echo "  - Largeur: " . $size['width'] . " mm\n";
    echo "  - Hauteur: " . $size['height'] . " mm\n";
    echo "  - Orientation: " . ($size['width'] > $size['height'] ? "Paysage" : "Portrait") . "\n\n";
    
    echo "Guide de positionnement pour le remplissage:\n";
    echo str_repeat("-", 60) . "\n";
    echo "Référence pour les coordonnées (X, Y) en mm:\n";
    echo "  - X: 0 = gauche, " . $size['width'] . " = droite\n";
    echo "  - Y: 0 = haut, " . $size['height'] . " = bas\n\n";
    
    echo "Zones suggérées pour le remplissage:\n";
    $midX = $size['width'] / 2;
    $midY = $size['height'] / 2;
    
    echo "1. Numéro de certificat (haut droit):\n";
    echo "   Position: X=" . ($size['width'] - 30) . ", Y=10\n";
    echo "   Taille: 25mm x 5mm\n\n";
    
    echo "2. NOM Prénom (centre-haut, gros texte):\n";
    echo "   Position: X=15, Y=" . ($midY - 30) . "\n";
    echo "   Taille: " . ($size['width'] - 30) . "mm x 25mm\n";
    echo "   Police: Bold, 48pt\n\n";
    
    echo "3. Nom de la formation (centre):\n";
    echo "   Position: X=15, Y=" . $midY . "\n";
    echo "   Taille: " . ($size['width'] - 30) . "mm x 10mm\n";
    echo "   Police: Normal, 16pt\n\n";
    
    echo "4. Professeur (bas-gauche):\n";
    echo "   Position: X=20, Y=" . ($size['height'] - 20) . "\n";
    echo "   Taille: 90mm x 5mm\n\n";
    
    echo "5. Date de délivrance (bas-droit):\n";
    echo "   Position: X=" . ($midX + 10) . ", Y=" . ($size['height'] - 20) . "\n";
    echo "   Taille: 80mm x 5mm\n\n";
    
    echo "IMPORTANT: Testez et ajustez les positions dans le controller CertificationController.php\n";
    
} catch (Exception $e) {
    echo "Erreur lors de l'analyse: " . $e->getMessage() . "\n";
    exit(1);
}
