<?php

namespace App\Http\Controllers\Site;

use App\Http\Requests\RegisterRequest;
use App\Http\Controllers\Controller;
use App\Models\product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('site.auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        auth()->login($user);
        $this->syncSessionCartToDatabase($user);

        session()->regenerateToken();
        return redirect()->route('home')->with('success', 'user registered successfully');
    }

    public function showLoginForm()
    {
        return view('site.auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return redirect()->back()->with('error', 'user not found');
        }

        auth()->login($user);
        $this->syncSessionCartToDatabase($user);

        session()->regenerateToken();
        return redirect()->route('home')->with('success', 'user login successfully');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'user logout successfully');
    }

    private function syncSessionCartToDatabase(User $user)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return;
        }

        foreach ($cart as $product_id => $quantity) {
            $product = product::find($product_id);
            if (!$product) continue;

            $cartItem = $user->cartItems()->where('product_id', $product->id)->first();
            $currentQty = $cartItem ? $cartItem->quantity : 0;
            $newQty = $currentQty + $quantity;
            $finalQty = min($newQty, $product->stock);

            $user->cartItems()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => $finalQty]
            );
        }

        session()->forget('cart');
    }
}
