<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use View;

class FrontController extends Controller
{
    function index()
    {
        return view('home');
    }

    function booking()
    {
        return view('booking');
    }
    
     function payment()
    {
        $data['result'] = Booking::find($_GET['id']);
        return view('payment')->with($data);
    }
}

