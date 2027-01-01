@extends('layout')
@section('contenu')
<h1>Appartements</h1>
<form class="ajout" method="post">@csrf
<input name="numero" placeholder="Numéro" required><input name="nom" placeholder="Nom" required>
<select name="type_appartement_id">@foreach($types as $t)<option value="{{ $t->id }}">{{ $t->nom }}</option>@endforeach</select>
<input type="number" name="loyer" min="1" placeholder="Loyer mensuel (F)" required><button>Ajouter</button></form>
<div class="defile"><table><tr><th>Numéro</th><th>Nom</th><th>Type</th><th>Loyer</th></tr>
@foreach($appartements as $a)<tr><td>{{ $a->numero }}</td><td>{{ $a->nom }}</td><td>{{ $a->type->nom }}</td><td>{{ $a->loyer }} F</td></tr>@endforeach
</table></div>
@endsection
