<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <!-- Font Awesome CDN -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
        <script src="//unpkg.com/alpinejs" defer></script>


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-gray-800">
    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <!-- Barra superior -->
        <div class="bg-blue-600 flex justify-around items-center p-1 text-sm">
            <div class="hidden md:block">
                <a href="/" class="text-white opacity-60 mr-5">Sobre Nosotros</a>
                <a href="/" class="text-white opacity-60 mr-5">Atención al cliente</a>
                <a href="/" class="text-white opacity-60 mr-5">FAQ</a>
                <a href="/" class="text-white opacity-60 mr-5">Noticias</a>
            </div>
            <div>
                <i class="opacity-60 text-white mr-3 text-lg fa-brands fa-youtube"></i>
                <i class="opacity-60 text-white mr-3 text-lg fa-brands fa-facebook"></i>
                <i class="opacity-60 text-white mr-3 text-lg fa-brands fa-instagram"></i>
                <i class="opacity-60 text-white text-lg fa-brands fa-pinterest"></i>
            </div>
        </div>

        <!-- Logo + buscador + cuenta -->
        <div class="bg-black flex justify-evenly items-center p-5 h-36">
            <!-- Botón hamburguesa en móvil -->
            <button id="menu-btn" class="md:hidden text-3xl text-gray-100">
                <i class="fa-solid fa-bars"></i>
            </button>

            <!-- Logo -->
            <div class="ml-14 relative left-5">
                <a href="{{ route('landing') }}"><img src={{ asset('imgs/lm-logo.png') }} alt="imagen" class="h-22"/></a>
                
            </div>

            <!-- Buscador, esto más tarde sera un formulario --> 
            <div class="hidden md:flex bg-cyan- w-1/2 items-center justify-center p-2 px-0">
                <input type="text" placeholder="Buscar..." class="w-1/2 p-2 border-0">
                <i class="fa-solid fa-magnifying-glass bg-white p-3"></i>
            </div>

            <!-- Cuenta / Carrito -->
            <div class="mr-5 relative right-16">
                <ul class="flex space-x-4 text-gray-100 text-sm items-center">
                    <div x-data="{ open: false }" class="relative inline-block text-left">
                        <!-- Botón Cuenta -->
                        @guest
                                <a href={{ route('login') }}>Login</a>
                        @endguest
                        @if (Auth::user())
                            <button 
                                @click="open = !open" 
                                class="flex items-center text-white hover:text-gray-300 focus:outline-none"
                            >
                                <i class="fas fa-user mr-1"></i>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        @endif

                        <!-- Dropdown -->
                        <div 
                            x-show="open" 
                            @click.away="open = false"
                            x-transition
                            class="absolute right-0 mt-2 w-40 bg-white rounded-md shadow-lg py-2 z-50"
                        >
                            @if (Auth::user())
                                @if (Auth::user()->is_admin == True)    
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        Admin. Panel
                                    </a>
                                @else
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Perfil
                                    </a>
                                @endif
                            @endif   
                            

                            <!-- Cerrar sesión con form POST -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Cerrar sesión
                                </button>
                            </form>
                        </div>

                    </div>
                    <a href={{ route('cart.index') }} class="h"><i class="fa-solid fa-cart-shopping"></i>&nbsp;&nbsp;Carrito</a>

                </ul>
            </div>
        </div>

        <!-- Menú categorías (solo escritorio) -->
        <div class="hidden md:flex bg-gray-100 h-[4.5rem]  justify-center items-center">
            @foreach ($categories as $category)
                <a href="{{ route('products.category', $category->slug) }}" class="text-black w-32 h-full flex items-center justify-center text-sm hover:bg-blue-600 hover:text-white transition-colors duration-100">
                    {{ $category->name }}
                </a>
            @endforeach
            
        </div>
    </nav>

    <!-- Sidebar para móvil -->
    <div id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-white shadow-lg transform -translate-x-full transition-transform duration-300 z-50">
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-lg font-semibold">Menú</h2>
            <button id="close-btn" class="text-2xl text-gray-600">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <nav class="flex flex-col p-4 space-y-4 text-gray-700">
            @foreach ($categories as $category)
                <a href="{{ route('products.category', $category->slug) }}" class="hover:text-gray-900">
                    {{ $category->name }}
                </a>
            @endforeach
        </nav>
    </div>

    <!-- Contenido dinámico -->
    <main class="container mx-auto">
        @yield('content')
    </main>

    <x-footer />

    <!-- Script Sidebar -->
    <script>
        const menuBtn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        const closeBtn = document.getElementById('close-btn');

        menuBtn.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
        });

        closeBtn.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
        });
    </script>

</body>

</html>
