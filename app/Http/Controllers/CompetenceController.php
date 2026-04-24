<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{

    //Afficher la liste des ressources.
    public function index()
    {
        try{
            $competence = Competence::paginate(15);
            return response()->json($competence,200);
        }catch(\Exception $e){
            return response()->json(['error'=>'Erreur lors de la création de la compétence','message'=>$e->getMessage()],500);
        }
    }

    //Store a newly created resource in storage.
    public function store(Request $request)
    {
        $request->validate([
            'label_comp'=> 'required|string|max:255',
            'description_comp' => 'nullable|string',
        ]);

        try{
            $competence = Competence::create(['label_comp'=>$request->label_comp,'description_comp'=>$request->description_comp]);
            return response()->json($competence,201);
        }catch(\Exception $e){
            return response()->json(['error'=> 'Erreur lors de la creation de la competence','message'=>$e->getMessage()],500);
        }
    }

    //Affichage de la ressource.
    public function show(int $code_comp)
    {
        try{
            $competence = Competence::findOrFail($code_comp);
            return response()->json($competence,200);
        }catch(\Exception $e){
            return response()->json(['error'=> 'Echec lors de la recherche de la Compétence','message'=>$e->getMessage()],500);
        }
    }

    //Update the specified resource in storage.
    public function update(Request $request, int $code_comp)
    {
        $request->validate([
            'label_comp' => 'sometimes|string',
            'description_comp' => 'nullable|string',
        ]);

        try{
            $competence = Competence::findOrFail($code_comp);
            $updateData = [];

            if ($request->has('label_comp')) {
                $updateData['label_comp'] = $request->label_comp;
            }
            if ($request->has('description_comp')) {
                $updateData['description_comp'] = $request->description_comp;
            }

            $competence->update($updateData);
            return response()->json($competence,200);
        }catch(\Exception $e){
            return response()->json(['error'=>'Erreur modification de la compétence','message'=>$e->getMessage()],500);
        }
    }

    //Remove the specified resource from storage.
    public function destroy(int $code_comp)
    {
        try{
            $competence = Competence::findOrFail($code_comp);
            $competence->delete();
            return response()->json(['success'=>'Compétence supprimée avec succès!'],200);
        }catch(\Exception $e){
            return response()->json(['error'=>'Erreur suppression de compétence','message'=>$e->getMessage()],500);
        }
    }

    public function search(Request $request)
    {
        $request->validate([
            'keyword' => 'required|string|max:255',
        ]);

        try {
            $keyword = $request->input('keyword');

            $competences = Competence::query()
                ->where('label_comp', 'like', "%{$keyword}%")
                ->orWhere('description_comp', 'like', "%{$keyword}%")
                ->get();

            return response()->json($competences, 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Erreur lors de la recherche des compétences',
                'message' => $e->getMessage()
            ], 500);
        }
    }

}
