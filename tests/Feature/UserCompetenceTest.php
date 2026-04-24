<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use App\Models\Competence;
use App\Models\UserCompetence;
use Tests\TestCase;

class UserCompetenceTest extends TestCase
{
    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Utilisateur::create([
            'code_user' => 'ADMIN_UC_TEST',
            'nom_user' => 'Admin',
            'prenom_user' => 'Test',
            'login_user' => 'admin_uc_test',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'admin',
            'etat_user' => 'actif',
        ]);
    }
    protected function createUserAndCompetences()
    {
        $utilisateur = Utilisateur::create([
            'code_user' => 'TECH002',
            'nom_user' => 'Dupont',
            'prenom_user' => 'Jean',
            'login_user' => 'jdupont',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        $comp1 = Competence::create([
            'label_comp' => 'PHP',
            'description_comp' => 'Langage PHP',
        ]);

        $comp2 = Competence::create([
            'label_comp' => 'Laravel',
            'description_comp' => 'Framework Laravel',
        ]);

        return [$utilisateur, $comp1, $comp2];
    }

    public function test_create_user_competence()
    {
        [$utilisateur, $comp1, $comp2] = $this->createUserAndCompetences();

        $response = $this->authenticatedRequest($this->admin, 'post', '/api/user-competences', [
            'code_user' => $utilisateur->code_user,
            'code_comp' => $comp1->code_comp,
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('user_competence', [
            'code_user' => $utilisateur->code_user,
            'code_comp' => $comp1->code_comp,
        ]);
    }

    public function test_index_user_competences()
    {
        [$utilisateur, $comp1, $comp2] = $this->createUserAndCompetences();

        UserCompetence::create([
            'code_user' => $utilisateur->code_user,
            'code_comp' => $comp1->code_comp,
        ]);

        UserCompetence::create([
            'code_user' => $utilisateur->code_user,
            'code_comp' => $comp2->code_comp,
        ]);

        $response = $this->getJson('/api/user-competences');

        $response->assertStatus(200);
        $response->assertJsonCount(2);
    }

    public function test_show_user_competence()
    {
        [$utilisateur, $comp1, $comp2] = $this->createUserAndCompetences();

        $userComp = UserCompetence::create([
            'code_user' => $utilisateur->code_user,
            'code_comp' => $comp1->code_comp,
        ]);

        $response = $this->getJson("/api/user-competences/{$userComp->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'code_user' => $utilisateur->code_user,
            'code_comp' => $comp1->code_comp,
        ]);
    }

    public function test_delete_user_competence()
    {
        [$utilisateur, $comp1, $comp2] = $this->createUserAndCompetences();

        $userComp = UserCompetence::create([
            'code_user' => $utilisateur->code_user,
            'code_comp' => $comp1->code_comp,
        ]);

        $response = $this->authenticatedRequest($this->admin, 'delete', "/api/user-competences/{$userComp->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('user_competence', [
            'code_user' => $utilisateur->code_user,
            'code_comp' => $comp1->code_comp,
        ]);
    }

    public function test_user_competence_requires_valid_user()
    {
        [$utilisateur, $comp1, $comp2] = $this->createUserAndCompetences();

        $response = $this->authenticatedRequest($this->admin, 'post', '/api/user-competences', [
            'code_user' => 'INVALID_USER',
            'code_comp' => $comp1->code_comp,
        ]);

        $response->assertStatus(422);
    }

    public function test_user_competence_requires_valid_competence()
    {
        [$utilisateur, $comp1, $comp2] = $this->createUserAndCompetences();

        $response = $this->authenticatedRequest($this->admin, 'post', '/api/user-competences', [
            'code_user' => $utilisateur->code_user,
            'code_comp' => 9999,
        ]);

        $response->assertStatus(422);
    }
}
