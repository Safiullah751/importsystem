<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = [
        'name',
        'father_name',
        'grand-father',
        'phone',
        'address',
       ];
}
