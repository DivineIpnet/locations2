@extends('layout')
@section('contenu')
<h1>Paiements</h1>
<form class="ajout" method="post" action="/paiements">@csrf
<select name="locataire_id">@foreach($locataires as $l)<option value="{{ $l->id }}" @selected(request('locataire') == $l->id)>{{ $l->nom }}</option>@endforeach</select>
<select name="type_paiement_id">@foreach($types as $t)<option value="{{ $t->id }}">{{ $t->nom }}</option>@endforeach</select>
<label>Mois concerné <input type="month" name="mois" value="{{ now()->format('Y-m') }}" required></label>
<input type="number" name="montant" min="1" placeholder="Montant (F)" required>
<label>Payé le <input type="date" name="date_paiement" value="{{ now()->toDateString() }}" required></label>
<input name="note" placeholder="Note"><button>Enregistrer le paiement</button></form>
<div class="defile"><table><tr><th>Payé le</th><th>Locataire</th><th>Appartement</th><th>Type</th><th>Mois</th><th>Montant</th><th></th></tr>
@foreach($paiements as $p)<tr><td>{{ $p->date_paiement->format('d/m/Y') }}</td><td>{{ $p->locataire->nom }}</td><td>{{ $p->appartement->numero }}</td><td>{{ $p->type->nom }}</td><td>{{ $p->mois->format('m/Y') }}</td><td>{{ $p->montant }} F</td>
<td><form method="post" action="/paiements/{{ $p->id }}" onsubmit="return confirm('Supprimer ce paiement ?')">@csrf @method('DELETE')<button>Supprimer</button></form></td></tr>@endforeach
</table></div>
{{ $paiements->links('pagination::simple-default') }}
@endsection
