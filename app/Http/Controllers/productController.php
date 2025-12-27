<?php

namespace App\Http\Controllers;
use App\Models\CreateProduct;

use App\Models\CrudModel;
use Illuminate\Http\Request;
use Ramsey\Uuid\Type\Decimal;
use RealRashid\SweetAlert\Facades\Alert;

class productController extends Controller
{
    public function productCreate(){
        return view('productCreate');
    }

    public function productCreateF(Request $request){
        
       

        

        $request->validate([
                    'dateDate' => 'required',
                    'categoryId' => 'required',
                    'productCode' => 'required',
                    'productName' => 'required',
                    'unitName' => 'required',
                    'price' => 'required'
        ]);


         CreateProduct::create([

                    'entrydate' => $request->dateDate,
                    'categoryId' => $request->categoryId,
                    'pcode' => $request->productCode,
                    'productName' => $request->productName,
                    'unit' => $request->unitName,
                    'price' => $request->price,
                    'balance' => 0.0,
                    'status' =>	1
         ]);

          $maxPID = CreateProduct::max('id') ?? 100;

          $outlet = CrudModel::findData1('outlet');

         $data['prodID'] = $maxPID;
         $data['entrydate'] = $request->dateDate;
         $data['categoryId'] = $request->categoryId;
         $data['pcode'] = $request->productCode;
         $data['productName'] = $request->productName;
         $data['unit'] = $request->unitName;
         $data['price'] = $request->price;
         $data['balance'] = 0.0;


        foreach ($outlet as $key => $v) {
           $data['outlet'] = $v->outletcode;

           CrudModel::saveData('branch_store', $data);
        }
  

         
         

         Alert::success("Created", "product insert successfully");

        return redirect()->route('productCreate');
       
    }
}
