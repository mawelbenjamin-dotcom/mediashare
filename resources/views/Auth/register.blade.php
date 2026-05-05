@extends('layouts.app')

@section('titre', 'Inscription')

@section('contenu')
<h1 class="text-2xl font-bold mb-6">
Créer un compte
</h1>
{{-- @if(session('error'))
    <div class="bg-red-100 text-red-600 p-3 mb-4 rounded">
        {{ session('error') }}
    </div>
    
@endif --}}

@if($errors->any())
    @foreach($errors->all() as $errors)
        <div class="bg-red-100 text-red-600 p-3 mb-4 rounded">
            {{ $errors }}
        </div>
    @endforeach 

@endif


<form method="POST" action="{{ route('register.make') }}" class="space-y-4">
    @csrf

    <input type="text" name="name" placeholder="Nom"
        class="w-full border p-3 rounded focus:ring-2 focus:ring-blue-400">

    <input type="email" name="email" placeholder="Email"
        class="w-full border p-3 rounded focus:ring-2 focus:ring-blue-400">

    <input type="password" name="password" placeholder="Mot de passe"
        class="w-full border p-3 rounded focus:ring-2 focus:ring-blue-400">

    <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
        S'inscrire
    </button>
</form>
<p class="mt-4 text-gray-600">
    Avez-vous un compte ?
    <a href="{{ route('login') }}" class="text-blue-600 underline">Se connecter</a>
</p>
@endsection