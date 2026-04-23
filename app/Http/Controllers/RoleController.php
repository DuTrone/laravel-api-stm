<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->role || Auth::user()->role->alias !== 'admin') {
            abort(403, 'Accès refusé : réservé à l’administrateur');
        }
    }

    public function index()
    {
        $roles = Role::all();
        return view('layout.list_role', compact('roles'));
    }

    public function create()
    {
        $this->checkAdmin();

        return view('layout.add_role');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'label' => 'required|string|max:255',
            'alias' => 'required|string|max:255|unique:roles,alias',
        ]);

        Role::create([
            'label' => $request->label,
            'alias' => $request->alias,
        ]);

        return redirect()->route('roles.index')
            ->with('success','Role ajouté');
    }

    public function edit(Role $role)
    {
        $this->checkAdmin();

        return view('layout.edit_role', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $this->checkAdmin();

        $request->validate([
            'label' => 'required|string|max:255',
            'alias' => 'required|string|max:255|unique:roles,alias,'.$role->id,
        ]);

        $role->update([
            'label' => $request->label,
            'alias' => $request->alias,
        ]);

        return redirect()->route('roles.index')
            ->with('success','Role modifié');
    }

    public function destroy(Role $role)
    {
        $this->checkAdmin();

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success','Role supprimé');
    }
}
