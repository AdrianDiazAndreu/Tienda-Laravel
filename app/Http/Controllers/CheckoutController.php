<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    public function index()
    {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'El carrito está vacío.');
        }

        $total = array_sum(array_map(fn ($i) => $i['price'] * $i['quantity'], $cart));

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'El carrito está vacío.');
            dd($cart);
        }

        $request->validate([
            'shipping_address' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
        ]);

        DB::beginTransaction();

        try {
            // Verificación de stock
            foreach ($cart as $id => $item) {
                $product = Product::lockForUpdate()->find($id);

                if (! $product || $product->stock < $item['quantity']) {
                    DB::rollBack();

                    return redirect()->route('cart.index')
                        ->with('error', "Stock insuficiente para {$item['name']}.");
                }
            }

            // Calcular total
            $total = array_sum(array_map(fn ($i) => $i['price'] * $i['quantity'], $cart));

            // Crear la orden en la BD
            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'status' => 'pending',
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
            ]);

            // Guardar items
            foreach ($cart as $id => $item) {
                $product = Product::find($id);

                $order->items()->create([
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            DB::commit();

            // Crear sesión de Stripe ----------------------------------
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $lineItems = [];
            foreach ($cart as $productId => $item) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => $item['name'],
                        ],
                        'unit_amount' => intval($item['price'] * 100), // en céntimos
                    ],
                    'quantity' => $item['quantity'],
                ];
            }

            $checkoutSession = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',

                // URLs de retorno
                'success_url' => route('stripe.success', $order->id),
                'cancel_url' => route('stripe.cancel', $order->id),

                // Para vincular la orden
                'metadata' => [
                    'order_id' => $order->id,
                ],
            ]);

            // Limpiar carrito
            session()->forget('cart');

            return redirect($checkoutSession->url);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }
}
