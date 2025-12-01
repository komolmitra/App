<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class courseComtroller extends Controller
{

   
    public function loginFunction(){
        return view('login');
    }


    public function dataMatch(Request $request){

      

        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        
      $user = User::where('name', $request->username)->first();

      if(!$user){
        session(['login_status' => 'block']);
        return back()->with('message', 'User not found!');
      }

      if($request->password != $user->password){
        session(['login_status' => 'block']);
        return back()->with('message', 'Password missmatch');

      }else{
        
        session(['login_status' => 'run']);
        return redirect()->route('home1');
       
      }
  
      
}

public function home()
{
    return view('home');
}
}
