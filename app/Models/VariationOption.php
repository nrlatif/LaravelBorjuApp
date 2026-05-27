<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VariationOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_variation_id',
        'label',
        'price_addition',
        'sort_order',
    ];

    protected $casts = [
        'price_addition' => 'decimal:2',
    ];

    public function variation()
    {
        return $this->belongsTo(ItemVariation::class, 'item_variation_id');
    }

    public function getFormattedPriceAdditionAttribute(): string
    {
        if ($this->price_addition == 0) {
            return '';
        }

        return '+Rp ' . number_format($this->price_addition, 0, ',', '.');
    }
}
