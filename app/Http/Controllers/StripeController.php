<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StockMovement;
use App\Models\Product;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeController extends Controller
{
    public function checkout(Order $order)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $lineItems = [];
        foreach($order->items as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'eur',
                    'product_data' => [
                        'name' => $item->product->name,
                    ],
                    'unit_amount' => intval($item->price * 100 / 11), // MAD to EUR approx
                ],
                'quantity' => $item->quantity,
            ];
        }

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items'           => $lineItems,
            'mode'                 => 'payment',
            'success_url'          => route('stripe.success', $order) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'           => route('stripe.cancel', $order),
        ]);

        return redirect($session->url);
    }

    public function success(Request $request, Order $order)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::retrieve($request->session_id);

        if($session->payment_status === 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'status'         => 'confirmée',
            ]);
        }

        return redirect()->route('order.confirmation', $order)
            ->with('success', 'Paiement effectué avec succès !');
    }

    public function cancel(Order $order)
    {
        return redirect()->route('order.confirmation', $order)
            ->with('error', 'Paiement annulé.');
    }
}