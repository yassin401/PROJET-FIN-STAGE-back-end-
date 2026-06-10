<?php
namespace App\Http\Controllers;

use App\Models\Depense;
use Illuminate\Http\Request;

class DepenseController extends Controller
{
    public function index() {
        return response()->json(
            Depense::with('projet')
                   ->orderBy('created_at', 'desc')
                   ->get()
        );
    }

    public function store(Request $request) {
        $request->validate([
            'projet_id'   => 'required|exists:projets,id',
            'description' => 'required|string',
            'type'        => 'required|in:materiel,transport,main_oeuvre,sous_traitance,autre',
            'montant'     => 'required|numeric|min:0.01',
            'date'        => 'required|date',
        ]);

        $depense = Depense::create([
            'projet_id'   => $request->projet_id,
            'description' => $request->description,
            'type'        => $request->type,
            'montant'     => $request->montant,
            'date'        => $request->date,
        ]);

        return response()->json($depense->load('projet'), 201);
    }

    public function show($id) {
        return response()->json(Depense::with('projet')->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $depense = Depense::findOrFail($id);

        $request->validate([
            'projet_id'   => 'sometimes|exists:projets,id',
            'description' => 'sometimes|string',
            'type'        => 'sometimes|in:materiel,transport,main_oeuvre,sous_traitance,autre',
            'montant'     => 'sometimes|numeric|min:0.01',
            'date'        => 'sometimes|date',
        ]);

        $depense->update($request->all());
        return response()->json($depense->load('projet'));
    }

    public function destroy($id) {
        Depense::findOrFail($id)->delete();
        return response()->json(['message' => 'Dépense supprimée']);
    }
}