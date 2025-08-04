<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
     'name',
     'father_name',
     'grand-father',
     'phone',
     'address',
     'customer_image',
     'customer_id_card',
       'total_loan', 'total_receipt', 'remaining_loan'


    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
    
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    
 
    
}
