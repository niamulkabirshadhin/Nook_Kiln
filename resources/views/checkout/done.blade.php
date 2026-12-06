@extends('layouts.app')

@section('title', 'Order placed – Nook & Kiln')

@section('content')
    <h1>Thanks, {{ $order->name }}!</h1>
    <p>Your order <strong>#{{ $order->id }}</strong> is in. We will email a confirmation to {{ $order->email }} once it ships.</p>

    <table class="cart-table">
        <thead>
            <tr><th>Item</th><th>Qty</th><th>Total</th></tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>@money($item->price_cents * $item->quantity)</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="cart-total">Order total: <strong>@money($order->total_cents)</strong></p>

    <p>Shipping to: {{ $order->address }}, {{ $order->city }} {{ $order->postcode }}</p>
    <p><a href="{{ route('shop') }}" class="btn">Keep shopping</a></p>
@endsection
