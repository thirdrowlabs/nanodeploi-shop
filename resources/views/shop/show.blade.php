@extends('shop.layout')
@section('title', $product->name.' · NanoDeploi Shop')

@section('content')
<a href="{{ route('home') }}" class="back">← All products</a>
<section class="detail">
    <div class="art big" style="--c: {{ $product->color }}"><span>{{ $product->emoji }}</span></div>
    <div>
        <h1>{{ $product->name }}</h1>
        <p class="lead">{{ $product->tagline }}</p>
        <p>{{ $product->description }}</p>
        <p class="price">{{ $product->price() }}</p>
        <form method="post" action="{{ route('cart.add', $product) }}">
            @csrf
            <button class="btn btn-lg">Add to cart</button>
        </form>
    </div>
</section>
@endsection
