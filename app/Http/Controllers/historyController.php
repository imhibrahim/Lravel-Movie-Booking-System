<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class historyController extends Controller
{
    function moviebookinghistory(){

$userid=Auth::user()->id;

    $history=booking::with(['user','theater','movie'])->where('user_id',$userid)->get();
  
     return view('User.history',compact('history'));
    }



    function adminbooking(){
      $history=booking::with(['user','theater','movie'])->get();
      return view('history.fatch',compact('history'));
    }

function historysave(Request $req,$id){

$status=booking::findOrfail($id);

if($req->status==2){
booking::destroy($id);
return redirect()->route('adminbooking');
}

else{
    $status->status=$req->status;
$status->save();
return redirect()->route('adminbooking');
}

}

}