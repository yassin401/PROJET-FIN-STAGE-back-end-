<?php
namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Client;
use App\Models\Tache;
use App\Models\Depense;
use App\Models\Facture;
use App\Models\Devis;

class DashboardController extends Controller
{
    public function index() {
        return response()->json([
            'total_projets' => Projet::count(),
            'projets_en_cours' => Projet::where('statut', 'en_cours')->count(),
            'projets_termines' => Projet::where('statut', 'termine')->count(),
            'total_clients' => Client::count(),
            'taches_en_retard' => Tache::where('statut', '!=', 'termine')
                ->whereNotNull('date_limite')
                ->where('date_limite', '<', now())
                ->count(),
            'total_depenses' => Depense::sum('montant'),
            'total_facture' => Facture::sum('montant_total'),
            'total_paye' => Facture::sum('montant_paye'),
            'devis_en_attente' => Devis::where('statut', 'envoye')->count(),
            'projets_par_statut' => Projet::selectRaw('statut, count(*) as total')
                ->groupBy('statut')->get(),
            'depenses_par_type' => Depense::selectRaw('type, sum(montant) as total')
                ->groupBy('type')->get(),
        ]);
    }
}