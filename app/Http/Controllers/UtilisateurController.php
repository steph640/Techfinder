<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    //Display a listing of the resource.
    public function index()
    {
        return response()->json(Utilisateur::with(['competences', 'interventionsClient', 'interventionsTechnicien'])->get());
    }

    //Enregistrer une ressource nouvellement créée dans le stockage.

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_user' => 'required|string|unique:utilisateurs',
            'nom_user' => 'required|string',
            'prenom_user' => 'required|string',
            'login_user' => 'required|string|unique:utilisateurs',
            'password_user' => 'required|string|min:8',
            'tel_user' => 'required|string',
            'sexe_user' => 'required|in:M,F',
            'role_user' => 'required|in:admin,technicien,client',
            'etat_user' => 'required|in:actif,inactif,bloquer',
        ]);

        $validated['password_user'] = bcrypt($validated['password_user']);

        $utilisateur = Utilisateur::create($validated);
        return response()->json($utilisateur, 201);
    }

    //Affichage de la ressource
    public function show(Utilisateur $utilisateur)
    {
        return response()->json($utilisateur->load(['competences', 'interventionsClient', 'interventionsTechnicien']));
    }

    //Mise à jour de la ressource spécifiée
    public function update(Request $request, Utilisateur $utilisateur)
    {
        $validated = $request->validate([
            'nom_user' => 'sometimes|string',
            'prenom_user' => 'sometimes|string',
            'login_user' => 'sometimes|string|unique:utilisateurs,login_user,' . $utilisateur->code_user . ',code_user',
            'password_user' => 'sometimes|string|min:8',
            'tel_user' => 'sometimes|string',
            'sexe_user' => 'sometimes|in:M,F',
            'role_user' => 'sometimes|in:admin,technicien,client',
            'etat_user' => 'sometimes|in:actif,inactif,bloquer',
        ]);

        if (isset($validated['password_user'])) {
            $validated['password_user'] = bcrypt($validated['password_user']);
        }

        $utilisateur->update($validated);
        return response()->json($utilisateur);
    }

    //Remove the specified resource from storage.
    public function destroy(Utilisateur $utilisateur)
    {
        $utilisateur->delete();
        return response()->json(["message"=>"Utilisateur supprimé!"]);
    }
}
