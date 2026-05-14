<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\booking;
use App\Models\movie;
use App\Models\theater;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
  
function booking($id){
$movie=movie::findOrfail($id);
$theater=theater::all();
return view('User.booking',compact('movie','theater'));
}

function moviebooking($movieid, Request $req){


$booking=new booking();
$booking->user_id=Auth::user()->id;
$booking->movie_id=$movieid;
$booking->theater_id=$req->theater_id;
$booking->showtime=$req->date;
$booking->ticket=$req->ticket;
$booking->status=false;
$booking->save();
if($booking){
return redirect()->route('userhistory');
}

}

}
