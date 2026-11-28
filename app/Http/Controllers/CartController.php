<?php

namespace App\Http\Controllers;

use App\Models\ProductSize;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // show the cart
    public function index()
    {
        $items = [];
        $total = 0;

        foreach (session('cart', []) as $sizeId => $qty) {
            $size = ProductSize::with('product')->find($sizeId);
            if ($size) {
                $line = $size->product->price * $qty;
                $items[] = ['size' => $size, 'qty' => $qty, 'line' => $line];
                $total += $line;
            }
        }

        return view('student.cart', compact('items', 'total'));
    }

    // "Add to cart" button on the product page
    public function add(Request $request)
    {
        $data = $request->validate([
            'size' => 'required|exists:product_sizes,id',
            'qty'  => 'required|integer|min:1|max:20',
        ]);

        $cart = session('cart', []);                          // [size id => quantity]
        $cart[$data['size']] = ($cart[$data['size']] ?? 0) + $data['qty'];
        session(['cart' => $cart]);

        return redirect()->route('cart');
    }

    // "Remove" button
    public function remove(Request $request)
    {
        $cart = session('cart', []);
        unset($cart[$request->size]);
        session(['cart' => $cart]);

        return redirect()->route('cart');
    }
}