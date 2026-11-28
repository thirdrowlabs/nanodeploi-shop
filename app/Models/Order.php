<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = ['items' => 'array'];

    public function total(): string
    {
        return '$'.number_format($this->total_cents / 100, 2);
    }
}
