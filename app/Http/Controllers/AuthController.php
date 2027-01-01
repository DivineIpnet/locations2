<?php
namespace App\Http\Controllers;
use App\Models\{Appartement, Locataire, Paiement, TypeAppartement, TypePaiement};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $ids = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($ids)) return back()->withErrors(['email' => 'Email ou mot de passe incorrect.']);
        $r->session()->regenerate();
        return redirect()->intended('/');
    }
    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }
}
