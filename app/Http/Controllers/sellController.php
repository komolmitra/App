<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CreateCategory;

class sellController extends Controller
{
    
    public function index()
    {
        $categories = CreateCategory::all();
        
        return view('sell.sellImage', compact('categories'));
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
