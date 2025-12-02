<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Model;

class CrudModel extends Model
{

    public static function createData($table,$data){

        return true;
    }

    public static function dataDelete($table, $where){
        // dd( $table);
        $data['status'] = 0;
        // DB:: table($table)->where($where)->update($data);
        DB:: table($table)->where($where)->delete();
        return true;
    }

    public static function findData($table, $where=[], $orderBy= [] ){
        $query = DB::table($table)->where($where);
        foreach($orderBy as $key => $value){
            $query->orderBy($key, $value);
        };
        return $query->first();
    }

    public static function updateData($table, $data, $where){
        DB::table($table)->where($where)->update($data);
        return true;
    }


}
