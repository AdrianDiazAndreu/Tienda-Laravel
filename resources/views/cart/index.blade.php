@extends('layouts.app')

@section('content')

<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">🛒 Carrito de Compras</h1>

    @if(count($cart) > 0)
        <div class="mb-[10.4rem]">
            <table class="w-full border">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-2">Producto</th>
                        <th class="p-2">Precio</th>
                        <th class="p-2">Cantidad</th>
                        <th class="p-2">Subtotal</th>
                        <th class="p-2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                    <tr class="border-b">
                        <td class="p-2 flex items-center gap-2">
                            <img src="{{ $item['image'] }}" class="w-16 h-16 object-cover">
                            {{ $item['name'] }}
                        </td>
                        <td class="p-2">{{ $item['price'] }} €</td>
                        <td class="p-2">
                            <form action="{{ route('cart.update', $id) }}" method="POST">
                                @csrf
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-16 border">
                                <button type="submit" class="bg-blue-500 text-white px-2 py-1 ml-2 rounded">Actualizar</button>
                            </form>
                        </td>
                        <td class="p-2">{{ $item['price'] * $item['quantity'] }} €</td>
                        <td class="p-2">
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 flex justify-between items-center">
                <h2 class="text-xl font-bold">Total: {{ $total }} €</h2>
                <div class="flex gap-2">
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-gray-500 text-white px-4 py-2 rounded">Vaciar carrito</button>
                    </form>
                    <a href="{{ route('checkout.index') }}" class="bg-green-500 text-white px-4 py-2 rounded">Finalizar compra</a>
                </div>
            </div>
        </div>
    @else
        <p class="text-gray-600 mb-[20rem]">Tu carrito está vacío.</p>
    @endif
</div>
@endsection
