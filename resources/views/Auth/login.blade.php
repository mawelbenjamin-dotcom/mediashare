@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
<h1 class="text-2xl font-bold mb-6">
Connexion
</h1>

@if(session('error'))
    <div class="bg-red-100 text-red-600 p-3 mb-4 rounded">
        {{ session('error') }}
    </div>
@endif

<form method="POST" action="{{ route('login.make') }}" class="space-y-4">
    @csrf

    <input type="email" name="email" placeholder="Email" class="w-full border p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">

    <input type="password" name="password" placeholder="Mot de passe"
        class="w-full border p-3 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">

    <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
        Se connecter
    </button>
</form>

<p class="mt-4 text-gray-600">
    Pas de compte ?
    <a href="{{ route('register') }}" class="text-blue-600 underline">Créer un compte</a>
</p>
@endsection