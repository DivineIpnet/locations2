<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Carnet des loyers</title>
<style>
body{margin:0;font:16px/1.5 "Segoe UI",system-ui,sans-serif;background:#f3f6fa;color:#172b4d}
nav{display:flex;gap:1.2rem;flex-wrap:wrap;align-items:center;background:#172b4d;padding:.8rem 1rem}
nav a{color:#fff}main{max-width:1000px;margin:auto;padding:1rem}
.defile{overflow-x:auto}table{width:100%;border-collapse:collapse;background:#fff}
th,td{border:1px solid #c9d4e3;padding:.5rem;text-align:left;vertical-align:top}
form.ajout{display:flex;flex-wrap:wrap;gap:.6rem;margin-bottom:1rem}
input,select,button{font:inherit;padding:.35rem}
.paye{background:#dcf3e3}.partiel{background:#fff0c2}.impaye{background:#fbdcda}
</style>
</head>
<body>
#auth
<!--nav><a href="/">Qui a payé ?</a><a href="/paiements">Paiements</a><a href="/locataires">Locataires</a><a href="/appartements">Appartements</a>
<form method="post" action="/logout">@csrf<button>Se déconnecter</button></form></nav-->
#endauth
<nav><a href="/">Qui a payé ?</a><a href="/paiements">Paiements</a><a href="/locataires">Locataires</a><a href="/appartements">Appartements</a></nav>
<main>
@if(session('ok'))<p class="paye">{{ session('ok') }}</p>@endif
@foreach($errors->all() as $e)<p class="impaye">{{ $e }}</p>@endforeach
@yield('contenu')
</main>
</body>
</html>
