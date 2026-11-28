@extends('shop.layout')
@section('title', 'Order '.$order->reference.' · NanoDeploi Shop')

@section('content')
<section class="hero">
    <p class="eyebrow">Order {{ $order->reference }}</p>
    <h1>Thanks, {{ $order->first_name }}. <span>Shipped.</span></h1>
    <p class="lead">Well, not really: this is a demo store. But it was deployed for real, by asking Claude.</p>
</section>
<div class="panel">
    @foreach ($order->items as $item)
        <div class="line"><span class="grow">{{ $item['quantity'] }} × {{ $item['name'] }}</span><span>{{ \App\Support\Cart::money($item['line_cents']) }}</span></div>
    @endforeach
    <div class="line total"><span class="grow">Total</span><strong>{{ $order->total() }}</strong></div>
</div>
<p><a href="https://nanodeploi.com/docs/ai-agents" class="btn btn-lg">Deploy your own app this way →</a></p>
@endsection
