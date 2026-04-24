<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\UserCompetence;
use App\Models\Utilisateur;
use App\Models\Competence;
use Illuminate\Http\Request;

class UserCompetenceController extends Controller
{
    public function index()
    {
        // On récupère les associations avec les noms des utilisateurs et compétences
        $user_competences = UserCompetence::with(['utilisateur', 'competence'])->paginate(15);

        // On récupère les techniciens et les compétences pour les menus déroulants
        $utilisateurs = Utilisateur::whereIn('role_user', ['technicien', 'admin'])->get();
        $competences = Competence::all();

        return view('usercompetence', compact('user_competences', 'utilisateurs', 'competences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_user' => 'required|exists:utilisateurs,code_user',
            'code_comp' => 'required|exists:competences,code_comp',
        ]);

        // Empêcher les doublons (éviter d'assigner 2 fois la même chose)
        $exists = UserCompetence::where('code_user', $request->code_user)
                                ->where('code_comp', $request->code_comp)
                                ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Cet utilisateur possède déjà cette compétence.');
        }

        UserCompetence::create($validated);

        return redirect()->back()->with('success', 'Compétence assignée avec succès !');
    }

    public function destroy($id)
    {
        try {
            $userCompetence = UserCompetence::findOrFail($id);
            $userCompetence->delete();
            return redirect()->back()->with('success', 'Association supprimée avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la suppression.');
        }
    }
}
