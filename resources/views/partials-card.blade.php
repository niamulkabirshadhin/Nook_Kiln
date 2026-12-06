<article class="card">
    <a href="{{ route('product', $product) }}" class="thumb" style="background-color: {{ $product->color }}">
        <span>{{ mb_substr($product->name, 0, 1) }}</span>
        @unless ($product->inStock())
            <em class="badge">Sold out</em>
        @endunless
    </a>
    <div class="card-body">
        <h3><a href="{{ route('product', $product) }}">{{ $product->name }}</a></h3>
        <p class="price">@money($product->price_cents)</p>
    </div>
</article>
