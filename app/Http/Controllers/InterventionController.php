<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InterventionController extends Controller
{
    //Display a listing of the resource.

    public function index()
    {
        return response()->json(Intervention::with(['client', 'technicien', 'competence'])->get());
    }

    //Store a newly created resource in storage.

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

        $intervention = Intervention::create($validated);
        return response()->json($intervention, 201);
    }

    //Display the specified resource.
    public function show(Intervention $intervention)
    {
        return response()->json($intervention->load(['client', 'technicien', 'competence']));
    }

    //Mettre à jour 
    public function update(Request $request, Intervention $intervention)
    {
        $validated = $request->validate([
            'date_int' => 'sometimes|date',
            'note_int' => 'nullable|numeric|between:0,10',
            'commentaire_int' => 'nullable|string',
            'code_user_client' => 'sometimes|exists:utilisateurs,code_user',
            'code_user_techn' => 'sometimes|exists:utilisateurs,code_user',
            'code_comp' => 'sometimes|exists:competences,code_comp',
        ]);

        $intervention->update($validated);
        return response()->json($intervention);
    }

    //Suppimer la ressource spécifiée du stockage.
    public function destroy(Intervention $intervention)
    {
        $intervention->delete();
        return response()->json(['message' => 'Intervention supprimée!']);
    }
}
