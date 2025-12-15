<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JoinModel;

class SallersController extends Controller
{

    public function catproduct($catName){

        $product = JoinModel::findProduct('product', ['category'=> $catName]);

          $row = '';

        if ($product) {

            foreach ($product as $k => $v) {

                $row .= '
                <button type="button" style="width: 170px;" class="btn btn-success btn-md m-2 addbyname productByCat" data-toggle="modal" data-target="#modal-lg" data-pid = "'. $v->id .'">' . $v->productName . '</button>
                ';
            }
        }

        return response($row);

    }
    
}
