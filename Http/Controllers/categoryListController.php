<?php

namespace App\Http\Controllers;
use App\Models\CreateCategory;
use Illuminate\Http\Request;

class categoryListController extends Controller
{
    public function categoryLt(){
        $categories = CreateCategory::all();
        return view('categoryList', compact('categories'));
    }
}
