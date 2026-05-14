<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\authController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\historyController;
use App\Http\Controllers\movieController;
use App\Http\Controllers\pdfController;
use App\Http\Controllers\subcategoryController;
use App\Http\Controllers\TheatersController;
use App\Http\Controllers\userController;
use App\Http\Middleware\userrole;
use App\Http\Middleware\validuser;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Register Form View
Route::get("/Auth/register",[authController::class,"register"])->name("registerform");
// login Form View
Route::get("/Auth/login",[authController::class,"login"])->name("loginform");

//user register
Route::post("/Auth/user/register",[authController::class,"userregister"])->name("userregister");
//User Login 
Route::post("/Auth/user/login",[authController::class,"loginuser"])->name("userlogin");

//user website
Route::get("/user/web",[userController::class,"index"])->name("userweb");

//Admin Panel
Route::get("/Admin/panel",[adminController::class,"index"])->name("adminpanel");

//logout
Route::get("/logout",[authController::class,"logout"])->name("logout");

//category view
Route::get("/admin/category",[categoryController::class,"fatch"])->name("allcategory");

Route::view('/admin/insertcatform',"Category.insert")->name("insertcatform");
//category insert
Route::post("/admin/categoryinsert",[categoryController::class,"insert"])->name("insertcat");
//category edit
Route::get("/admin/categoryedit{id}",[categoryController::class,"edit"])->name("editcat");
//category delete
Route::get("/admin/categorydelete{id}",[categoryController::class,"delete"])->name("deletecat");
//category update
Route::post("/admin/categoryupdate{id}",[categoryController::class,"update"])->name("updatecat");

//Subcategory insertform
Route::get("/admin/subcategoryform",[subcategoryController::class,"index"])->name("subcatindex");
//Sebcategory insert
Route::post("/admin/subcategoryinsert",[subcategoryController::class,"insert"])->name("insertsubcat");
//Subcategory view
Route::get("/admin/Subcategory",[subcategoryController::class,"fatch"])->name("allsubcategory");
//subcategory edit
Route::get("/admin/subcategoryedit{id}",[subcategoryController::class,"edit"])->name("editsubcat");
//subcategory update
Route::post("/admin/subcategoryupdate{id}",[subcategoryController::class,"update"])->name("updatesubcat");
//subcategory delete
Route::get("/admin/subcategorydelete{id}",[subcategoryController::class,"delete"])->name("deletesubcat");

// Movies Routing--------------
//movie insertform
Route::get("/admin/movieform",[movieController::class,"index"])->name("moviewform");
//Sebcategory insert
Route::post("/admin/movieinsert",[movieController::class,"insert"])->name("insertmovie");
//movie view
Route::get("/admin/movie",[movieController::class,"fatch"])->name("allmovie");
//movie edit
Route::get("/admin/movieedit{id}",[movieController::class,"edit"])->name("editmovie");
//movie update
Route::post("/admin/movieupdate{id}",[movieController::class,"update"])->name("updatemovie");
//movie delete
Route::get("/admin/moviedelete{id}",[movieController::class,"delete"])->name("deletesubcat");



//thearter insertform
Route::get("/admin/thearterform",[TheatersController::class,"index"])->name("thearterform");
//thearter insert
Route::post("/admin/thearterinsert",[TheatersController::class,"insert"])->name("thearterinsert");


//user working
Route::get("/user/allmovies",[movieController::class,"moviepage"])->name("userallmovies");
Route::get("/user/moviedetail{id}",[movieController::class,"moviedetail"])->name("moviedetail");


//User Booking working
Route::get("user/booking{id}",[BookingController::class,"booking"])->name("booking");
Route::post("user/moviebooking{id}",[BookingController::class,"moviebooking"])->name("moviebooking");


Route::get("user/moviebookinghistory",[historyController::class,"moviebookinghistory"])->name("userhistory");


Route::get("admin/userhistory",[historyController::class,"adminbooking"])->name("adminbooking");

Route::post("admin/historysave{id}",[historyController::class,"historysave"])->name("historysave");


//PDF
Route::get("/download{id}",[pdfController::class,"downloadpdf"])->name('pdf');

