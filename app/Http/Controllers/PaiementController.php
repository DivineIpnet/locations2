<?php
namespace App\Http\Controllers;
use App\Models\{Appartement, Locataire, Paiement, TypeAppartement, TypePaiement};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PaiementController extends Controller
{
    public function index(Request $r)
    {
        return view('paiements', ['locataires' => Locataire::orderBy('nom')->get(), 'types' => TypePaiement::all(),
            'paiements' => Paiement::with('locataire', 'appartement', 'type')
                ->when($r->integer('locataire'), fn ($q, $id) => $q->where('locataire_id', $id))
                ->latest('date_paiement')->latest('id')->paginate(30)->withQueryString()]);
    }
    public function store(Request $r)
    {
        $d = $r->validate(['locataire_id' => 'required|exists:locataires,id', 'type_paiement_id' => 'required|exists:type_paiements,id',
            'mois' => 'required|date_format:Y-m', 'montant' => 'required|integer|min:1',
            'date_paiement' => 'required|date|before_or_equal:today', 'note' => 'nullable|max:255']);
        $d['mois'] .= '-01';
        $d['appartement_id'] = Locataire::findOrFail($d['locataire_id'])->appartement_id;
        Paiement::create($d);
        return back()->with('ok', 'Paiement enregistré.');
    }
    public function destroy(Paiement $paiement)
    {
        $paiement->delete();
        return back()->with('ok', 'Paiement supprimé.');
    }
}
