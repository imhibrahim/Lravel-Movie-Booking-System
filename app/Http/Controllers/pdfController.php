<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
  use Barryvdh\DomPDF\Facade\Pdf;

class pdfController extends Controller
{
    function downloadpdf($id){

    $ticket=booking::with(['user','theater','movie'])->where("user_id",Auth::id())->where("id",$id)->get();

  $data=[
"title"=>"Your Ticket History",
"date"=>date('d/m/y'),
"ticket"=>$ticket
  ];

 $pdf = Pdf::loadView('User.pdf', $data);
    return $pdf->download('Ticket.pdf');


    }
}
