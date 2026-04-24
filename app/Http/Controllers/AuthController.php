<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'code_user' => 'required|string|unique:utilisateurs',
            'nom_user' => 'required|string',
            'prenom_user' => 'required|string',
            'login_user' => 'required|string|unique:utilisateurs',
            'password_user' => 'required|string|min:8',
            'tel_user' => 'required|string',
            'sexe_user' => 'required|in:M,F',
            'role_user' => 'nullable|in:admin,technicien,client',
            'etat_user' => 'nullable|in:actif,inactif,bloquer',
        ]);

        $validated['password_user'] = bcrypt($validated['password_user']);
        $validated['role_user'] = $validated['role_user'] ?? 'client';
        $validated['etat_user'] = $validated['etat_user'] ?? 'actif';

        $utilisateur = Utilisateur::create($validated);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user' => $utilisateur,
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login_user' => 'required|string',
            'password_user' => 'required|string',
        ]);

        $utilisateur = Utilisateur::where('login_user', $validated['login_user'])->first();

        if (!$utilisateur || !Hash::check($validated['password_user'], $utilisateur->password_user)) {
            return response()->json([
                'message' => 'Les identifiants sont invalides.',
            ], 401);
        }

        $token = $utilisateur->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'access_token' => $token,
            'user' => $utilisateur,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie',
        ]);
    }
}
