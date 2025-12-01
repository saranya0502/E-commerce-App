<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'sku',
        'warehouse_location',
        'stock_level',
        'reserved',
        'reorder_level',
        'last_stock_in',
        'last_stock_out',
    ];

    protected $casts = [
        'stock_level' => 'integer',
        'reserved' => 'integer',
        'reorder_level' => 'integer',
        'last_stock_in' => 'datetime',
        'last_stock_out' => 'datetime',
    ];

    public function isBelowReorder()
    {
        return $this->stock_level <= $this->reorder_level;
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
