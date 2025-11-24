<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class productController extends Controller
{
    public function productCreate(){
        return view('productCreate');
    }

    public function productCreateF(Request $request){
        return $request->dateDate;
    }
}
