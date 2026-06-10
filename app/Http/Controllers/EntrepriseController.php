<?php
namespace App\Http\Controllers;

use App\Models\Entreprise;
use Illuminate\Http\Request;

class EntrepriseController extends Controller
{
    public function index() {
        return response()->json(Entreprise::first());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nom' => 'required|string',
            'adresse' => 'nullable|string',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $entreprise = Entreprise::updateOrCreate(['id' => 1], $data);
        return response()->json($entreprise);
    }
}