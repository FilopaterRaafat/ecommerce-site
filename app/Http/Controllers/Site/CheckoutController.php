<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Pest\Arch\Support\UserDefinedFunctions;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'your cart is empty');
        }
        $totalPrice = 0;
        foreach ($cartItems as $item) {
            $totalPrice += $item->product->price * $item->quantity;
        }
        return view('site.checkout', compact('cartItems', 'totalPrice'));
    }
    public function store(request $request)
    {
        $vaidated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
        ]);

        $user = auth()->user();
        $order = DB::transaction(function () use ($user, $vaidated) {
            $cartItems = $user->cartItems()->with('product')->lockForUpdate()->get();

            if ($cartItems->isEmpty()) {
                return null;
            }
            $totalPrice = 0;
            foreach ($cartItems as $item) {
                $totalPrice += $item->product->price * $item->quantity;
            }
            $order = $user->orders()->create([
                'customer_name' => $vaidated['customer_name'],
                'customer_phone' => $vaidated['customer_phone'],
                'shipping_address' => $vaidated['shipping_address'],
                'total' => $totalPrice,
                'status' => 'pending',
            ]);
            foreach ($cartItems as $item) {
                if ($item->product) {
                    $order->orderItems()->create([
                        'product_name' => $item->product->title,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price
                    ]);
                }
            }
            // $user->cartItems()->delete();
            return $order;
        });
        return app(StripePaymentService::class)->createCheckoutSession($order);
    }
    public function success()
    {
        return redirect()->route('home')->with('success', 'order placed successfully');
    }
    public function cancel()
    {
        return redirect()->route('home')->with('error', 'order cancelled');
    }
}
