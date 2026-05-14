<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\category;
use App\Models\movie;
use App\Models\subcategory;
use App\Models\theater;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class movieController extends Controller
{
    function index(){
        $category=category::all();
        $subcategory=subcategory::all();
        return view('Movies.insert',compact("category","subcategory"));
    }


function insert(Request $req){

$req->validate([
"name"=>"required",
"duration"=>"required",
"date"=>"required",
"language"=>"required",
"pic"=>"required | image| mimes: jpg,jpeg,png,gif",
"cat_id"=>"required",
"subcat_id"=>"required",
"desc"=>"required",
]);

$pic=$req->file("pic")->store("movie","public");
$path=basename($pic);

$movie=new movie();
$movie->title=$req->name;
$movie->duration=$req->duration;
$movie->description=$req->desc;
$movie->release_date=$req->date;
$movie->language=$req->language;
$movie->cat_id=$req->cat_id;
$movie->subcat_id=$req->subcat_id;
$movie->image=$path;
$movie->save();

if($movie){
    return redirect()->route('allmovie')->with("success","Movie Uploaded");
}

else{
    return back();
}

}



function fatch(){

// $allmovies=movie::all();
$allmovies=movie::with(['category','subcategory'])->get();

return view("Movies.fatch",compact("allmovies"));

}


function edit($id){
$category=category::all();
$subcategory=subcategory::all();
$movie=movie::findOrfail($id);
return view('Movies.edit',compact('movie','category','subcategory'));

}

function update(Request $req,$id){

$moviedata=movie::find($id);
$moviedata->title=$req->name;
$moviedata->duration=$req->duration;
$moviedata->description=$req->desc;
$moviedata->release_date=$req->date;
$moviedata->language=$req->language;
$moviedata->cat_id=$req->cat_id;
$moviedata->subcat_id=$req->subcat_id;


if($req->hasFile('pic')){

$oldpath=storage_path('app/public/movie/'.$moviedata->image);

if(File::exists($oldpath)){
File::delete($oldpath);
}

$newpic=$req->file('pic')->store('movie',"public");
$basename=basename($newpic);
$moviedata->image=$basename;
$moviedata->save();
 return redirect()->route('allmovie');
}

else{
    $moviedata->save();
    return redirect()->route('allmovie');
}


}




function moviepage(){

$allmovie=movie::all();
    return view("User.mvoies",compact('allmovie'));
}

function moviedetail($id){

// $data=movie::findOrfail($id);
$data=movie::with(['category','subcategory'])->where("id",$id)->first();
$theater=theater::first();
 return view("User.moviedetail",compact("data",'theater'));
//return $data;

}

}
