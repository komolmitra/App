<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreateProduct extends Model
{
    protected $table = 'product';
    public $timestamps = false;
    
    protected $fillable = [
        
        'entrydate',
        'category',
        'productName',
        'unit',
        'price',
        'balance',
        'status'
    ];
}
