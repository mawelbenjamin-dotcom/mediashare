<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="UTF-8">
    <title>MediaShare — @yield('titre')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100">
        <nav class="bg-blue-600 p-4 text-white shadow flex justify-between items-center">
            <div>
                <a href="{{ route('accueil') }}">MediaShare</a>
                <a href="{{ route('upload') }}">Partager</a>
                <a href="{{ route('propos') }}">A propos</a>
            </div>
            <div class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}">se connecter</a>
                    <a href="{{ route('register')}}">S'enregistrer</a>
                @endguest
                @auth
                   <form method="POST" action="/logout">
                @csrf
                <button class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">
                    Se deconnecter
                </button>
                    </form> 
                @endauth
               
            </div>

        </nav>
        <main class="container mx-auto mt-10 p-6 bg-white rounded shadow">
            @yield('contenu') {{-- Zone vide remplie par chaque page --}}
        </main>
        <footer class="text-center mt-10 text-gray-400 pb-6">
            &copy; 2026 MediaShare — Formation Laravel
        </footer>
    </body>
</html>
