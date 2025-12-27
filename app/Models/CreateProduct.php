<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreateProduct extends Model
{
    protected $table = 'product';
    public $timestamps = false;
    
    protected $fillable = [
        
        'entrydate',
        'categoryId',
        'productName',
        'pcode',
        'unit',
        'price',
        'balance',
        'status'
    ];
}
