<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController extends Controller
{
    public function index()
    {
        $utilisateurs_list = Utilisateur::paginate(10);
        return view('utilisateur', compact('utilisateurs_list'));
    }

    public function create()
    {
        return view('create_utilisateur');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_user' => 'required|string|max:10|unique:utilisateurs,code_user',
            'nom_user' => 'required|string|max:100',
            'prenom_user' => 'required|string|max:100',
            'login_user' => 'required|string|max:50|unique:utilisateurs,login_user',
            'password_user' => 'required|string|min:6',
            'tel_user' => 'nullable|string|max:20',
            'sexe_user' => 'nullable|in:M,F',
            'role_user' => 'nullable|string|max:50',
            'etat_user' => 'nullable|string|max:20',
        ]);

        try {
            $validated['password_user'] = Hash::make($validated['password_user']);
            Utilisateur::create($validated);
            return redirect('/web/utilisateurs')->with('success', 'Utilisateur créé avec succès!');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    public function edit($code_user)
    {
        $utilisateur = Utilisateur::findOrFail($code_user);
        return view('edit_utilisateur', compact('utilisateur'));
    }

    // Dans UtilisateurController.php
    public function update(Request $request, $code_user) // Utilisez $code_user au lieu du modèle typé
    {
        try {
            $utilisateur = Utilisateur::findOrFail($code_user); // Recherche manuelle

            $validated = $request->validate([
                'nom_user' => 'sometimes|string',
                'prenom_user' => 'sometimes|string',
                'tel_user' => 'sometimes|string',
                'role_user' => 'sometimes|in:admin,technicien,client',
                'etat_user' => 'sometimes|in:actif,inactif,bloquer',
            ]);

            if ($request->filled('password_user')) {
                $validated['password_user'] = bcrypt($request->password_user);
            }

            $utilisateur->update($validated);

            // Crucial : Retourner une redirection pour le Web, pas du JSON
            return redirect()->back()->with('success', 'Utilisateur mis à jour avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function destroy($code_user)
    {
        try {
            $utilisateur = Utilisateur::findOrFail($code_user);
            $utilisateur->delete();
            return redirect('/web/utilisateurs')->with('success', 'Utilisateur supprimé avec succès!');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}
