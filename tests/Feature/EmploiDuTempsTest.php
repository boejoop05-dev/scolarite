<?php

namespace Tests\Feature;

use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Seance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmploiDuTempsTest extends TestCase
{
    use RefreshDatabase;

    public function test_les_conflits_sont_detectes(): void
    {
        $enseignant = User::factory()->create(['role' => 'enseignant']);
        $classeA = Classe::create(['libelle' => '6ème A', 'niveau' => '6ème', 'annee_scolaire' => '2025-2026']);
        $classeB = Classe::create(['libelle' => '5ème B', 'niveau' => '5ème', 'annee_scolaire' => '2025-2026']);

        $maths = Matiere::create(['libelle' => 'Maths', 'coefficient' => 3, 'classe_id' => $classeA->id, 'enseignant_id' => $enseignant->id]);
        $svt = Matiere::create(['libelle' => 'SVT', 'coefficient' => 2, 'classe_id' => $classeB->id, 'enseignant_id' => $enseignant->id]);
        $histoire = Matiere::create(['libelle' => 'Histoire', 'coefficient' => 2, 'classe_id' => $classeB->id]);

        Seance::create(['matiere_id' => $maths->id, 'salle' => 'A1', 'jour' => 1, 'heure_debut' => '08:00', 'heure_fin' => '10:00']);

        // Même enseignant, autre classe, horaire qui se chevauche
        $conflits = Seance::conflits($svt->id, 1, '09:00', '11:00', 'B2');
        $this->assertCount(1, $conflits);
        $this->assertStringContainsString('enseignant', $conflits[0]);

        // Même salle (majuscules ou minuscules), autre classe, autre enseignant
        $conflits = Seance::conflits($histoire->id, 1, '09:00', '11:00', 'a1');
        $this->assertCount(1, $conflits);
        $this->assertStringContainsString('salle', $conflits[0]);

        // Cours qui commence exactement quand l'autre se termine : pas de conflit
        $this->assertSame([], Seance::conflits($maths->id, 1, '10:00', '12:00', 'A1'));
    }
}