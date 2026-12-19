<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_un_eleve_ne_peut_pas_ouvrir_la_page_admin(): void
    {
        /** @var User $eleve */
        $eleve = User::factory()->create(['role' => 'eleve']);

        $this->actingAs($eleve)->get('/admin')->assertForbidden();
    }

    public function test_un_eleve_ne_peut_pas_ouvrir_la_messagerie(): void
    {
        /** @var User $eleve */
        $eleve = User::factory()->create(['role' => 'eleve']);

        $this->actingAs($eleve)->get('/messagerie')->assertForbidden();
    }

    // Les 5 rôles et la page où chacun doit arriver
    public static function rolesEtPages(): array
    {
        return [
            'admin'      => ['admin', '/admin'],
            'directeur'  => ['directeur', '/directeur'],
            'enseignant' => ['enseignant', '/enseignant'],
            'parent'     => ['parent', '/parent'],
            'eleve'      => ['eleve', '/eleve'],
        ];
    }

    #[DataProvider('rolesEtPages')]
    public function test_chaque_role_est_redirige_vers_son_tableau_de_bord(string $role, string $url): void
    {
        /** @var User $utilisateur */
        $utilisateur = User::factory()->create(['role' => $role]);

        $this->actingAs($utilisateur)->get('/dashboard')->assertRedirect($url);
    }
}
