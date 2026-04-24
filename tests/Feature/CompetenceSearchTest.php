<?php
namespace Tests\Feature;

use App\Models\Competence;
use App\Models\Utilisateur;
use Tests\TestCase;

class CompetenceSearchTest extends TestCase
{
    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = Utilisateur::create([
            'code_user' => 'TEST_ADMIN',
            'nom_user' => 'Admin',
            'prenom_user' => 'Test',
            'login_user' => 'admin_test',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'admin',
            'etat_user' => 'actif',
        ]);
    }
    public function test_search_returns_competences_matching_keyword()
    {
        Competence::create([
            'label_comp' => 'Java',
            'description_comp' => 'Langage de programmation',
        ]);

        Competence::create([
            'label_comp' => 'PHP',
            'description_comp' => 'Langage web',
        ]);

        $response = $this->getJson('/api/competences/search?keyword=Java');

        $response->assertStatus(200);
        $response->assertJsonCount(1);
        $response->assertJsonFragment([
            'label_comp' => 'Java',
        ]);
    }

    public function test_search_requires_keyword()
    {
        $response = $this->getJson('/api/competences/search');

        $response->assertStatus(422);   //La validation a échoué
    }

    public function test_search_returns_competences_matching_description()
    {
        Competence::create([
            'label_comp' => 'React',
            'description_comp' => 'Framework JavaScript pour le frontend',
        ]);

        Competence::create([
            'label_comp' => 'Laravel',
            'description_comp' => 'Framework PHP pour le backend',
        ]);

        $response = $this->getJson('/api/competences/search?keyword=Framework');

        $response->assertStatus(200);
        $response->assertJsonCount(2);
    }

    public function test_search_returns_empty_when_no_match()
    {
        Competence::create([
            'label_comp' => 'Python',
            'description_comp' => 'Langage de programmation',
        ]);

        $response = $this->getJson('/api/competences/search?keyword=Ruby');

        $response->assertStatus(200);
        $response->assertJsonCount(0);
    }

    public function test_create_competence()
    {
        $response = $this->authenticatedRequest($this->user, 'post', '/api/competences', [
            'label_comp' => 'Docker',
            'description_comp' => 'Platform de containerisation',
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment([
            'label_comp' => 'Docker',
            'description_comp' => 'Platform de containerisation',
        ]);
    }

    public function test_show_competence()
    {
        $competence = Competence::create([
            'label_comp' => 'Kubernetes',
            'description_comp' => 'Orchestration de conteneurs',
        ]);

        $response = $this->getJson("/api/competences/{$competence->code_comp}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'label_comp' => 'Kubernetes',
        ]);
    }

    public function test_update_competence()
    {
        $competence = Competence::create([
            'label_comp' => 'Git',
            'description_comp' => 'Système de contrôle de version',
        ]);

        $response = $this->authenticatedRequest($this->user, 'put', "/api/competences/{$competence->code_comp}", [
            'description_comp' => 'Système de contrôle de version décentralisé',
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'description_comp' => 'Système de contrôle de version décentralisé',
        ]);
    }

    public function test_delete_competence()
    {
        $competence = Competence::create([
            'label_comp' => 'AWS',
            'description_comp' => 'Amazon Web Services',
        ]);

        $response = $this->authenticatedRequest($this->user, 'delete', "/api/competences/{$competence->code_comp}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('competences', ['code_comp' => $competence->code_comp]);
    }
}
