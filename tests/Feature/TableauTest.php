<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TableauTest extends TestCase
{
    use RefreshDatabase;
        
    public function test_le_tableau_s_affiche_sans_connexion(): void
    {
        $this->get('/')->assertOk()->assertSee('Qui a payé');
    }

    #public function test_un_visiteur_doit_se_connecter(): void
    #{
    #    $this->get('/')->assertRedirect('/login');
    #}
    #public function test_le_proprietaire_voit_le_tableau(): void
    #{
    #    $this->actingAs(User::factory()->create())->get('/')->assertOk()->assertSee('Qui a payé');
    #}
}
