<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Vérifie si l'utilisateur connecté est admin
     */
    private function checkAdmin()
    {
        if (!Auth::check() || !Auth::user()->role || Auth::user()->role->alias !== 'admin') {
            abort(403, 'Accès refusé : réservé à l’administrateur');
        }
    }

    /**
     * LISTE DES UTILISATEURS
     */
    public function index()
    {
        $users = User::with('role')->get();
        return view('layout.list_user', compact('users'));
    }

    /**
     * FORMULAIRE CREATE
     */
    public function create()
    {
        $this->checkAdmin();

        $roles = Role::all();
        return view('layout.add_user', compact('roles'));
    }

    /**
     * STORE USER
     */
    public function store(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|exists:roles,id'
        ]);

        User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'tel' => $request->telephone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role,
        ]);

        return redirect()->route('list.user')
            ->with('success', 'Utilisateur ajouté avec succès');
    }

    /**
     * EDIT USER
     */
    public function edit(User $user)
    {
        $this->checkAdmin();

        $roles = Role::all();
        return view('layout.edit_user', compact('user', 'roles'));
    }

    /**
     * UPDATE USER
     */
    public function update(Request $request, User $user)
    {
        $this->checkAdmin();

        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|exists:roles,id',
            'password' => 'nullable|confirmed|min:6'
        ]);

        $user->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'tel' => $request->telephone,
            'email' => $request->email,
            'role_id' => $request->role,
        ]);

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return redirect()->route('list.user')
            ->with('success', 'Utilisateur modifié avec succès');
    }

    /**
     * DELETE USER
     */
    public function destroy(User $user)
    {
        $this->checkAdmin();

        // Empêcher la suppression de soi-même
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte');
        }

        $user->delete();

        return redirect()->route('list.user')
            ->with('success', 'Utilisateur supprimé avec succès');
    }
}
