<?php
namespace App\Http\Controllers;

use App\Models\Projet;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    public function index() {
        return response()->json(Projet::with('client')->get());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'titre' => 'required|string',
            'description' => 'nullable|string',
            'budget' => 'required|numeric',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'statut' => 'in:en_attente,en_cours,termine,annule',
            'priorite' => 'in:faible,normale,haute',
        ]);

        $projet = Projet::create($data);
        return response()->json($projet, 201);
    }

    public function show($id) {
        return response()->json(Projet::with(['client', 'taches', 'depenses', 'devis', 'factures'])->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $projet = Projet::findOrFail($id);
        $projet->update($request->all());
        return response()->json($projet);
    }

    public function destroy($id) {
        Projet::findOrFail($id)->delete();
        return response()->json(['message' => 'Projet supprimé']);
    }
}