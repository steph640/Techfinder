<?php

namespace App\Http\Controllers\web; // Attention à la casse du dossier 'web'

use App\Http\Controllers\Controller;
use App\Models\Intervention;
use App\Models\Utilisateur;
use App\Models\Competence;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    // C'est cette méthode qui manquait
    public function index()
    {
        // Récupère les interventions avec les noms des clients/techniciens associés
        $interventions_list = Intervention::with(['client', 'technicien', 'competence'])->paginate(10);

        // Données pour les listes déroulantes du formulaire d'ajout
        $clients = Utilisateur::where('role_user', 'client')->get();
        $techniciens = Utilisateur::where('role_user', 'technicien')->get();
        $competences = Competence::all();

        return view('intervention', compact('interventions_list', 'clients', 'techniciens', 'competences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date_int' => 'required|date',
            'note_int' => 'nullable|numeric|between:0,10',
            'commentaire_int' => 'nullable|string',
            'code_user_client' => 'required|exists:utilisateurs,code_user',
            'code_user_techn' => 'required|exists:utilisateurs,code_user',
            'code_comp' => 'required|exists:competences,code_comp',
        ]);

        Intervention::create($validated);

        return redirect()->back()->with('success', 'Intervention enregistrée avec succès !');
    }

    public function update(Request $request, $code_int)
    {
        $intervention = Intervention::findOrFail($code_int);

        $validated = $request->validate([
            'date_int' => 'sometimes|date',
            'note_int' => 'nullable|numeric|between:0,10',
            'commentaire_int' => 'nullable|string',
            'code_user_client' => 'sometimes|exists:utilisateurs,code_user',
            'code_user_techn' => 'sometimes|exists:utilisateurs,code_user',
            'code_comp' => 'sometimes|exists:competences,code_comp',
        ]);

        $intervention->update($validated);

        return redirect()->back()->with('success', 'Intervention mise à jour avec succès !');
    }

    public function destroy($code_int)
    {
        $intervention = Intervention::findOrFail($code_int);
        $intervention->delete();

        return redirect()->back()->with('success', 'Intervention supprimée avec succès !');
    }
}
