<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function show(Request $request)
    {
        $cart = new Cart($request->session());

        return view('cart.index', [
            'lines' => $cart->lines(),
            'total' => $cart->totalCents(),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        if (! $product->inStock()) {
            return back()->with('error', "{$product->name} is sold out right now.");
        }

        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        (new Cart($request->session()))->add($product, $data['quantity'] ?? 1);

        return redirect()->route('cart')->with('status', "Added {$product->name} to your cart.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        (new Cart($request->session()))->set($product, $data['quantity']);

        return redirect()->route('cart');
    }

    public function remove(Request $request, Product $product)
    {
        (new Cart($request->session()))->remove($product);

        return redirect()->route('cart')->with('status', "Removed {$product->name}.");
    }
}
