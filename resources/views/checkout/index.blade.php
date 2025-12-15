@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-6">Finalizar compra</h1>

    @if(session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 text-red-600">{{ session('error') }}</div>
    @endif

    <div class="bg-white shadow rounded p-6">
        <h2 class="text-lg font-semibold mb-4">Tu pedido</h2>

        <table class="w-full mb-6 border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left">Producto</th>
                    <th class="p-2">Cantidad</th>
                    <th class="p-2">Precio</th>
                    <th class="p-2">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $item)
                <tr class="border-t">
                    <td class="p-2">{{ $item['name'] }}</td>
                    <td class="p-2 text-center">{{ $item['quantity'] }}</td>
                    <td class="p-2 text-center">€{{ number_format($item['price'], 2) }}</td>
                    <td class="p-2 text-center">€{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-right text-lg font-bold">
            Total: €{{ number_format($total, 2) }}
        </div>
    </div>

    <form action="{{ route('checkout.store') }}" method="POST" class="mt-6 space-y-4">
        @csrf

        <h2 class="text-lg font-semibold">Datos de envío</h2>
        <div>
            <label class="block font-medium">Dirección</label>
            <input type="text" name="shipping_address" required class="w-full border rounded px-3 py-2">
        </div>

        <div>
            <label class="block font-medium">Teléfono</label>
            <input type="text" name="phone" class="w-full border rounded px-3 py-2">
        </div>

        <h2 class="text-lg font-semibold mt-6">Método de pago</h2>
        <div class="flex items-center gap-4">
            <input type="radio" name="payment_method" value="card" id="card" checked>
            <label for="card">Tarjeta de crédito/débito</label>
        </div>
        <div class="flex items-center gap-4">
            <input type="radio" name="payment_method" value="paypal" id="paypal">
            <label for="paypal">PayPal</label>
        </div>

        <!-- Simulación datos de tarjeta -->
        <div id="card-fields" class="mt-4">
            <label class="block">Número de tarjeta</label>
            <input type="text" name="card_number" placeholder="4242 4242 4242 4242" class="w-full border rounded px-3 py-2">

            <div class="grid grid-cols-2 gap-4 mt-2">
                <div>
                    <label>Expira</label>
                    <input type="text" name="card_exp" placeholder="12/28" class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <label>CVC</label>
                    <input type="text" name="card_cvc" placeholder="123" class="w-full border rounded px-3 py-2">
                </div>
            </div>
        </div>

        <button type="submit" class="mt-6 w-full bg-green-600 text-white py-3 rounded hover:bg-green-700">
            Pagar y finalizar pedido
        </button>
    </form>
</div>

<script>
    // Mostrar/ocultar campos según el método de pago
    document.querySelectorAll('input[name="payment_method"]').forEach(el => {
        el.addEventListener('change', e => {
            if (e.target.value === 'card') {
                document.getElementById('card-fields').style.display = 'block';
            } else {
                document.getElementById('card-fields').style.display = 'none';
            }
        });
    });
</script>
@endsection
