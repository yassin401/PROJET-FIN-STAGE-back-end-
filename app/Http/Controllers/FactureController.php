<?php
namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\FactureLigne;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    public function index() {
        return response()->json(
            Facture::with(['client', 'projet', 'lignes'])
                   ->orderBy('created_at', 'desc')
                   ->get()
        );
    }

    public function store(Request $request) {
        $request->validate([
            'projet_id' => 'required|exists:projets,id',
            'client_id' => 'required|exists:clients,id',
            'numero'    => 'required|string|unique:factures,numero',
            'date'      => 'required|date',
            'lignes'    => 'required|array|min:1',
            'lignes.*.description'   => 'required|string',
            'lignes.*.quantite'      => 'required|numeric|min:0.01',
            'lignes.*.prix_unitaire' => 'required|numeric|min:0',
            'montant_paye'           => 'nullable|numeric|min:0',
        ]);

        $montantTotal = 0;
        foreach ($request->lignes as $l) {
            $montantTotal += $l['quantite'] * $l['prix_unitaire'];
        }

        $facture = Facture::create([
            'projet_id'     => $request->projet_id,
            'client_id'     => $request->client_id,
            'numero'        => $request->numero,
            'date'          => $request->date,
            'montant_total' => $montantTotal,
            'montant_paye'  => $request->montant_paye ?? 0,
            'statut'        => $request->statut ?? 'non_payee',
            'notes'         => $request->notes ?? null,
        ]);

        foreach ($request->lignes as $l) {
            FactureLigne::create([
                'facture_id'    => $facture->id,
                'description'   => $l['description'],
                'quantite'      => $l['quantite'],
                'prix_unitaire' => $l['prix_unitaire'],
                'total'         => $l['quantite'] * $l['prix_unitaire'],
            ]);
        }

        return response()->json($facture->load(['client', 'projet', 'lignes']), 201);
    }

    public function show($id) {
        return response()->json(
            Facture::with(['client', 'projet', 'lignes'])->findOrFail($id)
        );
    }

    public function update(Request $request, $id) {
        $facture = Facture::findOrFail($id);
        $facture->update($request->only(['statut', 'montant_paye', 'notes']));
        return response()->json($facture);
    }

    public function destroy($id) {
        $facture = Facture::findOrFail($id);
        $facture->lignes()->delete();
        $facture->delete();
        return response()->json(['message' => 'Facture supprimée']);
    }

    public function exportPdf($id) {
        $facture    = Facture::with(['client', 'projet', 'lignes'])->findOrFail($id);
        $entreprise = Entreprise::first();
        $pdf = Pdf::loadView('pdf.facture', [
            'facture'    => $facture,
            'entreprise' => $entreprise,
        ])->setPaper('a4', 'portrait');
        return $pdf->download('facture-' . $facture->numero . '.pdf');
    }
}