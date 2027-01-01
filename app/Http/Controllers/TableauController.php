<?php
namespace App\Http\Controllers;
use App\Models\{Appartement, Locataire, Paiement, TypeAppartement, TypePaiement};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TableauController extends Controller
{
    public function __invoke(Request $r)
    {
        $r->validate(['mois' => 'nullable|date_format:Y-m']);
        $debut = Carbon::parse(($r->mois ?? now()->format('Y-m')).'-01');
        return view('tableau', [
            'debut' => $debut,
            'types' => TypePaiement::where('mensuel', true)->orderBy('id')->get(),
            'locataires' => Locataire::with('appartement')
                ->whereDate('date_entree', '<=', $debut->copy()->endOfMonth())
                ->where(fn ($q) => $q->whereNull('date_sortie')->orWhereDate('date_sortie', '>=', $debut))
                ->get()->sortBy('appartement.numero'),
            'paiements' => Paiement::whereDate('mois', $debut)->get()->groupBy(['locataire_id', 'type_paiement_id']),
        ]);
    }
}
