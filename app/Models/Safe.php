<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Safe extends Model
{
    protected $fillable = [
        'sale_id',
        'sale_item_id',
        'total',
        'today',
        'last_update'
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function saleItem()
    {
        return $this->belongsTo(SaleItem::class, 'sale_item_id');
    }
}
