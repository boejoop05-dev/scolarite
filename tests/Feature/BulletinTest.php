<?php

namespace Tests\Feature;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\Note;
use App\Services\BulletinService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulletinTest extends TestCase
{
    use RefreshDatabase;

    private function preparerClasse(): array
    {
        $classe = Classe::create(['libelle' => '6ème A', 'niveau' => '6ème', 'annee_scolaire' => '2025-2026']);
        $maths = Matiere::create(['libelle' => 'Mathématiques', 'coefficient' => 3, 'classe_id' => $classe->id]);
        $francais = Matiere::create(['libelle' => 'Français', 'coefficient' => 2, 'classe_id' => $classe->id]);

        return [$classe, $maths, $francais];
    }

    private function creerEleve(Classe $classe, string $nom, string $matricule): Eleve
    {
        return Eleve::create([
            'nom' => $nom, 'prenom' => 'Test', 'date_naissance' => '2013-01-01',
            'classe_id' => $classe->id, 'matricule' => $matricule,
        ]);
    }

    private function noter(Eleve $eleve, Matiere $matiere, float $valeur): void
    {
        Note::create([
            'eleve_id' => $eleve->id, 'matiere_id' => $matiere->id,
            'trimestre' => 1, 'valeur' => $valeur, 'date_evaluation' => '2025-11-10',
        ]);
    }

    public function test_la_moyenne_est_ponderee_par_les_coefficients(): void
    {
        [$classe, $maths, $francais] = $this->preparerClasse();
        $awa = $this->creerEleve($classe, 'Fall', 'ELV-TEST-0001');

        $this->noter($awa, $maths, 14.5);   // 14,5 x 3 = 43,5
        $this->noter($awa, $francais, 12);  // 12 x 2 = 24  -> (43,5 + 24) / 5 = 13,5

        $donnees = (new BulletinService())->classe($classe, 1);

        $this->assertSame(13.5, $donnees['resultats'][$awa->id]['moyenne']);
    }

    public function test_le_classement_range_les_eleves_du_meilleur_au_moins_bon(): void
    {
        [$classe, $maths, $francais] = $this->preparerClasse();
        $awa = $this->creerEleve($classe, 'Fall', 'ELV-TEST-0001');
        $moussa = $this->creerEleve($classe, 'Sy', 'ELV-TEST-0002');

        $this->noter($awa, $maths, 14.5);
        $this->noter($awa, $francais, 12);
        $this->noter($moussa, $maths, 16);
        $this->noter($moussa, $francais, 15);

        $donnees = (new BulletinService())->classe($classe, 1);

        $this->assertSame(1, $donnees['resultats'][$moussa->id]['rang']);
        $this->assertSame(2, $donnees['resultats'][$awa->id]['rang']);
    }
}