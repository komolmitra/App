<?php
namespace App\Http\Controllers;
use App\Models\CreateCategory;


use Illuminate\Http\Request;

class categoryCotroller extends Controller
{
    public function categoryCreate(){
        return view('categoryCreate');
    }

    public function categoryF(Request $request){

        $request -> validate([
            'catName' => 'required'
        ]);

      CreateCategory::create([
        'categoryName' => $request->catName,
        'status' => 1
      ]);

      return back()->with('success', 'Category created successfully!');

 

     
    
}
};




