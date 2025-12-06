<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JoinModel;

class SallersController extends Controller
{

    public function catproduct($catName){

        // return $catid;

        $product = JoinModel::findProduct('product', ['category'=> $catName]);

        // dd($product);

          $row = '';

        if ($product) {

            foreach ($product as $k => $v) {

                $row .= '
                <button type="button" style="width: 170px;" class="btn btn-success btn-md m-2 addbyname" data-toggle="modal" data-target="#modal-lg" data-pid = "'. $v->id .'">' . $v->productName . '</button>
                ';
            }
        }

        return response($row);

    }
    
}
