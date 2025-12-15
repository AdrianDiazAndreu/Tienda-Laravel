@extends('layouts.app')

@section('content')
<div class="max-w-6xl mb-14 mx-auto p-6 grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Imagen principal -->
    <div class="flex justify-center">
        <img src="{{ $product->image_url }}" 
             alt="{{ $product->name }}" 
             class="w-full max-w-md rounded-lg shadow-md">
    </div>

    <!-- Detalles del producto -->
    <div>
        <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
        <p class="text-gray-600">{{ $product->description }}</p>
        <param class="text-gray-500 mb-4">
            {{ $product->ean }}
        </p>


        <!-- Precio -->
        <div class="mb-6">
            @if ($product->discount > 0)
                <span class="text-2xl font-bold text-red-600">
                    €{{ number_format($product->price * (1 - $product->discount/100), 2) }}
                </span>
                <span class="line-through text-gray-500 ml-2">
                    €{{ number_format($product->price, 2) }}
                </span>
                
            @else
                <span class="text-2xl font-bold text-gray-800">
                    €{{ number_format($product->price, 2) }}
                </span>
            @endif
        </div>
        
        <!-- Info de stock y envío -->
        <p class="mb-2">
            <span class="font-semibold">Stock:</span>
            {{ $product->stock > 0 ? $product->stock . ' disponibles' : 'Agotado' }}
        </p>
        <p class="mb-6">
            @if ($product->free_shipping)
                🚚 <span class="text-green-600 font-semibold">Envío gratuito</span>
            @else
                🚚 <span class="text-gray-600">Coste de envío aparte</span>
            @endif
        </p>

        <!-- Botones -->
        <div class="flex space-x-4">
            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                @csrf
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Añadir al carrito
                </button>
            </form>
            <form method="POST" action="">
                @csrf
                <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Comprar ahora
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
