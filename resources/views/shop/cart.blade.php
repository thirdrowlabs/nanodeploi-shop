@extends('shop.layout')
@section('title', 'Your cart · NanoDeploi Shop')

@section('content')
<h1>Your cart</h1>
@if ($lines->isEmpty())
    <p class="muted">Nothing here yet. <a href="{{ route('home') }}">Pick something</a>.</p>
@else
    <div class="panel">
        @foreach ($lines as $line)
            <div class="line">
                <span class="mini" style="--c: {{ $line['product']->color }}">{{ $line['product']->emoji }}</span>
                <a href="{{ route('product', $line['product']) }}" class="grow">{{ $line['product']->name }}</a>
                <form method="post" action="{{ route('cart.update', $line['product']) }}" class="qty">
                    @csrf @method('patch')
                    <input type="number" name="quantity" min="0" max="10" value="{{ $line['quantity'] }}" aria-label="Quantity">
                    <button class="btn btn-ghost">Update</button>
                </form>
                <strong>{{ \App\Support\Cart::money($line['line_cents']) }}</strong>
            </div>
        @endforeach
        <div class="line total"><span class="grow">Total</span><strong>{{ \App\Support\Cart::money($total) }}</strong></div>
    </div>
    <a href="{{ route('checkout') }}" class="btn btn-lg">Checkout</a>
@endif
@endsection
