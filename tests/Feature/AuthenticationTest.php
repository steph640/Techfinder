<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    public function test_user_can_login_with_valid_credentials()
    {
        $user = Utilisateur::create([
            'code_user' => 'LOGIN001',
            'nom_user' => 'Test',
            'prenom_user' => 'User',
            'login_user' => 'testuser',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        $response = $this->postJson('/api/login', [
            'login_user' => 'testuser',
            'password_user' => 'password123',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['token', 'user']);
    }

    public function test_user_cannot_login_with_invalid_password()
    {
        $user = Utilisateur::create([
            'code_user' => 'LOGIN002',
            'nom_user' => 'Test',
            'prenom_user' => 'User',
            'login_user' => 'testuser2',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        $response = $this->postJson('/api/login', [
            'login_user' => 'testuser2',
            'password_user' => 'wrongpassword',
        ]);

        $response->assertStatus(401);
    }

    public function test_user_cannot_login_with_nonexistent_account()
    {
        $response = $this->postJson('/api/login', [
            'login_user' => 'nonexistent',
            'password_user' => 'password123',
        ]);

        $response->assertStatus(401);
    }

    public function test_user_can_logout()
    {
        $user = Utilisateur::create([
            'code_user' => 'LOGIN003',
            'nom_user' => 'Test',
            'prenom_user' => 'User',
            'login_user' => 'testuser3',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'login_user' => 'testuser3',
            'password_user' => 'password123',
        ]);

        $token = $loginResponse->json('token');

        $response = $this->postJson('/api/logout', [], [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(200);
    }

    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'code_user' => 'REGISTER001',
            'nom_user' => 'Nouveau',
            'prenom_user' => 'User',
            'login_user' => 'newuser',
            'password_user' => 'password123',
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'client',
            'etat_user' => 'actif',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('utilisateurs', ['code_user' => 'REGISTER001']);
    }

    public function test_user_cannot_register_with_duplicate_login()
    {
        Utilisateur::create([
            'code_user' => 'REGISTER002',
            'nom_user' => 'Existing',
            'prenom_user' => 'User',
            'login_user' => 'existinguser',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'client',
            'etat_user' => 'actif',
        ]);

        $response = $this->postJson('/api/register', [
            'code_user' => 'REGISTER003',
            'nom_user' => 'Duplicate',
            'prenom_user' => 'User',
            'login_user' => 'existinguser',
            'password_user' => 'password123',
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'client',
            'etat_user' => 'actif',
        ]);

        $response->assertStatus(422);
    }

    public function test_authenticated_user_can_access_protected_route()
    {
        $user = Utilisateur::create([
            'code_user' => 'LOGIN004',
            'nom_user' => 'Test',
            'prenom_user' => 'User',
            'login_user' => 'testuser4',
            'password_user' => bcrypt('password123'),
            'tel_user' => '0123456789',
            'sexe_user' => 'M',
            'role_user' => 'technicien',
            'etat_user' => 'actif',
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'login_user' => 'testuser4',
            'password_user' => 'password123',
        ]);

        $token = $loginResponse->json('token');

        $response = $this->getJson('/api/utilisateurs', [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(200);
    }

    public function test_unauthenticated_user_cannot_access_protected_route()
    {
        $response = $this->postJson('/api/competences', [
            'label_comp' => 'Protected Resource',
            'description_comp' => 'This should require auth',
        ]);

        $response->assertStatus(401);
    }
}
