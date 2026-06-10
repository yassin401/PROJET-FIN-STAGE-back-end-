<?php
namespace App\Http\Controllers;

use App\Models\Tache;
use Illuminate\Http\Request;

class TacheController extends Controller
{
    public function index() {
        return response()->json(Tache::with('projet')->get());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'projet_id' => 'required|exists:projets,id',
            'titre' => 'required|string',
            'description' => 'nullable|string',
            'responsable' => 'nullable|string',
            'date_limite' => 'nullable|date',
            'statut' => 'in:a_faire,en_cours,termine',
        ]);

        $tache = Tache::create($data);
        return response()->json($tache, 201);
    }

    public function show($id) {
        return response()->json(Tache::findOrFail($id));
    }

    public function update(Request $request, $id) {
        $tache = Tache::findOrFail($id);
        $tache->update($request->all());
        return response()->json($tache);
    }

    public function destroy($id) {
        Tache::findOrFail($id)->delete();
        return response()->json(['message' => 'Tâche supprimée']);
    }
}