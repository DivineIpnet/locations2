<?php
namespace App\Http\Controllers;
use App\Models\{Appartement, Locataire, Paiement, TypeAppartement, TypePaiement};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LocataireController extends Controller
{
    public function index()
    {
        return view('locataires', ['locataires' => Locataire::with('appartement')->orderBy('date_sortie')->orderBy('nom')->get(),
            'appartements' => Appartement::orderBy('numero')->get()]);
    }
    public function store(Request $r)
    {
        Locataire::create($r->validate(['nom' => 'required|max:100', 'telephone' => 'nullable|max:30',
            'metier' => 'nullable|max:100', 'mois_caution' => 'required|integer|between:0,24', 'date_entree' => 'required|date',
            'appartement_id' => ['required', 'exists:appartements,id',
                Rule::unique('locataires')->whereNull('date_sortie')]],
            ['appartement_id.unique' => 'Cet appartement est déjà occupé.']));
        return back()->with('ok', 'Locataire ajouté.');
    }
    public function sortie(Request $r, Locataire $locataire)
    {
        $locataire->update($r->validate(['date_sortie' => 'required|date|after_or_equal:'.$locataire->date_entree->toDateString()]));
        return back()->with('ok', 'Départ enregistré.');
    }
}
