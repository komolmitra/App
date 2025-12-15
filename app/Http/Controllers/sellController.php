<?php

namespace App\Http\Controllers;

use App\Models\CrudModel;
use Illuminate\Http\Request;

use App\Models\CreateCategory;

class sellController extends Controller
{
    
    public function index()
    {
        $categories = CreateCategory::all();

        $product = CrudModel::findData1('product');

        $data['categories'] = $categories;
        $data['product'] = $product;

        // dd($data);
        
        return view('sell.sellImage', compact('data'));
    }

    
    public function create()
    {
        
    }

    
    public function store(Request $request)
    {
        
    }

   
    public function show(string $id)
    {
       
    }

    
    public function edit(string $id)
    {
      
    }

    
    public function update(Request $request, string $id)
    {
        
    }

    
    public function destroy(string $id)
    {
        
    }
}
