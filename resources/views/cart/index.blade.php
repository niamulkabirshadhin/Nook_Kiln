@extends('layouts.app')

@section('title', 'Your cart – Nook & Kiln')

@section('content')
    <h1>Your cart</h1>

    @if ($lines->isEmpty())
        <p class="empty">Your cart is empty. <a href="{{ route('shop') }}">Have a look around the shop.</a></p>
    @else
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lines as $line)
                    <tr>
                        <td><a href="{{ route('product', $line['product']) }}">{{ $line['product']->name }}</a></td>
                        <td>@money($line['product']->price_cents)</td>
                        <td>
                            <form method="post" action="{{ route('cart.update', $line['product']) }}" class="qty-form">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $line['quantity'] }}" min="0" max="10">
                                <button type="submit" class="link-btn">Update</button>
                            </form>
                        </td>
                        <td>@money($line['total_cents'])</td>
                        <td>
                            <form method="post" action="{{ route('cart.remove', $line['product']) }}" data-confirm="Remove this from your cart?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-btn danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="cart-total">
            <p>Subtotal: <strong>@money($total)</strong></p>
            <a href="{{ route('checkout') }}" class="btn">Go to checkout</a>
        </div>
    @endif
@endsection
