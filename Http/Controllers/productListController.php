<?php

namespace App\Http\Controllers;
use App\Models\CreateProduct;
use Illuminate\Http\Request;

class productListController extends Controller
{
    public function productListF(){

        $product = CreateProduct::all();
        return view('productList',compact('product'));
    }
}
