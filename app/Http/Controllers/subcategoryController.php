<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\category;
use App\Models\subcategory;
use Illuminate\Http\Request;

class subcategoryController extends Controller
{
    function index(){
        $data=category::all();

    return view("Subcategory.insert",compact('data'));
    }


              function insert(Request $req){
$subcategory=new subcategory();
$subcategory->subcategoryName=$req->Subcatname;
$subcategory->cat_id=$req->subcatid;
$subcategory->save();
return redirect()->route("allsubcategory");

}
    function fatch(){
$alldata=subcategory::with('category')->get();
return view("Subcategory.fatch",compact('alldata'));

    }


    function edit($id){

$subcategory=subcategory::findOrfail($id);
$category=category::all();
return view("Subcategory.edit",compact("subcategory","category"));

    }

    function update($id,Request $req){
        $subcategory=subcategory::findOrfail($id);
        $subcategory->subcategoryName=$req->Subcatname;
        $subcategory->cat_id=$req->subcatid;
        if($subcategory->save()){
return redirect()->route('allsubcategory');
        }

    }




    function delete($id){
if(subcategory::destroy($id)){
return redirect()->route('allsubcategory')->with("success","Category Is Deleted");
}
else{
    return redirect()->route('allsubcategory');
}

}


}
