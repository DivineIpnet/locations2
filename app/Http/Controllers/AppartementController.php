<?php
namespace App\Http\Controllers;
use App\Models\{Appartement, Locataire, Paiement, TypeAppartement, TypePaiement};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AppartementController extends Controller
{
    public function index()
    {
        return view('appartements', ['appartements' => Appartement::with('type')->orderBy('numero')->get(),
            'types' => TypeAppartement::all()]);
    }
    public function store(Request $r)
    {
        Appartement::create($r->validate(['numero' => 'required|max:20|unique:appartements', 'nom' => 'required|max:100',
            'type_appartement_id' => 'required|exists:type_appartements,id', 'loyer' => 'required|integer|min:1']));
        return back()->with('ok', 'Appartement ajouté.');
    }
}
