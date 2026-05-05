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


<form method="POST" action="{{ route('store.file') }}" class="space-y-4">
    @csrf

    <input type="text" name="name" placeholder="titre"
        class="w-full border p-3 rounded focus:ring-2 focus:ring-blue-400">

    <textarea name="description" placeholder="Decrivez le fichier a partager"
        class="w-full border p-3 rounded focus:ring-2 focus:ring-blue-400">
    </textarea>

    <input type="file" name="file" placeholder="Choisir un fichier"
        class="w-full border p-3 rounded focus:ring-2 focus:ring-blue-400">

    <button class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
        Partager
    </button>
</form>

@endsection