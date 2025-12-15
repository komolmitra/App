<?php

namespace App\Http\Controllers;

use App\Models\CrudModel;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('company.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = CrudModel::findData('company');

         return view('company.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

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
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $data['cname'] = $request->companyName;
        $data['caddress'] = $request->address;
        $data['cslogan'] = $request->slogan;
        $data['coutletname'] = $request->outletName;
        $data['ccontactnum'] = $request->contactNum;
        $data['bin'] = $request->bin;
        

        CrudModel::updateData('company', $data, ['id'=> $id]);

        Alert::success('Updated', 'Company name updated');

        return redirect()->route('company.create');
    }

    public function destroy(string $id)
    {
        //
    }
}
