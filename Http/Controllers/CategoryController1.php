<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\CrudModel;
use App\Models\CreateCategory;
use RealRashid\SweetAlert\Facades\Alert;

class CategoryController1 extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $single = CrudModel::findData('category', ['id'=>$id]);
        $data['category'] = $single;
        
         return view('editCategory', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request->catName);

        $request->validate([  
            'catName' => ['required', 'string', 'max:255']
                ]);

            $data['categoryName'] = $request->catName;

            $data['updated_at'] = Carbon::now();

            
            CrudModel::updateData('category', $data, ['id' => $id]);
           
            Alert::success('Update category', 'category updated successfully');
                 
            return redirect()->route('categoryLt1');
           
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd($id);

        if(!empty($id)){
            CrudModel::dataDelete("category", ['id'=>$id]);
        }
       return redirect()->back()->with('success', 'Category deleted');
    }
}
