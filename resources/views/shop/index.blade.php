@extends('layouts.app')

@section('title', ($activeCategory ? $activeCategory->name.' – ' : '').'Shop – Nook & Kiln')

@section('content')
    <h1>{{ $activeCategory?->name ?? 'All pieces' }}</h1>

    <form method="get" action="{{ route('shop') }}" class="filters">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search">

        <select name="category">
            <option value="">All types</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected($activeCategory?->id === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="sort">
            <option value="newest" @selected($sort === 'newest')>Newest</option>
            <option value="price_asc" @selected($sort === 'price_asc')>Price: low to high</option>
            <option value="price_desc" @selected($sort === 'price_desc')>Price: high to low</option>
            <option value="name" @selected($sort === 'name')>Name</option>
        </select>

        <button type="submit" class="btn small">Apply</button>
    </form>

    @if ($products->isEmpty())
        <p class="empty">Nothing matched that search. Try fewer words or clear the filters.</p>
    @else
        <div class="grid">
            @foreach ($products as $product)
                @include('partials-card', ['product' => $product])
            @endforeach
        </div>

        {{ $products->links() }}
    @endif
@endsection
