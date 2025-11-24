<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitCreate extends Model
{
    protected $table = 'unit';
    public $timestamps = false;

    protected $fillable = ['unitName', 'status'];
}
