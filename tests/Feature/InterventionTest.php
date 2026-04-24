<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use App\Models\Competence;
use App\Models\Intervention;
use Tests\TestCase;

class InterventionTest extends TestCase
{
    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Utilisateur::create([
            'code_user' => 'ADMIN_INT_TEST',
            'nom_user' => 'Admin',
            'prenom_user' => 'Test',
            'login_user' => 'admin_int_test',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'admin',
            'etat_user' => 'actif',
        ]);
    }
    protected function createUsers()
    {
        $client = Utilisateur::create([
            'code_user' => 'CLIENT001',
            'nom_user' => 'Dupont',
            'prenom_user' => 'Jean',
            'login_user' => 'jdupont',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'client',
            'etat_user' => 'actif',
        ]);

        $technicien = Utilisateur::create([
            'code_user' => 'TECH001',
            'nom_user' => 'Martin',
            'prenom_user' => 'Pierre',
            'login_user' => 'pmartin',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456790',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        return [$client, $technicien];
    }

    protected function createCompetence()
    {
        return Competence::create([
            'label_comp' => 'Installation systeme',
            'description_comp' => 'Installation de systemes d\'exploitation',
        ]);
    }

    public function test_index_returns_all_interventions()
    {
        [$client, $technicien] = $this->createUsers();
        $competence = $this->createCompetence();

        Intervention::create([
            'date_int' => '2026-04-15',
            'note_int' => 8,
            'commentaire_int' => 'Installation réussie',
            'code_user_client' => $client->code_user,
            'code_user_techn' => $technicien->code_user,
            'code_comp' => $competence->code_comp,
        ]);

        $response = $this->getJson('/api/interventions');

        $response->assertStatus(200);
        $response->assertJsonCount(1);
    }

    public function test_create_intervention()
    {
        [$client, $technicien] = $this->createUsers();
        $competence = $this->createCompetence();

        $response = $this->authenticatedRequest($this->admin, 'post', '/api/interventions', [
            'date_int' => '2026-04-20',
            'note_int' => 9,
            'commentaire_int' => 'Travail de qualité',
            'code_user_client' => $client->code_user,
            'code_user_techn' => $technicien->code_user,
            'code_comp' => $competence->code_comp,
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment([
            'note_int' => 9,
            'commentaire_int' => 'Travail de qualité',
        ]);
    }

    public function test_show_intervention()
    {
        [$client, $technicien] = $this->createUsers();
        $competence = $this->createCompetence();

        $intervention = Intervention::create([
            'date_int' => '2026-04-18',
            'note_int' => 7,
            'commentaire_int' => 'Intervention rapide',
            'code_user_client' => $client->code_user,
            'code_user_techn' => $technicien->code_user,
            'code_comp' => $competence->code_comp,
        ]);

        $response = $this->getJson("/api/interventions/{$intervention->code_int}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'note_int' => 7,
            'commentaire_int' => 'Intervention rapide',
        ]);
    }

    public function test_update_intervention()
    {
        [$client, $technicien] = $this->createUsers();
        $competence = $this->createCompetence();

        $intervention = Intervention::create([
            'date_int' => '2026-04-17',
            'note_int' => 6,
            'commentaire_int' => 'À améliorer',
            'code_user_client' => $client->code_user,
            'code_user_techn' => $technicien->code_user,
            'code_comp' => $competence->code_comp,
        ]);

        $response = $this->authenticatedRequest($this->admin, 'put', "/api/interventions/{$intervention->code_int}", [
            'note_int' => 8,
            'commentaire_int' => 'Résultat satisfaisant',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('intervention', [
            'code_int' => $intervention->code_int,
            'note_int' => 8,
            'commentaire_int' => 'Résultat satisfaisant',
        ]);
    }

    public function test_delete_intervention()
    {
        [$client, $technicien] = $this->createUsers();
        $competence = $this->createCompetence();

        $intervention = Intervention::create([
            'date_int' => '2026-04-16',
            'note_int' => 5,
            'commentaire_int' => 'À supprimer',
            'code_user_client' => $client->code_user,
            'code_user_techn' => $technicien->code_user,
            'code_comp' => $competence->code_comp,
        ]);

        $response = $this->authenticatedRequest($this->admin, 'delete', "/api/interventions/{$intervention->code_int}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('intervention', ['code_int' => $intervention->code_int]);
    }

    public function test_create_intervention_requires_date()
    {
        [$client, $technicien] = $this->createUsers();
        $competence = $this->createCompetence();

        $response = $this->authenticatedRequest($this->admin, 'post', '/api/interventions', [
            'note_int' => 8,
            'code_user_client' => $client->code_user,
            'code_user_techn' => $technicien->code_user,
            'code_comp' => $competence->code_comp,
        ]);

        $response->assertStatus(422);
    }

    public function test_intervention_note_must_be_between_0_and_10()
    {
        [$client, $technicien] = $this->createUsers();
        $competence = $this->createCompetence();

        $response = $this->authenticatedRequest($this->admin, 'post', '/api/interventions', [
            'date_int' => '2026-04-20',
            'note_int' => 15,
            'code_user_client' => $client->code_user,
            'code_user_techn' => $technicien->code_user,
            'code_comp' => $competence->code_comp,
        ]);

        $response->assertStatus(422);
    }
}
