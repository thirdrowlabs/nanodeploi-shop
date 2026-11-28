<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('tagline');
            $table->text('description');
            $table->unsignedInteger('price_cents');
            $table->string('emoji', 16);
            $table->string('color', 16);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 12)->unique();
            $table->string('first_name', 40);
            $table->json('items');
            $table->unsignedInteger('total_cents');
            $table->timestamps();
        });

        $now = now();
        DB::table('products')->insert(array_map(fn (array $p) => [...$p, 'created_at' => $now, 'updated_at' => $now], [
            ['slug' => 'zero-downtime-hoodie', 'name' => 'Zero-Downtime Hoodie', 'tagline' => 'Warm while the old release drains.', 'description' => 'Heavyweight cotton hoodie for engineers who never take the site down. The new version starts, passes its health check, and only then do you take it off.', 'price_cents' => 4900, 'emoji' => '🧥', 'color' => '#00e676'],
            ['slug' => 'ship-it-mug', 'name' => 'Ship It Mug', 'tagline' => 'Holds coffee and courage.', 'description' => 'A 350 ml ceramic mug printed with the only command you need: “Deploy this repo.” Dishwasher safe, rollback safe.', 'price_cents' => 1800, 'emoji' => '☕', 'color' => '#a3f7cf'],
            ['slug' => 'https-sticker-pack', 'name' => 'HTTPS Sticker Pack', 'tagline' => 'Every laptop deserves a padlock.', 'description' => 'Six vinyl stickers: the padlock, the green check, “DNS only (grey cloud)”, and three more for people who read deploy logs for fun.', 'price_cents' => 600, 'emoji' => '🔒', 'color' => '#38bdf8'],
            ['slug' => 'rollback-cap', 'name' => 'Rollback Cap', 'tagline' => 'One click back to the last good look.', 'description' => 'A soft six-panel cap. Bad hair day? Roll back to the last version that went live.', 'price_cents' => 2400, 'emoji' => '🧢', 'color' => '#fbbf24'],
            ['slug' => 'deploy-friday-tee', 'name' => 'Deploy Friday Tee', 'tagline' => 'Because the health check has your back.', 'description' => 'Soft organic tee for the brave. Deploys on a Friday afternoon, keeps the weekend.', 'price_cents' => 2900, 'emoji' => '👕', 'color' => '#f472b6'],
            ['slug' => 'green-check-lamp', 'name' => 'Green Check Lamp', 'tagline' => 'Glows when the deploy goes live.', 'description' => 'A small desk lamp in NanoDeploi green. It does not actually watch your deploys. Yet.', 'price_cents' => 3900, 'emoji' => '💡', 'color' => '#c084fc'],
        ]));
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
    }
};
