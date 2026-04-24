<?php

namespace App\Http\Controllers;

use App\Models\UserCompetence;
use Illuminate\Http\Request;

class UserCompetenceController extends Controller
{
    //Display a listing of the resource.
    public function index()
    {
        return response()->json(data: UserCompetence::with(relations: ['utilisateur','competence'])->get());
    }

    //Store a newly created resource in storage.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code_user'=>'required|exists:utilisateurs,code_user',
            'code_comp'=> 'required|exists:competences,code_comp',
        ]);

        $userCompetence = UserCompetence::create($validated);
        return response()->json($userCompetence, 201);
    }

    //Display the specified resource.
    public function show(UserCompetence $userCompetence)
    {
        return response()->json($userCompetence->load(['utilisateur', 'competence']));
    }

    //Update the specified resource in storage.
    public function update(Request $request, UserCompetence $userCompetence)
    {
        $validated = $request->validate([
            'code_user' => 'sometimes|exists:utilisateurs,code_user',
            'code_comp' => 'sometimes|exists:competences,code_comp',
        ]);

        $userCompetence->update($validated);
        return response()->json($userCompetence);
    }

    //Remove the specified resource from storage.
    public function destroy(UserCompetence $userCompetence)
    {
        $userCompetence->delete();
        return response()->json(['message'=>'Compétence_utilisateur supprimée!']);
    }
}
