<?php

namespace App\Http\Controllers;

use App\Models\Agence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgenceController extends Controller
{

    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->role || Auth::user()->role->alias !== 'admin') {
            return redirect()->route('agence.index')
                ->with('error','Accès refusé');
        }
    }

    /**
     * LISTE
     */
    public function index()
    {
        $agences = Agence::all();

        return view('layout.list_agence', compact('agences'));
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        $this->checkAdmin();

        return view('layout.add_agence');
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'ville' => 'required|string|max:255'
        ]);

        Agence::create([
            'ville' => $request->ville
        ]);

        return redirect()->route('agence.index')
            ->with('success','Agence ajoutée');
    }

    /**
     * EDIT
     */
    public function edit(Agence $agence)
    {
        $this->checkAdmin();

        return view('layout.edit_agence', compact('agence'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Agence $agence)
    {
        $this->checkAdmin();

        $request->validate([
            'ville' => 'required|string|max:255'
        ]);

        $agence->update([
            'ville' => $request->ville
        ]);

        return redirect()->route('agence.index')
            ->with('success','Agence modifiée');
    }

    /**
     * DELETE
     */
    public function destroy(Agence $agence)
    {
        $this->checkAdmin();

        $agence->delete();

        return redirect()->route('agence.index')
            ->with('success','Agence supprimée');
    }
}
