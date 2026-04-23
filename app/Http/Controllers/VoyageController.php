<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use App\Models\Bus;
use App\Models\Agence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Recherche;
use Illuminate\Support\Facades\DB;

class VoyageController extends Controller
{
    /**
     * Vérifie si l'utilisateur est admin
     */
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->role || Auth::user()->role->alias !== 'admin') {
            return redirect()->route('voyages.index')
                ->with('error','Accès refusé');
        }
    }

    /**
     * LISTE DES VOYAGES
     */
    public function index()
    {
        $today = Carbon::today();

        $voyages = Voyage::with(['bus', 'agence', 'clients'])
            ->whereDate('date_depart', '>=', $today)
            ->orderBy('date_depart', 'asc')
            ->get();

        return view('layout.list_voyage', compact('voyages'));
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        $this->checkAdmin();

        $buses = Bus::all();
        $agences = Agence::all();

        return view('layout.add_voyage', compact('buses', 'agences'));
    }

    /**
     * STORE VOYAGE
     */
    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'ville_depart' => 'required|string|max:255',
            'ville_arrivee' => 'required|string|max:255',
            'trajet' => 'required|string|max:255',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'bus_id' => 'required|exists:buses,id',
            'prix' => 'required|numeric',
            'agence_id' => 'required|exists:agences,id',
        ]);

        Voyage::create([
            'ville_depart' => $request->ville_depart,
            'ville_arrivee' => $request->ville_arrivee,
            'trajet' => $request->trajet,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'bus_id' => $request->bus_id,
            'prix' => $request->prix,
            'agence_id' => $request->agence_id,
        ]);

        return redirect()->route('voyages.index')
            ->with('success', 'Voyage ajouté avec succès');
    }

    /**
     * EDIT VOYAGE
     */
    public function edit(Voyage $voyage)
    {
        $this->checkAdmin();

        $buses = Bus::all();
        $agences = Agence::all();

        return view('layout.edit_voyage', compact('voyage', 'buses', 'agences'));
    }

    /**
     * UPDATE VOYAGE
     */
    public function update(Request $request, Voyage $voyage)
    {
        $this->checkAdmin();

        $request->validate([
            'ville_depart' => 'required|string|max:255',
            'ville_arrivee' => 'required|string|max:255',
            'trajet' => 'required|string|max:255',
            'date_depart' => 'required|date',
            'heure_depart' => 'required',
            'bus_id' => 'required|exists:buses,id',
            'prix' => 'required|numeric',
            'agence_id' => 'required|exists:agences,id',
        ]);

        $voyage->update([
            'ville_depart' => $request->ville_depart,
            'ville_arrivee' => $request->ville_arrivee,
            'trajet' => $request->trajet,
            'date_depart' => $request->date_depart,
            'heure_depart' => $request->heure_depart,
            'bus_id' => $request->bus_id,
            'prix' => $request->prix,
            'agence_id' => $request->agence_id,
        ]);

        return redirect()->route('voyages.index')
            ->with('success', 'Voyage modifié avec succès');
    }

    /**
     * DELETE VOYAGE
     */
    public function destroy(Voyage $voyage)
    {
        $this->checkAdmin();

        $voyage->delete();

        return redirect()->route('voyages.index')
            ->with('success', 'Voyage supprimé avec succès');
    }

    public function search(Request $request)
    {
        $depart = strtolower(trim($request->depart));
        $destination = strtolower(trim($request->destination));

        Recherche::create([
            'ville_depart' => $depart,
            'ville_arrivee' => $destination
        ]);

        $voyages = Voyage::with('bus')
            ->whereRaw('LOWER(ville_depart) = ?', [$depart])
            ->whereRaw('LOWER(ville_arrivee) = ?', [$destination])
            ->get()
            ->map(function ($v) {
                return [
                    'depart' => $v->ville_depart,
                    'destination' => $v->ville_arrivee,
                    'date' => $v->date_depart,
                    'heure' => $v->heure_depart
                        ? \Carbon\Carbon::parse($v->heure_depart)->format('H:i')
                        : 'Non définie',
                    'places' => $v->bus ? $v->bus->nbre_place : 0,
                    'frais' => $v->prix
                ];
            });

        return response()->json($voyages);
    }

    public function popular()
    {
        $popular = DB::table('recherches')
            ->select(
                'ville_depart as depart',
                'ville_arrivee as destination',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('ville_depart', 'ville_arrivee')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return response()->json($popular);
    }
}
