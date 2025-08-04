<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'barcode',
        'name',
        'quantity',
        'total_price',
        'currency',
        'unit',
        'price',
        'brand',
        'big_quantity',
        'big_whole_price',
        'all_exist_number',
        'big_unit_price',
        'retail_price',
        'product_image',
        'import_date',
    ];

   
    protected $casts = [
        'import_date' => 'date',
    ];

   
    public function retailSells()
    {
        return $this->hasMany(RetailSell::class);
    }

    public function wholesale()
    {
        return $this->hasMany(wholeSell::class);
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }
}
