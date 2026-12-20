<?php

namespace Database\Seeders;

use App\Models\{User, Classe, Eleve, Matiere, Note};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Un compte par rôle (mot de passe de test : "password")
        $admin      = User::create(['name' => 'Administrateur', 'email' => 'admin@ecole.test',      'role' => 'admin',      'password' => Hash::make(env('SEED_PASSWORD', 'password'))]);
        $directeur  = User::create(['name' => 'Directeur',      'email' => 'directeur@ecole.test',  'role' => 'directeur',  'password' => Hash::make(env('SEED_PASSWORD', 'password'))]);
        $enseignant = User::create(['name' => 'M. Ndiaye',      'email' => 'enseignant@ecole.test', 'role' => 'enseignant', 'password' => Hash::make(env('SEED_PASSWORD', 'password'))]);
        $parent     = User::create(['name' => 'Mme Fall',       'email' => 'parent@ecole.test',     'role' => 'parent',     'password' => Hash::make(env('SEED_PASSWORD', 'password'))]);

        // 2. Une classe
        $classe = Classe::create([
            'libelle' => '6ème A',
            'niveau' => '6ème',
            'annee_scolaire' => '2025-2026',
            'enseignant_referent_id' => $enseignant->id,
        ]);

        // 3. Deux matières avec leurs coefficients
        $maths    = Matiere::create(['libelle' => 'Mathématiques', 'coefficient' => 3, 'enseignant_id' => $enseignant->id, 'classe_id' => $classe->id]);
        $francais = Matiere::create(['libelle' => 'Français',      'coefficient' => 2, 'enseignant_id' => $enseignant->id, 'classe_id' => $classe->id]);

        // 4. Un compte élève lié à une fiche élève
        $userEleve = User::create(['name' => 'Awa Fall', 'email' => 'eleve@ecole.test', 'role' => 'eleve', 'password' => Hash::make(env('SEED_PASSWORD', 'password'))]);
        $eleve = Eleve::create([
            'user_id' => $userEleve->id,
            'nom' => 'Fall',
            'prenom' => 'Awa',
            'date_naissance' => '2013-04-12',
            'classe_id' => $classe->id,
            'parent_id' => $parent->id,
            'matricule' => 'ELV-2025-0001',
        ]);

        // 5. Quelques notes au 1er trimestre
        Note::create(['eleve_id' => $eleve->id, 'matiere_id' => $maths->id,    'trimestre' => 1, 'valeur' => 14.5, 'date_evaluation' => '2025-11-10']);
        Note::create(['eleve_id' => $eleve->id, 'matiere_id' => $francais->id, 'trimestre' => 1, 'valeur' => 12,   'date_evaluation' => '2025-11-12']);
    }
}
