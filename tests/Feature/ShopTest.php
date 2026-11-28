<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_browse_add_to_cart_and_place_a_demo_order(): void
    {
        $this->get('/')->assertOk()->assertSee('Zero-Downtime Hoodie')->assertSee('Ship It Mug');
        $this->get('/products/ship-it-mug')->assertOk()->assertSee('$18.00');

        $this->post('/cart/ship-it-mug')->assertRedirect('/cart');
        $this->post('/cart/ship-it-mug');
        $this->post('/cart/rollback-cap');
        $this->get('/cart')->assertOk()->assertSee('$60.00');

        $response = $this->post('/checkout', ['first_name' => 'Ada']);
        $order = Order::sole();
        $response->assertRedirect("/orders/{$order->reference}");
        $this->assertSame(6000, $order->total_cents);
        $this->get("/orders/{$order->reference}")->assertOk()->assertSee('Thanks, Ada.');
        $this->get('/cart')->assertSee('Nothing here yet');
    }

    public function test_health_check_and_empty_checkout(): void
    {
        $this->get('/up')->assertOk();
        $this->get('/checkout')->assertRedirect('/');
        $this->post('/checkout', ['first_name' => ''])->assertSessionHasErrors('first_name');
    }
}
