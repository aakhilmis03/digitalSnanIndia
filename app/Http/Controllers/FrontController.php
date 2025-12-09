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
        // Get order_id from query string or session
        $orderId = request()->query('order_id') ?? session('order_id');
        
        if (!$orderId) {
            return redirect('/booking')->with('error', 'Invalid payment request. Please try again.');
        }

        // Get booking data from session
        $bookingData = session('booking_data');
        $amount = session('amount');

        if (!$bookingData || !$amount) {
            return redirect('/booking')->with('error', 'Session expired. Please fill the form again.');
        }

        // Prepare result object for payment view
        $result = (object) [
            'amount' => $amount,
            'order_id' => $orderId,
            'full_name' => $bookingData['full_name'] ?? '',
            'email' => $bookingData['email'] ?? '',
            'whatsapp' => $bookingData['whatsapp'] ?? ''
        ];

        return view('payment', ['result' => $result]);
    }
}

