<?php

namespace App\Models;
use DB;
use Illuminate\Database\Eloquent\Model;

class JoinModel extends Model
{
    
    public static function findProduct($table, $where){
        $query = DB::table($table)->where($where)->get();
        
        return $query;
    }
}
