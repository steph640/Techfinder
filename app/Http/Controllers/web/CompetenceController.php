<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    // Afficher la liste des compétences
    public function index()
    {
        $competences_list = Competence::paginate(15);
        return view('competence', compact('competences_list'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('create_competence');
    }

    // Enregistrer une nouvelle compétence
    public function store(Request $request)
    {
        $validated = $request->validate([
            'label_comp' => 'required|string|max:255',
            'description_comp' => 'nullable|string',
        ]);

        try {
            Competence::create($request->all());
            return redirect()->back()->with('success', 'Compétence ajoutée avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Erreur lors de l\'ajout.']);
        }
    }

    // Afficher le formulaire d'édition
    public function edit($code_comp)
    {
        $competence = Competence::findOrFail($code_comp);
        return view('edit_competence', compact('competence'));
    }

    // Mettre à jour une compétence
    public function update(Request $request, $code_comp)
    {
        $validated = $request->validate([
            'label_comp' => 'required|string|max:255',
            'description_comp' => 'nullable|string',
        ]);

        try {
            $competence = Competence::findOrFail($code_comp);
            $competence->update($request->all());
            return redirect()->back()->with('success', 'Modification effectuée avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Erreur lors de la modification.']);
        }
    }

    // Supprimer une compétence
    public function destroy($code_comp)
    {
        try {
            $competence = Competence::findOrFail($code_comp);
            $competence->delete();
            return redirect()->back()->with('success', 'Compétence supprimée avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Erreur lors de la suppression.']);
        }
    }
}
