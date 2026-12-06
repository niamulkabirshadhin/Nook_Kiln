<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $cart = new Cart($request->session());

        if ($cart->count() === 0) {
            return redirect()->route('cart');
        }

        return view('checkout.create', [
            'lines' => $cart->lines(),
            'total' => $cart->totalCents(),
        ]);
    }

    public function store(Request $request)
    {
        $cart = new Cart($request->session());
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'address' => ['required', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:100'],
            'postcode' => ['required', 'string', 'max:20'],
        ]);

        $order = DB::transaction(function () use ($data, $lines) {
            // Make sure nobody bought the last piece while this cart was sitting around.
            foreach ($lines as $line) {
                $fresh = Product::lockForUpdate()->find($line['product']->id);

                if (! $fresh || $fresh->stock < $line['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => "Sorry, {$line['product']->name} just ran low on stock. Please update your cart.",
                    ]);
                }
            }

            $order = Order::create($data + [
                'total_cents' => (int) $lines->sum('total_cents'),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'name' => $line['product']->name,
                    'price_cents' => $line['product']->price_cents,
                    'quantity' => $line['quantity'],
                ]);

                Product::whereKey($line['product']->id)->decrement('stock', $line['quantity']);
            }

            return $order;
        });

        $cart->clear();
        $request->session()->put('last_order_id', $order->id);

        return redirect()->route('order.done', $order);
    }

    public function done(Request $request, Order $order)
    {
        // Only the browser that just placed the order can see the confirmation.
        abort_unless($request->session()->get('last_order_id') === $order->id, 404);

        return view('checkout.done', ['order' => $order->load('items')]);
    }
}
