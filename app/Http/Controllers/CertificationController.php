<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use setasign\Fpdi\Fpdi;

class CertificationController extends Controller
{
    public function generer($id)
    {
        return $this->telecharger($id);
    }

    public function voir($id)
    {
        $certification = Certification::with([
            'etudiant',
            'formation.professeur'
        ])->findOrFail($id);

        $fileName = $this->createPdfFile($certification);
        $chemin = storage_path('app/public/certifications/' . $fileName);

        return response()->file($chemin, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"',
        ]);
    }

    public function telecharger($id)
    {
        $certification = Certification::with([
            'etudiant',
            'formation.professeur'
        ])->findOrFail($id);

        $fileName = $this->createPdfFile($certification);
        $chemin = storage_path('app/public/certifications/' . $fileName);

        return response()->download($chemin, $fileName);
    }

    /**
     * Affiche la page de vérification via l'URL du QR code.
     */
    public function verifier($id)
    {
        $certification = Certification::with(['etudiant', 'formation'])->findOrFail($id);

        return view('certifications.verify', compact('certification'));
    }

    private function getVerificationUrl(Certification $certification): string
    {
        // Génère l'URL de la page de vérification du certificat.
        return route('certifications.verifier', ['id' => $certification->id], true);
    }

    /**
     * Génère une image QR code PNG avec l'URL de vérification.
     */
    private function buildQrCode(string $payload, int $size = 180): string
    {
        $folder = storage_path('app/public/certifications/qrcodes');
        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }

        // On utilise le hash du contenu pour générer un nom de fichier stable.
        $filePath = $folder . '/certification-qr-' . md5($payload) . '.png';

        $qrCode = new QrCode(
            $payload,
            new Encoding('UTF-8'),
            ErrorCorrectionLevel::Low,
            $size,
            0
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        file_put_contents($filePath, $result->getString());

        return $filePath;
    }

    public function createPdfFile(Certification $certification): string
    {
        if ($certification->pdf_path) {
            $existingPath = storage_path('app/public/certifications/' . $certification->pdf_path);
            if (file_exists($existingPath)) {
                return $certification->pdf_path;
            }
        }

        // Création du numéro de certificat s'il n'existe pas encore.
        if (!$certification->numero_certificat) {
            $certification->numero_certificat = 'CERT-' . date('Y') . '-' . str_pad($certification->id, 6, '0', STR_PAD_LEFT);
            $certification->save();
        }

        $certification->load(['etudiant', 'formation.professeur']);
        $etudiant = $certification->etudiant;
        $formation = $certification->formation;
        $professeur = $formation->professeur;

        $pdf = new FPDI();
        $templatePath = public_path('certifications/template-a-utiliser.pdf');
        $pdf->setSourceFile($templatePath);
        $template = $pdf->importPage(1);
        $size = $pdf->getTemplateSize($template);

        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
        $pdf->useTemplate($template);

        // Ajoute le QR code sur le certificat au-dessus de certificate ID.
        $qrPath = $this->buildQrCode($this->getVerificationUrl($certification), 130);
        if (file_exists($qrPath)) {
            $pdf->Image($qrPath, 36, 128, 25, 25, 'PNG');
        }






        $BLEU = [20, 97, 199];
        $ROUGE = [224, 29, 29];
        $NOIR = [0, 0, 0];

        $pdf->SetFont('Helvetica', 'B', 15);
        $pdf->SetTextColor($NOIR[0], $NOIR[1], $NOIR[2]);
        $pdf->SetXY(25, 160);
        $pdf->Cell(100, 10, utf8_decode($certification->numero_certificat), 0, 0, 'L');

        $nomComplet = strtoupper($etudiant->nom) . ' ' . ucfirst($etudiant->prenom);
        $tailleNom = 30;
        if (strlen($nomComplet) > 28) {
            $tailleNom = 24;
        }
        if (strlen($nomComplet) > 40) {
            $tailleNom = 20;
        }

        $pdf->SetFont('Helvetica', 'B', $tailleNom);
        $pdf->SetTextColor($BLEU[0], $BLEU[1], $BLEU[2]);
        $pdf->SetXY(42, 95);
        $pdf->Cell(255, 15, utf8_decode($nomComplet), 0, 0, 'C');

        $titreFormation = $formation->titre;
        $tailleFormation = 19;
        if (strlen($titreFormation) > 55) {
            $tailleFormation = 16;
        }
        if (strlen($titreFormation) > 80) {
            $tailleFormation = 14;
        }

        $pdf->SetFont('Helvetica', 'B', $tailleFormation);
        $pdf->SetTextColor($ROUGE[0], $ROUGE[1], $ROUGE[2]);
        $pdf->SetXY(42, 124);
        $pdf->Cell(245, 12, utf8_decode($titreFormation), 0, 0, 'C');

        /*
        |--------------------------------------------------------------------------
        | PROFESSEUR
        |--------------------------------------------------------------------------
        */

        $nomProfesseur =
            'Pr ' .
            strtoupper($professeur->nom) .
            ' ' .
            ucfirst($professeur->prenom);

        $pdf->SetFont(
            'Helvetica',
            'B',
            16
        );

        $pdf->SetTextColor(
            $NOIR[0],
            $NOIR[1],
            $NOIR[2]
        );

        /*
        |--------------------------------------------------------------------------
        | Position professeur
        |--------------------------------------------------------------------------
        */

        $pdf->SetXY(148.5, 158.5);

        $pdf->Cell(
            90,
            10,
            utf8_decode($nomProfesseur),
            0,
            0,
            'L'
        );

        /*
        |--------------------------------------------------------------------------
        | DATE DÉLIVRANCE
        |--------------------------------------------------------------------------
        */

        $dateDelivrance = date(
            'd/m/Y',
            strtotime(
                $certification->date_obtention
            )
        );

        $pdf->SetFont(
            'Helvetica',
            '',
            16
        );

        /*
        |--------------------------------------------------------------------------
        | Position date
        |--------------------------------------------------------------------------
        */

        $pdf->SetXY(71, 160);

        $pdf->Cell(
            60,
            10,
            $dateDelivrance,
            0,
            0,
            'C'
        );

        /*
        |--------------------------------------------------------------------------
        | NOM FICHIER
        |--------------------------------------------------------------------------
        */

        $nomFichier =
            'certificat-' .
            $certification->id .
            '-' .
            time() .
            '.pdf';

        /*
        |--------------------------------------------------------------------------
        | CHEMIN
        |--------------------------------------------------------------------------
        */

        $chemin = storage_path(
            'app/public/certifications/' .
            $nomFichier
        );

        if (!file_exists(dirname($chemin))) {
            mkdir(dirname($chemin), 0755, true);
        }

        /*
        |--------------------------------------------------------------------------
        | GÉNÉRATION PDF
        |--------------------------------------------------------------------------
        */

        $pdf->Output(
            $chemin,
            'F'
        );

        /*
        |--------------------------------------------------------------------------
        | Sauvegarde BDD
        |--------------------------------------------------------------------------
        */

        $certification->fichier_pdf = $nomFichier;
        $certification->pdf_path = $nomFichier;
        $certification->save();

        return $nomFichier;
    }
}




