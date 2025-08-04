<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailSell extends Model
{
    protected $fillable = [
        'warehouse_id',
        'name',
        'barcode',
        'price',
        'total_price',
        'quantity',
        'unit',
        'buyer_name',
        'factor_number',
        'sell_date',
        'loss',
        'profit'
    ];

    
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

}
