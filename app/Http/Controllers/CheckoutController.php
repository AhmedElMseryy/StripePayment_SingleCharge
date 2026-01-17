<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Course;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Cashier\Checkout;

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

    #-------------------------------------------------------------NON STRIPE PRODUCTS
    public function nonStripeProducts()
    {
        $cart = Cart::session()->first();
        $amount = $cart->courses->sum('price');

        $sessionOptions = [
            'success_url' => route('home', ['message' => 'Payment successful!']),
            'cancel_url' => route('home', ['message' => 'Payment Cancelled!']),

            // 'allow_promotion_codes' => true,
        ];

        return Auth::user()->checkoutCharge($amount, 'courses bundles', 1, $sessionOptions);
    }

    #-------------------------------------------------------------LINE ITEMS
    public function lineItems()
    {
        $cart = Cart::session()->first();

        $courses = $cart->courses()->get()->map(function ($course) {
            return [
                'price_data' => [
                    'currency' => env('CASHIER_CURRENCY', 'usd'),
                    'product_data' => [
                        'name' => $course->name,
                    ],
                    'unit_amount' => $course->price,
                ],
                'quantity' => 1,
                // 'adjustable_quantity' => [
                //     'enabled' => true,
                //     'minimum' => 1,
                //     'maximum' => 10,
                // ],
            ];
        })->toArray();

        $sessionOptions = [
            'success_url' => route('home', ['message' => 'Payment successful!']),
            'cancel_url' => route('home', ['message' => 'Payment Cancelled!']),
            'line_items' => $courses
        ];

        return Auth::user()->checkout([], $sessionOptions);
    }

    #-------------------------------------------------------------GUEST
    public function guest()
    {
        $cart = Cart::session()->first();

        $courses = $cart->courses()->get()->map(function ($course) {
            return [
                'price_data' => [
                    'currency' => env('CASHIER_CURRENCY', 'usd'),
                    'product_data' => [
                        'name' => $course->name,
                    ],
                    'unit_amount' => $course->price,
                ],
                'quantity' => 1,
                // 'adjustable_quantity' => [
                //     'enabled' => true,
                //     'minimum' => 1,
                //     'maximum' => 10,
                // ],
            ];
        })->toArray();

        $sessionOptions = [
            'success_url' => route('home', ['message' => 'Payment successful!']),
            'cancel_url' => route('home', ['message' => 'Payment Cancelled!']),
            'line_items' => $courses
        ];

        return Checkout::guest()->create([], $sessionOptions);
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
