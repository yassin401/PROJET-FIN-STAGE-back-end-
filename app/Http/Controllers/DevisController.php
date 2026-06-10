<?php
namespace App\Http\Controllers;

use App\Models\Devis;
use App\Models\DevisLigne;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DevisController extends Controller
{
    public function index() {
        return response()->json(Devis::with(['client', 'projet', 'lignes'])->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request) {
        $request->validate([
            'projet_id' => 'required|exists:projets,id',
            'client_id' => 'required|exists:clients,id',
            'numero'    => 'required|string|unique:devis,numero',
            'date'      => 'required|date',
            'lignes'    => 'required|array|min:1',
            'lignes.*.description'   => 'required|string',
            'lignes.*.quantite'      => 'required|numeric|min:0.01',
            'lignes.*.prix_unitaire' => 'required|numeric|min:0',
        ]);

        $montantTotal = 0;
        foreach ($request->lignes as $l) {
            $montantTotal += $l['quantite'] * $l['prix_unitaire'];
        }

        $devis = Devis::create([
            'projet_id'     => $request->projet_id,
            'client_id'     => $request->client_id,
            'numero'        => $request->numero,
            'date'          => $request->date,
            'statut'        => $request->statut ?? 'brouillon',
            'notes'         => $request->notes ?? null,
            'montant_total' => $montantTotal,
        ]);

        foreach ($request->lignes as $l) {
            DevisLigne::create([
                'devis_id'      => $devis->id,
                'description'   => $l['description'],
                'quantite'      => $l['quantite'],
                'prix_unitaire' => $l['prix_unitaire'],
                'total'         => $l['quantite'] * $l['prix_unitaire'],
            ]);
        }

        return response()->json($devis->load(['client', 'projet', 'lignes']), 201);
    }

    public function show($id) {
        return response()->json(Devis::with(['client', 'projet', 'lignes'])->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $devis = Devis::findOrFail($id);
        $devis->update($request->only(['statut', 'notes', 'date']));
        return response()->json($devis);
    }

    public function destroy($id) {
        $devis = Devis::findOrFail($id);
        $devis->lignes()->delete();
        $devis->delete();
        return response()->json(['message' => 'Devis supprimé']);
    }

    // ← GÉNÉRATION PDF
    public function exportPdf($id) {
        $devis      = Devis::with(['client', 'projet', 'lignes'])->findOrFail($id);
        $entreprise = Entreprise::first();

        $pdf = Pdf::loadView('pdf.devis', [
            'devis'      => $devis,
            'entreprise' => $entreprise,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('devis-' . $devis->numero . '.pdf');
    }
}