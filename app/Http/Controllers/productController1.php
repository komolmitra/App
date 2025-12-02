<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CrudModel;
use RealRashid\SweetAlert\Facades\Alert;
class ProductController1 extends Controller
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
    public function edit(Request $request, string $id)
    {
        // dd($request);

        $single = CrudModel::findData('product', ['id' => $id]);

        $data['alldata'] = $single;

        // dd($data);

        return view('editProduct', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        // dd($request);
        $request->validate([
      'dateDate' => ['required'],
      'categoryName' => ['required', 'string', 'max:255'],
      'productName' => ['required', 'string', 'max:255'],
      'unitName' => ['required'],
      'price' => ['required', 'numeric']
        ]);
      $data['entrydate'] = $request->dateDate;
      $data['category'] = $request->categoryName;
      $data['productName'] = $request->productName;
      $data['unit'] = $request->unitName;
      $data['price'] = $request->price;

        CrudModel::updateData('product', $data, ['id' => $id]);

        Alert::success('Updated', 'Product update successfully');
        return redirect()->route('productListFT');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request , string $id)
    {
        if(!empty($id)){

            CrudModel::dataDelete('product', ['id' => $id]);
        }

        Alert::success('Delete', 'Product delete successfully');
        
        return redirect()->route('productListFT');
        
    }
}
