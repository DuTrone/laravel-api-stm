<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{

    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'nullable|string',
            'email' => 'required|email|unique:clients',
            'tel' => 'required|string|unique:clients',
            'password' => 'required|min:6'
        ]);

        $client = Client::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'tel' => $request->tel,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Client créé avec succès',
            'client' => $client
        ], 201);
    }


    public function login(Request $request)
    {
        $request->validate([
            'tel' => 'required|string',
            'password' => 'required'
        ]);

        $tel = $request->tel;

        // Nettoyer le téléphone
        $tel = str_replace(' ', '', $tel);

        $client = Client::where('tel', $tel)->first();

        if (!$client) {
            return response()->json([
                'message' => 'Numéro introuvable'
            ], 404);
        }

        if (!Hash::check($request->password, $client->password)) {
            return response()->json([
                'message' => 'Mot de passe incorrect'
            ], 401);
        }

        $token = $client->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $client,
            'token' => $token,
            'type' => 'client'
        ]);
    }


    public function index()
    {
        return response()->json(Client::all());
    }

    public function show($id)
    {
        return response()->json(Client::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $client->update([
            'nom' => $request->nom ?? $client->nom,
            'prenom' => $request->prenom ?? $client->prenom,
            'email' => $request->email ?? $client->email,
            'tel' => $request->tel ?? $client->tel,
        ]);

        return response()->json([
            'message' => 'Client mis à jour',
            'client' => $client
        ]);
    }

    public function destroy($id)
    {
        Client::destroy($id);

        return response()->json([
            'message' => 'Client supprimé'
        ]);
    }
}
