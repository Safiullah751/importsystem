<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class wholeSell extends Model
{
    protected $fillable = [
        'warehouse_id',
        'customer_id',
        'loan_id',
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
        'profit',
        'amount',
        'past_amount',
        'loan_recipt',
        'reminded',
    ];

    
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    
    public function loan()
    {
        return $this->hasOne(Loan::class, 'wholesell_id');
    }
    

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function safe()
    {
        return $this->belongsTo(Safe::class);
    }
    
    
}
