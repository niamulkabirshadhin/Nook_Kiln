@extends('layouts.app')

@section('title', 'Nook & Kiln – handmade ceramics')

@section('content')
    <section class="hero">
        <h1>Mugs, bowls and vases, thrown in small batches.</h1>
        <p>Everything here is made in our studio and glazed by hand, so no two pieces match exactly.</p>
        <a href="{{ route('shop') }}" class="btn">Browse the shop</a>
    </section>

    <section>
        <h2>Customer favourites</h2>
        <div class="grid">
            @foreach ($featured as $product)
                @include('partials-card', ['product' => $product])
            @endforeach
        </div>
    </section>

    <section>
        <h2>Shop by type</h2>
        <div class="cat-links">
            @foreach ($categories as $category)
                <a href="{{ route('shop', ['category' => $category->slug]) }}">
                    <strong>{{ $category->name }}</strong>
                    <small>{{ $category->products_count }} pieces</small>
                </a>
            @endforeach
        </div>
    </section>
@endsection
