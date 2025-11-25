<?php

namespace App\Http\Controllers;
use App\Models\CreateProduct;
use Illuminate\Http\Request;
use Ramsey\Uuid\Type\Decimal;

class productController extends Controller
{
    public function productCreate(){
        return view('productCreate');
    }

    public function productCreateF(Request $request){
        
        $request->validate([
                    'dateDate' => 'required',
                    'categoryName' => 'required',
                    'productName' => 'required',
                    'unitName' => 'required',
                    'price' => 'required'
        ]);


         CreateProduct::create([

                    'entrydate' => $request->dateDate,
                    'category' => $request->categoryName,
                    'productName' => $request->productName,
                    'unit' => $request->unitName,
                    'price' => $request->price,
                    'balance' => 0.0,
                    'status' =>	1
         ]);

        return back()->with('success', 'product insert successfully');
       
    }
}
