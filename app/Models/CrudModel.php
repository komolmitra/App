<?php

namespace App\Models;

use DB;
use Illuminate\Database\Eloquent\Model;

class CrudModel extends Model
{

    public static function saveData($table,$data){

        $data['status'] = 1;

        DB::table($table)->insert($data);

        return true;
    }

    public static function dataDelete($table, $where){
        // dd( $table);
        $data['status'] = 0;
        // DB:: table($table)->where($where)->update($data);
        DB:: table($table)->where($where)->update($data);
        return true;
    }

    public static function findData($table, $where=[], $orderBy= [] ){
        $query = DB::table($table)->where($where);
        foreach($orderBy as $key => $value){
            $query->orderBy($key, $value);
        };
        return $query->first();
    }

        public static function findData1($table, $where=[], $orderBy= [] ){
        $query = DB::table($table)->where($where);
        foreach($orderBy as $key => $value){
            $query->orderBy($key, $value);
        };
        return $query->get();
    }

    public static function updateData($table, $data, $where){
        DB::table($table)->where($where)->update($data);
        return true;
    }

    public static function userList($table, $where){

        $result = DB::table($table)->where($where)->get();

        

        return $result;
    }


}
