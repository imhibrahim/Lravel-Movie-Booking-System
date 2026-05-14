<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\category;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    function fatch(){
$alldata=category::all();
return view("Category.fatch",compact('alldata'));

    }
          function insert(Request $req){
$category=new category();
$category->catName=$req->catname;
$category->catdesc=$req->description;
$category->save();
return redirect()->route("allcategory");


}

function edit($id){
    $result=category::find($id);
    return view("Category.edit",compact('result'));

}


function update(Request $req,$id){
$category=category::find($id);
$category->catName=$req->catname;
$category->catdesc=$req->description;
if($category->save()){
return redirect()->route('allcategory');
}
else{
    return redirect()->route('allcategory');
}

}


function delete($id){
if(category::destroy($id)){
return redirect()->route('allcategory')->with("success","Category Is Deleted");
}
else{
    return redirect()->route('allcategory');
}

}

}

