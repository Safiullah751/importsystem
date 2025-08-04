<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'warehouse_id',
        'invoice_number',
        'price_per_unit',
        'total_price',
        'profit',
        'loss'
    ];


    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }


    public function safes()
    {
        return $this->hasMany(Safe::class, 'sale_item_id');
    }

}