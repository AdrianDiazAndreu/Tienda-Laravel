@extends("layouts.layout")

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
  <div class="p-6 bg-white rounded shadow">
    <h3 class="text-lg font-semibold">Productos</h3>
    <p class="text-sm text-gray-500 mt-2">Administrar catálogo</p>
  </div>
  <div class="p-6 bg-white rounded shadow">
    <h3 class="text-lg font-semibold">Pedidos</h3>
    <p class="text-sm text-gray-500 mt-2">Gestión de pedidos</p>
  </div>
  <div class="p-6 bg-white rounded shadow">
    <h3 class="text-lg font-semibold">Usuarios</h3>
    <p class="text-sm text-gray-500 mt-2">Control de usuarios</p>
  </div>
</div>
@endsection