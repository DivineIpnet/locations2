@extends('layout')
@section('contenu')
<h1>Locataires</h1>
<form class="ajout" method="post">@csrf
<input name="nom" placeholder="Nom" required><input name="telephone" placeholder="Téléphone"><input name="metier" placeholder="Métier">
<input type="number" name="mois_caution" min="0" max="24" placeholder="Mois de caution" required>
<select name="appartement_id">@foreach($appartements as $a)<option value="{{ $a->id }}">{{ $a->numero }} {{ $a->nom }}</option>@endforeach</select>
<label>Entrée <input type="date" name="date_entree" required></label><button>Ajouter</button></form>
<div class="defile"><table><tr><th>Nom</th><th>Appartement</th><th>Métier</th><th>Caution</th><th>Départ</th></tr>
@foreach($locataires as $l)<tr><td>{{ $l->nom }}<br><small>{{ $l->telephone }}</small></td><td>{{ $l->appartement->numero }}</td><td>{{ $l->metier }}</td><td>{{ $l->mois_caution }} mois</td>
<td>@if($l->date_sortie){{ $l->date_sortie->format('d/m/Y') }}@else
<form method="post" action="/locataires/{{ $l->id }}/sortie">@csrf @method('PATCH')<input type="date" name="date_sortie" required><button>Enregistrer le départ</button></form>@endif</td></tr>@endforeach
</table></div>
@endsection
