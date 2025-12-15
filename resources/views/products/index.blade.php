@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 flex gap-6">
    <!-- Sidebar Categorías -->
    <aside class="w-1/4 hidden md:block">
        <h3 class="text-lg font-bold mb-4">Categories</h3>
        <ul class="space-y-2">
            @foreach($categories as $cat)
                <li>
                    <a href="{{ route('products.category', $cat->slug) }}" 
                       class="text-gray-600 hover:text-blue-600 {{ isset($category) && $category->id == $cat->id ? 'font-bold text-blue-600' : '' }}">
                       {{ $cat->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </aside>

    <!-- Grid de Productos -->
    <section class="flex-1">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">
                {{ isset($category) ? $category->name : 'Todos los productos' }}
            </h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <a href="{{ route('products.show', $product->id) }}">
                    <div class="shadow-sm hover:shadow-md transition bg-white cursor-pointer">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-48 object-contain p-4">
                        <div class="px-4 py-3">
                            <h3 class="text-sm font-semibold text-gray-800">{{ $product->name }}</h3>

                            @if($product->discount > 0)
                                <p class="text-red-600 font-bold">
                                    €{{ number_format($product->final_price, 2) }}
                                    <span class="line-through text-gray-500 ml-2">€{{ number_format($product->price, 2) }}</span>
                                </p>
                            @else
                                <p class="text-lg font-bold text-gray-900">€{{ number_format($product->price, 2) }}</p>
                            @endif

                            <p class="text-sm mt-1 {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $product->stock > 0 ? 'In stock' : 'Out of stock' }}
                            </p>
                        </div>
                    </div>
                </a>
            @empty
                <p>No hay productos en esta categoría.</p>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </section>
</div>
@endsection
