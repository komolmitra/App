<?php

namespace App\Http\Controllers;

use App\Models\CrudModel;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataforStatus['status'] = 1;
        $data = CrudModel::findData1('outlet', $dataforStatus);
        return view('outlet.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = CrudModel::findData1('outlet');

        return view('outlet.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


      $data['entrydate'] = $request->date;
      $data['outletname'] = $request->outletName;
      $data['shortname'] = $request->shortName;
      $data['outletcode'] = $request->outletCode;
      $data['address'] = $request->address;
      $data['managername'] = $request->managerName;
      $data['managerphone'] = $request->managerPhone;
      $data['headofficephone'] = $request->headofficeCN;

      CrudModel::saveData('outlet', $data);

      Alert::success('Create', 'Outlet created successfully!');

      return redirect()->route('outlet.create');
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
        $data = CrudModel::findData('outlet', ['id' => $id]);
        
        return view('outlet.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

      $data['entrydate'] = $request->date; 
      $data['outletname'] = $request->outletName;
      $data['shortname'] = $request->shortName; 
      $data['outletcode'] = $request->outletCode; 
      $data['address'] = $request->address;
      $data['managername'] = $request->managerName;
      $data['managerphone'] = $request->managerPhone;
      $data['headofficephone'] = $request->headofficeCN; 
      $data['status'] = $request->status === 'Yes' ? 1:0;

        CrudModel::updateData('outlet', $data, ['id' => $id]);

        Alert::success('Updated', 'outlet updated successfully');

        return redirect()->route('outlet.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CrudModel::dataDelete('outlet', ['id' => $id]);
             Alert::success('Deleted', 'Outlet deleted successfully!');

            return redirect()->route('outlet.index');

    }
}
