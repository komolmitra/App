<?php

namespace App\Http\Controllers;
use App\Models\UnitCreate;
use Illuminate\Http\Request;

class unitListController extends Controller
{
    public function unitListF(){
        $unitC = UnitCreate::all();
        return view('unitList', compact('unitC'));
    }


}
