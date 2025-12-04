<?php

namespace App\Http\Controllers;

use App\Models\CrudModel;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = CrudModel::userList('users', ['status' => '1']);
     

        // dd($data);

        return view('user.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.userCreate');

        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data['name'] = $request->username;
        $data['password'] = $request->password;

        CrudModel::saveData('users', $data);

        Alert::success('Created','User created successfully!');

        return redirect()->route('user.create');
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

        $data = CrudModel::findData('users', ['id' => $id]);

        // dd($data);
        return view('user.userEdit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data['name'] = $request->username;
        $data['password'] = $request->password;
        CrudModel::updateData('users', $data, ['id' => $id]);

        Alert::success('Updated', 'user updaeted successfully!');

        return redirect()->route('user.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        CrudModel::dataDelete('users', ['id' => $id]);

        Alert::success('Deleted', 'user deleted successfully!');

        return redirect()->route('user.index');
    }


}
