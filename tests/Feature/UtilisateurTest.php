<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use Tests\TestCase;

class UtilisateurTest extends TestCase
{
    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Utilisateur::create([
            'code_user' => 'ADMIN_TEST',
            'nom_user' => 'Admin',
            'prenom_user' => 'Test',
            'login_user' => 'admin_test_user',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'admin',
            'etat_user' => 'actif',
        ]);
    }
    public function test_index_returns_all_utilisateurs()
    {
        Utilisateur::create([
            'code_user' => 'USR001',
            'nom_user' => 'Dupont',
            'prenom_user' => 'Jean',
            'login_user' => 'jdupont',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        Utilisateur::create([
            'code_user' => 'USR002',
            'nom_user' => 'Martin',
            'prenom_user' => 'Marie',
            'login_user' => 'mmartin',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456790',
            'sexe_user' => 'F',
            'role_user' => 'client',
            'etat_user' => 'actif',
        ]);

        $response = $this->getJson('/api/utilisateurs');

        $response->assertStatus(200);
        $response->assertJsonCount(3); // admin from setUp + 2 created
    }

    public function test_create_utilisateur()
    {
        $response = $this->authenticatedRequest($this->admin, 'post', '/api/utilisateurs', [
            'code_user' => 'USR003',
            'nom_user' => 'Bernard',
            'prenom_user' => 'Pierre',
            'login_user' => 'pbernard',
            'password_user' => 'password123',
            'tel_user' => '0123456791',
            'sexe_user' => 'M',
            'role_user' => 'admin',
            'etat_user' => 'actif',
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment([
            'nom_user' => 'Bernard',
            'prenom_user' => 'Pierre',
        ]);
        $this->assertDatabaseHas('utilisateurs', ['code_user' => 'USR003']);
    }

    public function test_show_utilisateur()
    {
        $utilisateur = Utilisateur::create([
            'code_user' => 'USR004',
            'nom_user' => 'Lefevre',
            'prenom_user' => 'Luc',
            'login_user' => 'llefevre',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456792',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        $response = $this->getJson("/api/utilisateurs/{$utilisateur->code_user}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'code_user' => 'USR004',
            'nom_user' => 'Lefevre',
        ]);
    }

    public function test_update_utilisateur()
    {
        $utilisateur = Utilisateur::create([
            'code_user' => 'USR005',
            'nom_user' => 'Garnier',
            'prenom_user' => 'Sophie',
            'login_user' => 'sgarnier',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456793',
            'sexe_user' => 'F',
            'role_user' => 'client',
            'etat_user' => 'actif',
        ]);

        $response = $this->authenticatedRequest($this->admin, 'put', "/api/utilisateurs/{$utilisateur->code_user}", [
            'tel_user' => '0987654321',
            'etat_user' => 'inactif',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('utilisateurs', [
            'code_user' => 'USR005',
            'tel_user' => '0987654321',
            'etat_user' => 'inactif',
        ]);
    }

    public function test_delete_utilisateur()
    {
        $utilisateur = Utilisateur::create([
            'code_user' => 'USR006',
            'nom_user' => 'Rousseau',
            'prenom_user' => 'Thomas',
            'login_user' => 'trousseau',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456794',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        $response = $this->authenticatedRequest($this->admin, 'delete', "/api/utilisateurs/{$utilisateur->code_user}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('utilisateurs', ['code_user' => 'USR006']);
    }

    public function test_create_utilisateur_requires_code_user()
    {
        $response = $this->authenticatedRequest($this->admin, 'post', '/api/utilisateurs', [
            'nom_user' => 'Test',
            'prenom_user' => 'User',
            'login_user' => 'testuser',
            'password_user' => 'password123',
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'client',
            'etat_user' => 'actif',
        ]);

        $response->assertStatus(422);
    }

    public function test_utilisateur_with_invalid_role()
    {
        $response = $this->authenticatedRequest($this->admin, 'post', '/api/utilisateurs', [
            'code_user' => 'USR007',
            'nom_user' => 'Test',
            'prenom_user' => 'Invalid',
            'login_user' => 'testinvalid',
            'password_user' => 'password123',
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'superadmin',
            'etat_user' => 'actif',
        ]);

        $response->assertStatus(422);
    }
}
