@extends('layout')
@section('contenu')
<h1>Connexion</h1>
<form class="ajout" method="post" action="/login">@csrf
<input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
<input type="password" name="password" placeholder="Mot de passe" required>
<button>Se connecter</button></form>
@endsection
