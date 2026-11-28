<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

/** The visitor's cart, kept in the session as product id => quantity. */
class Cart
{
    private const KEY = 'cart';

    public const MAX_QTY = 10;

    /** @return array<int, int> */
    public static function raw(): array
    {
        return session(self::KEY, []);
    }

    public static function set(Product $product, int $quantity): void
    {
        $cart = self::raw();
        $quantity = max(0, min(self::MAX_QTY, $quantity));
        if ($quantity === 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $quantity;
        }
        session([self::KEY => $cart]);
    }

    public static function add(Product $product): void
    {
        self::set($product, (self::raw()[$product->id] ?? 0) + 1);
    }

    public static function clear(): void
    {
        session()->forget(self::KEY);
    }

    public static function count(): int
    {
        return array_sum(self::raw());
    }

    /** @return Collection<int, array{product: Product, quantity: int, line_cents: int}> */
    public static function lines(): Collection
    {
        $raw = self::raw();

        return Product::query()->whereIn('id', array_keys($raw))->get()
            ->map(fn (Product $p) => ['product' => $p, 'quantity' => $raw[$p->id], 'line_cents' => $p->price_cents * $raw[$p->id]]);
    }

    public static function totalCents(): int
    {
        return (int) self::lines()->sum('line_cents');
    }

    public static function money(int $cents): string
    {
        return '$'.number_format($cents / 100, 2);
    }
}
