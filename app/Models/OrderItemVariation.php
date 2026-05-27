<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItemVariation extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_item_id',
        'variation_option_id',
        'label',
        'price_addition',
    ];

    protected $casts = [
        'price_addition' => 'decimal:2',
    ];

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function variationOption()
    {
        return $this->belongsTo(VariationOption::class);
    }
}
