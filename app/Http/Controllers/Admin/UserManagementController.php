<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Imports\EtudiantsImport;
use Maatwebsite\Excel\Facades\Excel;

class UserManagementController extends Controller
{
    public function indexProfesseurs()
    {
        $professeurs = User::where('role', 'professeur')->get();
        return view('admin.professeurs.index', compact('professeurs'));
    }

    public function createProfesseur()
    {
        return view('admin.professeurs.create');
    }

    public function storeProfesseur(Request $request)
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'professeur',
        ]);

        return redirect()->route('admin.professeurs.index')
            ->with('success', 'Compte professeur créé avec succès.');
    }

    public function editProfesseur($id)
    {
        $professeur = User::where('role', 'professeur')->findOrFail($id);
        return view('admin.professeurs.edit', compact('professeur'));
    }

    public function editPasswordProfesseur($id)
    {
        $professeur = User::where('role', 'professeur')->findOrFail($id);
        return view('admin.professeurs.password', compact('professeur'));
    }

    public function updatePasswordProfesseur(Request $request, $id)
    {
        $professeur = User::where('role', 'professeur')->findOrFail($id);

        $request->validate([
            'password' => ['required', 'confirmed', 'min:12', 'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
        ]);

        $professeur->password = Hash::make($request->password);
        $professeur->save();

        return redirect()->route('admin.professeurs.index')->with('success', 'Mot de passe mis à jour.');
    }

    public function updateProfesseur(Request $request, $id)
    {
        $professeur = User::where('role', 'professeur')->findOrFail($id);

        $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $professeur->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $professeur->nom = $request->nom;
        $professeur->prenom = $request->prenom;
        $professeur->email = $request->email;

        if ($request->filled('password')) {
            $professeur->password = Hash::make($request->password);
        }

        $professeur->save();

        return redirect()->route('admin.professeurs.index')
            ->with('success', 'Profil professeur mis à jour avec succès.');
    }

    public function destroyProfesseur($id)
    {
        $professeur = User::where('role', 'professeur')->findOrFail($id);
        $professeur->delete();

        return redirect()->route('admin.professeurs.index')
            ->with('success', 'Compte professeur supprimé.');
    }

    public function indexEtudiants()
    {
        $etudiants = User::where('role', 'etudiant')->get();
        return view('admin.etudiants.index', compact('etudiants'));
    }

    public function createEtudiant()
    {
        return view('admin.etudiants.create');
    }

    public function storeEtudiant(Request $request)
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'etudiant',
        ]);

        return redirect()->route('admin.etudiants.index')
            ->with('success', 'Compte étudiant créé avec succès.');
    }

    public function editEtudiant($id)
    {
        $etudiant = User::where('role', 'etudiant')->findOrFail($id);
        return view('admin.etudiants.edit', compact('etudiant'));
    }

    public function editPasswordEtudiant($id)
    {
        $etudiant = User::where('role', 'etudiant')->findOrFail($id);
        return view('admin.etudiants.password', compact('etudiant'));
    }

    public function updatePasswordEtudiant(Request $request, $id)
    {
        $etudiant = User::where('role', 'etudiant')->findOrFail($id);

        $request->validate([
            'password' => ['required', 'confirmed', 'min:12', 'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
        ]);

        $etudiant->password = Hash::make($request->password);
        $etudiant->save();

        return redirect()->route('admin.etudiants.index')->with('success', 'Mot de passe mis à jour.');
    }

    public function updateEtudiant(Request $request, $id)
    {
        $etudiant = User::where('role', 'etudiant')->findOrFail($id);

        $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $etudiant->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $etudiant->nom = $request->nom;
        $etudiant->prenom = $request->prenom;
        $etudiant->email = $request->email;

        if ($request->filled('password')) {
            $etudiant->password = Hash::make($request->password);
        }

        $etudiant->save();

        return redirect()->route('admin.etudiants.index')
            ->with('success', 'Profil étudiant mis à jour avec succès.');
    }

    public function destroyEtudiant($id)
    {
        $etudiant = User::where('role', 'etudiant')->findOrFail($id);
        $etudiant->delete();

        return redirect()->route('admin.etudiants.index')
            ->with('success', 'Compte étudiant supprimé.');
    }
    public function importEtudiantsForm()
{
    return view('admin.etudiants.import');
}

public function importEtudiants(Request $request)
{
    $request->validate([
        'fichier' => ['required', 'file', 'mimes:xlsx,xls,csv'],
    ]);

    $import = new EtudiantsImport();
    Excel::import($import, $request->file('fichier'));

    $message = $import->importedCount . ' étudiant(s) importé(s) avec succès.';
    if ($import->skippedCount > 0) {
        $message .= ' ' . $import->skippedCount . ' ligne(s) ignorée(s) (email déjà existant ou vide).';
    }

    return redirect()->route('admin.etudiants.index')->with('success', $message);
}

public function exporterEtudiants()
{
    $etudiants = User::where('role', 'etudiant')->get();

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header
    $sheet->setCellValue('A1', 'nom');
    $sheet->setCellValue('B1', 'prenom');
    $sheet->setCellValue('C1', 'email');
    $sheet->setCellValue('D1', 'date_inscription');

    // Style header
    $headerStyle = [
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E79']],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
    ];
    $sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

    // Largeur colonnes
    $sheet->getColumnDimension('A')->setWidth(20);
    $sheet->getColumnDimension('B')->setWidth(20);
    $sheet->getColumnDimension('C')->setWidth(35);
    $sheet->getColumnDimension('D')->setWidth(25);

    // Données
    $row = 2;
    foreach ($etudiants as $etudiant) {
        $sheet->setCellValue('A' . $row, $etudiant->nom);
        $sheet->setCellValue('B' . $row, $etudiant->prenom);
        $sheet->setCellValue('C' . $row, $etudiant->email);
        $sheet->setCellValue('D' . $row, $etudiant->created_at->format('d/m/Y'));

        // Alternance couleurs
        if ($row % 2 == 0) {
            $sheet->getStyle('A' . $row . ':D' . $row)->applyFromArray([
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D6E4F0']],
            ]);
        }
        $row++;
    }

    $fileName = 'etudiants_' . date('Y-m-d') . '.xlsx';
    $tempPath = storage_path('app/public/' . $fileName);

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save($tempPath);

    return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
}
}
