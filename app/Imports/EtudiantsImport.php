<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class EtudiantsImport implements ToModel, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    public $importedCount = 0;
    public $skippedCount = 0;

    public function model(array $row)
    {
        if (empty($row['email']) || User::where('email', $row['email'])->exists()) {
            $this->skippedCount++;
            return null;
        }

        $this->importedCount++;

        return new User([
            'nom'      => $row['nom'] ?? '',
            'prenom'   => $row['prenom'] ?? '',
            'email'    => $row['email'],
            'password' => Hash::make($row['mot_de_passe'] ?? 'Password123'),
            'role'     => 'etudiant',
        ]);
    }
}