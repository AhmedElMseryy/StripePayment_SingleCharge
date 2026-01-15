<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    #-------------------------------------------------------------CHECKOUT
    public function checkout()
    {
        $cart = Cart::session()->first();
        $prices = $cart->courses->pluck('stripe_price_id')->toArray();

        $sessionOptions = [
            // 'success_url' => route('home', ['message' => 'Payment successful!']),
            'success_url' => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel') . '?session_id={CHECKOUT_SESSION_ID}',

            // 'billing_address_collection' => 'required',

            // 'phone_number_collection' => [
            //     'enabled' => true,
            // ],

            'payment_method_types' => ['card'],

            'metadata' => [
                'cart_id' => $cart->id,
            ],
        ];

        return Auth::user()->checkout($prices, $sessionOptions);
    }
    #-------------------------------------------------------------ENABLE COUPONS
    public function enableCoupons()
    {
        $cart = Cart::session()->first();
        $prices = $cart->courses->pluck('stripe_price_id')->toArray();

        $sessionOptions = [
            'success_url' => route('home', ['message' => 'Payment successful!']),
            'cancel_url' => route('home', ['message' => 'Payment Cancelled!']),

            // 'allow_promotion_codes' => true,
        ];

        return Auth::user()
            ->allowPromotionCodes()
            ->checkout($prices, $sessionOptions);
    }

    #-------------------------------------------------------------SUCCESS
    public function success(Request $request)
    {
        $session = $request->user()->stripe()->checkout->sessions->retrieve($request->get('session_id'));

        if ($session->payment_status == 'paid') {
            $cart = Cart::findOrFail($session->metadata->cart_id);

            $order = Order::create([
                'user_id' => $request->user()->id,

            ]);

            $order->courses()->attach($cart->courses->pluck('id')->toArray());
            $cart->delete();

            return to_route('home', ['message' => 'Payment successful!']);
        }
    }

    #-------------------------------------------------------------CANCEL
    public function cancel(Request $request)
    {
        $session = $request->user()->stripe()->checkout->sessions->retrieve($request->get('session_id'));
    }
}
