<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF TOKEN -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Minibiblioteca') }}</title>

    <!-- FUENTES -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- BOOTSTRAP / VITE -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>

<body>

    <div id="app">

        <!-- HEADER Y NAVEGACIÓN -->
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">

            <div class="container">

                <!-- LOGOTIPO -->
                <a class="navbar-brand" href="{{ route('index') }}">
                    {{ config('app.name', 'Minibiblioteca') }}
                </a>

                <!-- BOTÓN MENÚ RESPONSIVE -->
                <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent"
                        aria-expanded="false"
                        aria-label="Menú">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <!-- ELEMENTOS DEL MENÚ -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <ul class="navbar-nav ms-auto">

                        <!-- INICIO -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('index') }}">
                                Inicio
                            </a>
                        </li>

                        @auth

                            <!-- OPCIONES DEL ADMINISTRADOR -->
                            @if(auth()->user()->role === 'admin')

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.index') }}">
                                        Panel
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('autor.index') }}">
                                        Autores
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('libro.index') }}">
                                        Libros
                                    </a>
                                </li>

                            @endif

                            <!-- USUARIO AUTENTICADO -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}">
                                    {{ auth()->user()->name }}
                                </a>
                            </li>

                            <!-- CERRAR SESIÓN -->
                            <li class="nav-item">

                                <form method="POST" action="{{ route('logout') }}">

                                    @csrf

                                    <button type="submit"
                                            class="nav-link border-0 bg-transparent">
                                        Cerrar sesión
                                    </button>

                                </form>

                            </li>

                        @else

                            <!-- INICIAR SESIÓN -->
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    Iniciar sesión
                                </a>
                            </li>

                        @endauth

                    </ul>

                </div>

            </div>

        </nav>


        <!-- CONTENIDO PRINCIPAL -->
        <main class="py-4">

            <!-- MENSAJES DE ÉXITO Y ERROR -->
            <div class="container">
                @include('partials.messages')
            </div>

            <!-- CONTENIDO DE CADA PÁGINA -->
            @yield('content')

        </main>

    </div>

</body>

</html>