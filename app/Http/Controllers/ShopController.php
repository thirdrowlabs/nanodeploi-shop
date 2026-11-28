<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(): View
    {
        return view('shop.index', ['products' => Product::query()->orderBy('id')->get()]);
    }

    public function show(Product $product): View
    {
        return view('shop.show', ['product' => $product]);
    }

    public function cart(): View
    {
        return view('shop.cart', ['lines' => Cart::lines(), 'total' => Cart::totalCents()]);
    }

    public function add(Product $product): RedirectResponse
    {
        Cart::add($product);

        return redirect()->route('cart')->with('status', "{$product->name} added to your cart.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        Cart::set($product, (int) $request->validate(['quantity' => 'required|integer|min:0|max:'.Cart::MAX_QTY])['quantity']);

        return redirect()->route('cart');
    }

    public function checkout(): View|RedirectResponse
    {
        if (Cart::count() === 0) {
            return redirect()->route('home');
        }

        return view('shop.checkout', ['lines' => Cart::lines(), 'total' => Cart::totalCents()]);
    }

    public function placeOrder(Request $request): RedirectResponse
    {
        $data = $request->validate(['first_name' => 'required|string|max:40']);
        $lines = Cart::lines();
        if ($lines->isEmpty()) {
            return redirect()->route('home');
        }

        $order = Order::create([
            'reference' => strtoupper(Str::random(8)),
            'first_name' => strip_tags($data['first_name']),
            'items' => $lines->map(fn ($l) => ['name' => $l['product']->name, 'quantity' => $l['quantity'], 'line_cents' => $l['line_cents']])->values()->all(),
            'total_cents' => (int) $lines->sum('line_cents'),
        ]);
        Cart::clear();

        return redirect()->route('thanks', $order->reference);
    }

    public function thanks(string $reference): View
    {
        return view('shop.thanks', ['order' => Order::query()->where('reference', $reference)->firstOrFail()]);
    }
}
