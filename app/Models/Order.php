<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_code',
    'table_number',
    'order_type',
    'status',
    'payment_method',
    'payment_status',
    'subtotal',
    'tax',
    'discount',
    'total',
    'note',
])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'table_number' => 'integer',
            'order_type' => 'string',
            'subtotal' => 'decimal:2',
            'tax' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_code';
    }
}
