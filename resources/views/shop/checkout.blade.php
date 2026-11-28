@extends('shop.layout')
@section('title', 'Checkout · NanoDeploi Shop')

@section('content')
<h1>Checkout</h1>
<div class="panel">
    @foreach ($lines as $line)
        <div class="line"><span class="grow">{{ $line['quantity'] }} × {{ $line['product']->name }}</span><span>{{ \App\Support\Cart::money($line['line_cents']) }}</span></div>
    @endforeach
    <div class="line total"><span class="grow">Total</span><strong>{{ \App\Support\Cart::money($total) }}</strong></div>
</div>
<form method="post" action="{{ route('checkout.place') }}" class="panel form">
    @csrf
    <label for="first_name">Your first name</label>
    <input id="first_name" name="first_name" maxlength="40" required value="{{ old('first_name') }}" placeholder="Ada">
    @error('first_name')<p class="error">{{ $message }}</p>@enderror
    <p class="muted small">This is a demo: no payment, no address, nothing shipped. Only your first name is kept, to show on the receipt.</p>
    <button class="btn btn-lg">Place demo order</button>
</form>
@endsection
