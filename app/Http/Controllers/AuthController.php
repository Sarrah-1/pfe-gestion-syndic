<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }
     
public function login(Request $request)
{
    // Validation des données du formulaire
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);
    
    // dd(Hash::make($request->password));

    // Recherche de l'utilisateur avec le username et le rôle
    $user = User::where('username', $request->username)
                ->first();

    if ($user && Hash::check($request->password, $user->password)) {
        
        Auth::login($user);

        // dd($user->role);
        // Redirection selon le rôle
        switch ($user->role->name) {
            case 'admin':
                return redirect()->route('dashboard.admin')->with('success', 'Connexion réussie.');
            case 'collecteur':
                return redirect()->route('dashboard.collecteur')->with('success', 'Connexion réussie.');
            case 'syndic':
                return redirect()->route('dashboard.syndic')->with('success', 'Connexion réussie.');
            case 'copropriétaire':
                return redirect()->route('dashboard.coproprietaire')->with('success', 'Connexion réussie.');
            case 'regisseur':
                return redirect()->route('dashboard.regisseur')->with('success', 'Connexion réussie.');
            default:
                // Par défaut, rediriger vers une page générale (ex: welcome)
                return redirect()->route('welcome')->with('success', 'Connexion réussie.');
        }
    }

    // En cas d'échec, revenir au formulaire avec message d'erreur
    return back()->withErrors(['login_error' => 'Identifiants incorrects.']);
}
public function logout()
{
    Auth::logout();
    return redirect()->route('login'); // Redirige vers la page de login
}
}