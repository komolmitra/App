<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class CreateCategory extends Model
{
    protected $table = 'category';
    public $timestamps = false;
    protected $fillable = ['categoryName', 'status', 'updated_at '];
}


