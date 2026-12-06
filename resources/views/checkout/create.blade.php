@extends('layouts.app')

@section('title', 'Checkout – Nook & Kiln')

@section('content')
    <h1>Checkout</h1>

    @if ($errors->has('cart'))
        <p class="flash bad">{{ $errors->first('cart') }}</p>
    @endif

    <div class="checkout">
        <form method="post" action="{{ route('checkout.store') }}" class="form">
            @csrf

            <label>Full name
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required>
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <label>Street address
                <input type="text" name="address" value="{{ old('address') }}" required>
                @error('address') <span class="field-error">{{ $message }}</span> @enderror
            </label>

            <div class="two-col">
                <label>City
                    <input type="text" name="city" value="{{ old('city') }}" required>
                    @error('city') <span class="field-error">{{ $message }}</span> @enderror
                </label>

                <label>Postcode
                    <input type="text" name="postcode" value="{{ old('postcode') }}" required>
                    @error('postcode') <span class="field-error">{{ $message }}</span> @enderror
                </label>
            </div>

            <p class="note">Payment is taken on delivery, so there are no card details to enter.</p>

            <button type="submit" class="btn">Place order</button>
        </form>

        <aside class="summary">
            <h2>Order summary</h2>
            <ul>
                @foreach ($lines as $line)
                    <li>
                        <span>{{ $line['quantity'] }} &times; {{ $line['product']->name }}</span>
                        <span>@money($line['total_cents'])</span>
                    </li>
                @endforeach
            </ul>
            <p class="summary-total">Total <strong>@money($total)</strong></p>
        </aside>
    </div>
@endsection
