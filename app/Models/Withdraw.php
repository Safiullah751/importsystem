<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdraw extends Model
{
    protected $fillable = ['amount', 'description', 'type', 'staff_id'];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
