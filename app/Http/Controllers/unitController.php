<?php

namespace App\Http\Controllers;
use App\Models\UnitCreate;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;

class unitController extends Controller
{
   public function unitcreate(){
    return view('unitcreate');
   }


   public function unitcreateF(Request $request){

      $request->validate([
         'unitName' => 'required'
      ]);

      // return UnitCreate::all();

      UnitCreate::create([
         'unitName' => $request->unitName,
         'status' => 1
      ]);


      Alert::success('success', 'Unit Create successfully');

      return back();
   }
   
}
