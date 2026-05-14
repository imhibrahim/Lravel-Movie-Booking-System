<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use function Ramsey\Uuid\v1;

class adminController extends Controller
{
    function index(){
        return view('Admin.index');
    }
}
