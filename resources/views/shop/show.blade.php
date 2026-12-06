@extends('layouts.app')

@section('title', $product->name.' – Nook & Kiln')

@section('content')
    <p class="crumbs">
        <a href="{{ route('shop') }}">Shop</a> /
        <a href="{{ route('shop', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
    </p>

    <div class="product">
        <div class="product-image" style="background-color: {{ $product->color }}">
            <span>{{ mb_substr($product->name, 0, 1) }}</span>
        </div>

        <div class="product-info">
            <h1>{{ $product->name }}</h1>
            <p class="price big">@money($product->price_cents)</p>
            <p>{{ $product->description }}</p>

            @if ($product->inStock())
                <p class="stock">{{ $product->stock <= 5 ? 'Only '.$product->stock.' left' : 'In stock' }}</p>

                <form method="post" action="{{ route('cart.add', $product) }}" class="buy-form">
                    @csrf
                    <label for="quantity">Qty</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ min($product->stock, 10) }}">
                    <button type="submit" class="btn">Add to cart</button>
                </form>
            @else
                <p class="stock out">Sold out for now.</p>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section>
            <h2>More from {{ $product->category->name }}</h2>
            <div class="grid">
                @foreach ($related as $item)
                    @include('partials-card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif
@endsection
