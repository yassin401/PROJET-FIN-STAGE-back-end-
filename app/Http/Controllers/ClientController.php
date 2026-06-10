<?php
namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index() {
        return response()->json(Client::all());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nom' => 'required|string',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $client = Client::create($data);
        return response()->json($client, 201);
    }

    public function show($id) {
        return response()->json(Client::findOrFail($id));
    }

    public function update(Request $request, $id) {
        $client = Client::findOrFail($id);
        $data = $request->validate([
            'nom' => 'required|string',
            'email' => 'nullable|email',
            'telephone' => 'nullable|string',
            'adresse' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $client->update($data);
        return response()->json($client);
    }

    public function destroy($id) {
        Client::findOrFail($id)->delete();
        return response()->json(['message' => 'Client supprimé']);
    }
}