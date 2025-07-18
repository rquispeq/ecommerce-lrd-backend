<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function order_items(){
        return $this->hasMany(OrderItem::class);
    }

    public function casts(): array {
        return ['created_at' => 'datetime:d M, Y'];
    }
}
