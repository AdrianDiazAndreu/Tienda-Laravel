<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title', 'Panel Admin')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
  <div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow p-4 hidden md:block">
      <a href="" class="text-xl font-bold block mb-6">Admin</a>
      <nav class="space-y-2">
        <a href="" class="block px-3 py-2 rounded hover:bg-gray-100">Dashboard</a>
      </nav>
    </aside>

    <!-- Contenido -->
    <div class="flex-1 p-6">
      <header class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">@yield('title', 'Panel de administración')</h1>
        <div>
          <a href="{{ route('landing') }}" class="text-sm text-gray-600 mr-4">Ir a la web</a>
          <form method="POST" action="" class="inline">
            @csrf
            {{-- <button type="submit" class="text-sm text-red-600">Cerrar sesión</button> --}}
          </form>
        </div>
      </header>

      @if(session('success'))
        <div class="mb-4 p-3 bg-green-50 text-green-700 border border-green-100 rounded">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="mb-4 p-3 bg-red-50 text-red-700 border border-red-100 rounded">{{ session('error') }}</div>
      @endif

      @yield('content')
    </div>
  </div>
</body>
</html>
