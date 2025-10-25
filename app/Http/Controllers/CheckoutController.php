<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // ✅ Checkout page show karega
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Agar cart empty ho to redirect back
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Your cart is empty!');
        }

        return view('checkout', compact('cart', 'total'));
    }

    // ✅ Checkout process karega (for example: order save / confirmation)
    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Example: Order save karna future DB ke liye (yahan just demo)
        // In future, you can add: Order::create([...]);

        // Order complete hone ke baad cart clear kar dena
        session()->forget('cart');

        // Confirmation message ke sath success page ya message
        return redirect()->route('checkout.success')->with('success', '✅ Your order has been placed successfully! Total: Rs. ' . number_format($total));
    }

    // ✅ Success page show karna
    public function success()
    {
        return view('checkout-success');
    }
}
