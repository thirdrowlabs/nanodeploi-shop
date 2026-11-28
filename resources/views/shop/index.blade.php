@extends('shop.layout')

@section('content')
<section class="hero">
    <p class="eyebrow">Deployed from one chat message</p>
    <h1>Merch for people who <span>ship.</span></h1>
    <p class="lead">This whole store went from a GitHub repo to its own server, domain and HTTPS by asking Claude. Have a look around.</p>
</section>

<section class="grid">
    @foreach ($products as $product)
        <article class="card">
            <a href="{{ route('product', $product) }}" class="art" style="--c: {{ $product->color }}"><span>{{ $product->emoji }}</span></a>
            <div class="card-body">
                <h2><a href="{{ route('product', $product) }}">{{ $product->name }}</a></h2>
                <p class="muted">{{ $product->tagline }}</p>
                <div class="row">
                    <strong>{{ $product->price() }}</strong>
                    <form method="post" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <button class="btn">Add to cart</button>
                    </form>
                </div>
            </div>
        </article>
    @endforeach
</section>
@endsection
