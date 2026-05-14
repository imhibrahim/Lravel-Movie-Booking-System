<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class authController extends Controller
{
    function register(){
        return view("Auth.register");
    }


    function login(){
        return view("Auth.login");
    }

function userregister(Request $req){
    $data=$req->validate([
        "name"=>"required",
        "mail"=>"required|email|unique:users,mail",
        "password"=>"required"
    ]);

    $register=User::create($data);

    if($register){
        return redirect()->route('loginform')->with("success","User Account Created.....");
    }
    else{
        return redirect()->route("registerform");
    }
}


function loginuser(Request $req){
   $data=$req->validate([
        "mail"=>"required|email",
        "password"=>"required"
    ]);

$check=Auth::attempt($data);
if($check){
return redirect()->route('userweb');
}
else{
    return back()->with("error","User not Found...");
}

}

function logout(){
    
}

}
