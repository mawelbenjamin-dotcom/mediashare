@extends('layouts.app') {{-- On hérite du Master Layout --}}
@section('titre', 'Accueil')
@section('contenu')
<h1 class="text-2xl font-bold mb-4">
Partagez vos fichiers en toute sécurité
</h1>
<p class="text-gray-600">
Bienvenue sur MediaShare, la plateforme collaborative.
</p>
<a href="/upload" class="mt-6 inline-block bg-blue-600 text-white px-5 py-2
rounded">
Commencer maintenant
</a>
@endsection
