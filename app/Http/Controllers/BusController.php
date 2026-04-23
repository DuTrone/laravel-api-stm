<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusController extends Controller
{

    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->role || Auth::user()->role->alias !== 'admin') {
            abort(403, 'Accès refusé : réservé à l’administrateur');
        }
    }

    /**
     * LISTE DES BUS
     */
    public function index()
    {
        $buses = Bus::all();
        return view('layout.list_bus', compact('buses'));
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        $this->checkAdmin();

        return view('layout.add_bus');
    }

    /**
     * STORE BUS
     */
    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'numero_bus' => 'required|string|max:255',
            'nbre_place' => 'required|integer'
        ]);

        Bus::create([
            'numero_bus' => $request->numero_bus,
            'nbre_place' => $request->nbre_place
        ]);

        return redirect()->route('bus.index')
            ->with('success','Bus ajouté avec succès');
    }

    /**
     * EDIT BUS
     */
    public function edit(Bus $bus)
    {
        $this->checkAdmin();

        return view('layout.edit_bus', compact('bus'));
    }

    /**
     * UPDATE BUS
     */
    public function update(Request $request, Bus $bus)
    {
        $this->checkAdmin();

        $request->validate([
            'numero_bus' => 'required|string|max:255',
            'nbre_place' => 'required|integer'
        ]);

        $bus->update([
            'numero_bus' => $request->numero_bus,
            'nbre_place' => $request->nbre_place
        ]);

        return redirect()->route('bus.index')
            ->with('success','Bus modifié avec succès');
    }

    /**
     * DELETE BUS
     */
    public function destroy(Bus $bus)
    {
        $this->checkAdmin();

        $bus->delete();

        return redirect()->route('bus.index')
            ->with('success','Bus supprimé avec succès');
    }
}
