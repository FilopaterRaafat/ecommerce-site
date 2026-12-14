<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\product;
use App\Models\User;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = [];
        $totalPrice = 0;
        $user = auth()->user();

        if ($user) {
            // تم تمرير الـ user بشكل صحيح هنا
            $this->getUserCart($user, $cartItems, $totalPrice);
        } else {
            $this->getGuestCart($cartItems, $totalPrice);
        }

        return view('site.cart.index', compact('cartItems', 'totalPrice'));
    }

    private function getUserCart(User $user, &$cartItems, &$totalPrice)
    {
        $cart = $user->cartItems()->with('product')->get();

        // استخدام isNotEmpty() لأنها Collection
        if ($cart->isNotEmpty()) {
            foreach ($cart as $item) {
                if ($item->product) {
                    $subTotal = $item->product->price * $item->quantity;
                    $totalPrice += $subTotal;
                    $cartItems[] = [
                        'product' => $item->product,
                        'quantity' => $item->quantity,
                        'subTotal' => $subTotal
                    ];
                }
            }
        }
    }

    private function getGuestCart(&$cartItems, &$totalPrice)
    {
        // جلب سلة الزائر من الـ Session
        $cart = session()->get('cart', []);

        if (!empty($cart)) {
            $productIds = array_keys($cart);
            $products = product::whereIn('id', $productIds)->get();
            foreach ($products as $product) {
                $subTotal = $product->price * $cart[$product->id];
                $totalPrice += $subTotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $cart[$product->id],
                    'subTotal' => $subTotal
                ];
            }
        }
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => "required|integer|exists:products,id",
            'quantity' => "required|integer|min:1"
        ]);

        $product = product::findOrFail($validated['product_id']);
        $user = auth()->user();

        if ($user) {
            $cartItem = $user->cartItems()->where('product_id', $validated['product_id'])->first();
            $currentQty = $cartItem ? $cartItem->quantity : 0;
            $newQty = $currentQty + $validated['quantity'];

            if ($newQty > $product->stock) {
                return redirect()->back()->with('error', 'stock limit exceeded');
            }

            if ($cartItem) {
                $cartItem->update(['quantity' => $newQty]);
            } else {
                $user->cartItems()->create([
                    'product_id' => $product->id,
                    'quantity' => $newQty
                ]);
            }
        } else {
            $cart = session()->get('cart', []);
            $currentQty = $cart[$product->id] ?? 0;
            $newQty = $currentQty + $validated['quantity'];

            if ($newQty > $product->stock) {
                return redirect()->back()->with('error', 'stock limit exceeded');
            }

            $cart[$product->id] = $newQty;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'product added to cart');
    }

    public function remove(product $product)
    {
        $user = auth()->user();

        if ($user) {
            $user->cartItems()->where('product_id', $product->id)->delete();
        } else {
            $cart = session()->get('cart', []);
            if (isset($cart[$product->id])) {
                unset($cart[$product->id]);
                session()->put('cart', $cart);
            }
        }

        return redirect()->route('cart.index')->with('success', "product removed from cart");
    }

    public function clear()
    {
        $user = auth()->user();

        if ($user) {
            $user->cartItems()->delete();
        } else {
            session()->forget('cart');
        }

        return redirect()->route('cart.index')->with('success', "all products removed from cart");
    }
    public function update(Request $request, product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // التحقق من المخزون المتاح للمنتج
        if ($validated['quantity'] > $product->stock) {
            return redirect()->back()->with('error', 'stock limit exceeded');
        }

        $user = auth()->user();

        if ($user) {
            // تحديث الكمية للمستخدم المسجل في قاعدة البيانات
            $cartItem = $user->cartItems()->where('product_id', $product->id)->first();

            if ($cartItem) {
                $cartItem->update(['quantity' => $validated['quantity']]);
            }
        } else {
            // تحديث الكمية للزائر في الـ Session
            $cart = session()->get('cart', []);

            if (isset($cart[$product->id])) {
                $cart[$product->id] = $validated['quantity'];
                session()->put('cart', $cart);
            }
        }

        return redirect()->route('cart.index')->with('success', 'cart updated successfully');
    }
}
