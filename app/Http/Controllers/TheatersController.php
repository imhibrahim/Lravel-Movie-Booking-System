<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\theater;
use Illuminate\Http\Request;

class TheatersController extends Controller
{
       function index(){

    return view("theater.insert",);
    }


              function insert(Request $req){
$thearter=new theater();
$thearter->name=$req->name;
$thearter->location=$req->location;
$thearter->city=$req->city;
$thearter->Totel_screens=$req->screen;
$thearter->save();
return "inserted....";

}
}
