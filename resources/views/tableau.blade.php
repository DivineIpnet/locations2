@extends('layout')
@section('contenu')
<h1>Qui a payé pour {{ $debut->locale('fr')->translatedFormat('F Y') }} ?</h1>
<form class="ajout"><input type="month" name="mois" value="{{ $debut->format('Y-m') }}"><button>Afficher ce mois</button></form>
<div class="defile"><table>
<tr><th>Appartement</th><th>Locataire</th>@foreach($types as $t)<th>{{ $t->nom }}</th>@endforeach</tr>
@forelse($locataires as $l)
<tr><td>{{ $l->appartement->numero }} {{ $l->appartement->nom }}</td><td><a href="/paiements?locataire={{ $l->id }}">{{ $l->nom }}</a></td>
@foreach($types as $t)
  @php
    $p = $paiements[$l->id][$t->id] ?? collect();
    $total = $p->sum('montant');
    $reste = $t->nom === 'Loyer' ? $l->appartement->loyer - $total : 0;
  @endphp
  <td class="{{ $total == 0 ? 'impaye' : ($reste > 0 ? 'partiel' : 'paye') }}">
  @if($total == 0) Non payé @else
    {{ number_format($total, 0, ',', ' ') }} F<br><small>le {{ $p->max('date_paiement')->format('d/m/Y') }}</small>
    @if($reste > 0)<br><small>reste {{ number_format($reste, 0, ',', ' ') }} F</small>@endif
  @endif
  </td>
@endforeach
</tr>
@empty
<tr><td colspan="9">Aucun locataire ce mois-ci. Ajoutez d’abord un appartement, puis un locataire.</td></tr>
@endforelse
</table></div>
@endsection
