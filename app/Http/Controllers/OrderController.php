<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // checkout page
    public function checkout()
    {
        $cart = session('cart', []);
        if (!$cart) return redirect()->route('cart');

        $items = [];
        $total = 0;
        foreach ($cart as $sizeId => $qty) {
            $size = ProductSize::with('product')->find($sizeId);
            if ($size) {
                $line = $size->product->price * $qty;
                $items[] = ['size' => $size, 'qty' => $qty, 'line' => $line];
                $total += $line;
            }
        }

        return view('student.checkout', compact('items', 'total'));
    }

    // "Place order" button
    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (!$cart) return redirect()->route('cart');

        $request->validate([
            'payment_method' => 'required|in:GCash,Cash on Pickup',
            'gcash_ref'      => 'required_if:payment_method,GCash|nullable|string|max:50',
        ]);

        try {
            DB::transaction(function () use ($cart, $request) {
                $total = 0;
                $rows  = [];

                foreach ($cart as $sizeId => $qty) {
                    // lock the row and re-check the stock
                    $size = ProductSize::with('product')->lockForUpdate()->find($sizeId);

                    if (!$size || $size->stock < $qty) {
                        throw new \RuntimeException('Not enough stock for ' . ($size?->product?->name ?? 'an item') . '.');
                    }

                    $total += $size->product->price * $qty;
                    $rows[] = [$size, $qty];
                }

                $order = Order::create([
                    'user_id'        => $request->user()->id,
                    'total'          => $total,
                    'payment_method' => $request->payment_method,
                    'gcash_ref'      => $request->payment_method == 'GCash' ? $request->gcash_ref : null,
                ]);

                $order->update([
                    'order_code' => 'ORD-' . date('Y') . '-' . str_pad($order->id, 3, '0', STR_PAD_LEFT),
                ]);

                foreach ($rows as [$size, $qty]) {
                    OrderItem::create([
                        'order_id'        => $order->id,
                        'product_size_id' => $size->id,
                        'quantity'        => $qty,
                        'unit_price'      => $size->product->price,    // saved so old orders keep their price
                    ]);
                    $size->decrement('stock', $qty);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['stock' => $e->getMessage()]);   // nothing was saved
        }

        session()->forget('cart');
        return redirect()->route('orders')->with('placed', true);
    }

    // My orders page
    public function index(Request $request)
    {
        $orders = Order::with('items.productSize.product')
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->get();

        return view('student.orders', compact('orders'));
    }

    // Generate a printable invoice for an order owned by the signed-in student.
    public function invoice(Request $request, $order)
    {
        $order = Order::with(['user.college', 'items.productSize.product'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($order);

        return view('student.invoice', compact('order'));
    }
}
