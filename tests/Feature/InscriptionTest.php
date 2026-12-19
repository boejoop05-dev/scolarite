<?php

namespace Tests\Feature;

use App\Livewire\Inscription\Liste;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_validation_cree_l_eleve_avec_un_matricule(): void
    {
        $directeur = User::factory()->create(['role' => 'directeur']);
        $parent = User::factory()->create(['role' => 'parent']);
        $classe = Classe::create(['libelle' => '6ème A', 'niveau' => '6ème', 'annee_scolaire' => '2025-2026']);

        $inscription = Inscription::create([
            'parent_id' => $parent->id,
            'classe_id' => $classe->id,
            'annee_scolaire' => '2025-2026',
            'nom' => 'Diop',
            'prenom' => 'Fatou',
            'date_naissance' => '2014-03-02',
            'acte_naissance' => 'inscriptions/test/acte.pdf',
        ]);

        Livewire::actingAs($directeur)->test(Liste::class)->call('valider', $inscription->id);

        $eleve = Eleve::where('nom', 'Diop')->first();

        $this->assertNotNull($eleve);
        $this->assertSame('ELV-2025-0001', $eleve->matricule);
        $this->assertSame('validee', $inscription->fresh()->statut);
    }

    public function test_un_parent_ne_peut_pas_valider_une_inscription(): void
    {
        /** @var User $parent */
        $parent = User::factory()->create(['role' => 'parent']);

        $this->actingAs($parent)->get('/directeur/inscriptions')->assertForbidden();
    }
}
