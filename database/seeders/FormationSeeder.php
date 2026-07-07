<?php

namespace Database\Seeders;

use App\Models\Formation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FormationSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $professeur = User::firstOrCreate(
            ['email' => 'professeur@example.com'],
            [
                'nom' => 'Marc',
                'prenom' => 'Lefevre',
                'role' => 'professeur',
                'password' => Hash::make('password'),
            ]
        );

        if (!$professeur->isProfesseur()) {
            $professeur->role = 'professeur';
            $professeur->save();
        }

        $formations = [
            [
                'titre' => 'Développement web avec Laravel',
                'description' => 'Apprenez à créer des applications web complètes avec Laravel et Livewire.',
                'statut' => 'validee',
            ],
            [
                'titre' => 'Data science pour débutants',
                'description' => 'Introduction à l’analyse de données, Python et visualisation.',
                'statut' => 'validee',
            ],
            [
                'titre' => 'Design UX/UI',
                'description' => 'Maîtrisez les bases de l’expérience utilisateur et du design d’interface.',
                'statut' => 'en_attente',
            ],
            [
                'titre' => 'Marketing digital',
                'description' => 'Stratégies de marketing en ligne et optimisation des campagnes.',
                'statut' => 'validee',
            ],
            [
                'titre' => 'Gestion de projet agile',
                'description' => 'Méthodes Agile, Scrum et gestion d’équipe pour les projets modernes.',
                'statut' => 'validee',
            ],
            [
                'titre' => 'Sécurité informatique',
                'description' => 'Principes de cybersécurité et protection des applications web.',
                'statut' => 'en_attente',
            ],
            [
                'titre' => 'Intelligence artificielle appliquée',
                'description' => 'Découverte des concepts d’IA et des cas d’usage concrets.',
                'statut' => 'en_attente',
            ],
            [
                'titre' => 'Base de données MySQL',
                'description' => 'Conception, requêtes SQL et optimisation des performances.',
                'statut' => 'validee',
            ],
            [
                'titre' => 'Communication professionnelle',
                'description' => 'Techniques de communication, rédaction et présentation.',
                'statut' => 'validee',
            ],
            [
                'titre' => 'Finance pour non-financiers',
                'description' => 'Comprendre les notions financières essentielles pour les projets.',
                'statut' => 'rejetee',
            ],
        ];

        foreach ($formations as $formationData) {
            Formation::firstOrCreate(
                ['titre' => $formationData['titre']],
                array_merge($formationData, ['professeur_id' => $professeur->id])
            );
        }
    }
}
