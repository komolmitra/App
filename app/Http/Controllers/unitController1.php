<?php

namespace App\Http\Controllers;

use App\Models\CrudModel;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;

class unitController1 extends Controller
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
    public function edit(string $id)
    {
        $single = CrudModel::findData('unit', ['id' => $id]);

        $data['alldata'] = $single;

        return view('editUnit', compact('data'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'unitName' => ['required']
        ]);

        $data['unitName'] = $request->unitName;
        

        CrudModel::updateData('unit', $data, ['id' => $id]);

        Alert::success('Update', 'unit updated successfully!');
        return redirect()->route('unitList');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CrudModel::dataDelete('unit', ['id' => $id]);

        Alert::success('Delete', 'Unit delete successfully!');
        return redirect()->route('unitList');
    }
}
