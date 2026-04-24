<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Utilisateur;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    /**
     * Helper method to authenticate a user for API tests
     */
    public function authenticatedRequest(Utilisateur $user, $method, $uri, $data = [], $headers = [])
    {
        $token = $user->createToken('test_token')->plainTextToken;
        $headers['Authorization'] = "Bearer {$token}";

        if ($method === 'post') {
            return $this->postJson($uri, $data, $headers);
        } elseif ($method === 'put') {
            return $this->putJson($uri, $data, $headers);
        } elseif ($method === 'patch') {
            return $this->patchJson($uri, $data, $headers);
        } elseif ($method === 'delete') {
            return $this->deleteJson($uri, $data, $headers);
        } elseif ($method === 'get') {
            return $this->getJson($uri, $headers);
        }
    }
}
