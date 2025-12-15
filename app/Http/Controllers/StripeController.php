<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Webhook;
use App\Models\Order;

class StripeController extends Controller
{
    public function success(Order $order)
    {
        if ($order->status === 'paid') {
            return view('orders.show', compact('order'));
        }

        return redirect()->route('orders.show', $order->id)
            ->with('warning', 'Pago recibido, procesándose...');
    }

    public function cancel(Order $order)
    {
        return redirect()->route('orders.show', $order->id)
            ->with('error', 'El pago fue cancelado.');
    }

    public function webhook(Request $request)
    {
        $payload = @file_get_contents('php://input');
        $sigHeader = $_SERVER['HTTP_STRIPE_SIGNATURE'];
        $secret = env('STRIPE_WEBHOOK_SECRET');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Exception $e) {
            return response('Invalid signature', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $orderId = $event->data->object->metadata->order_id;

            $order = Order::find($orderId);
            if ($order) {
                $order->update([
                    'status' => 'paid'
                ]);

                // reducir stock — ya lo hicimos antes, no repetir
            }
        }

        return response('Webhook processed', 200);
    }
}
