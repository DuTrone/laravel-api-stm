<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Voyage;
use App\Models\Bus;
use App\Models\Agence;
use Carbon\Carbon;

class AuthController extends Controller
{

    public function showLogin()
    {
        return view('layout.login');
    }

    public function login(Request $request)
    {

        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials))
        {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect'
        ]);
    }

    public function dashboard()
    {
        $usersCount = User::count();
        $voyagesCount = Voyage::count();
        $agencesCount = Agence::count();
        $busesCount = Bus::count();

        $todayUsers = User::whereDate('created_at', Carbon::today())
            ->with('role')
            ->latest()
            ->get();

        $voyages = Voyage::with(['bus', 'agence', 'clients'])
            ->whereDate('date_depart', '>=', now())
            ->orderBy('date_depart', 'asc')
            ->get();

        return view('dashboard', compact(
            'usersCount',
            'voyagesCount',
            'agencesCount',
            'busesCount',
            'voyages',
            'todayUsers'
        ));
    }

    public function logout(Request $request)
    {

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');

    }

}
