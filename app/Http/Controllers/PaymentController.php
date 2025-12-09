<?php

namespace App\Http\Controllers;
use App\Models\Booking;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
use App\Mail\BookingPaymentMail;

class PaymentController extends Controller
{
    public function success(Request $request)
    {
        $paymentId = $request->payment_id;
        $orderIdFromRequest = $request->order_id;

        // Fetch stored form data
        $data = session('booking_data');
        $razorpayOrderId = session('order_id') ?? $orderIdFromRequest;

        if (!$data) {
            return redirect('/booking')->with('error', 'Session expired. Please fill the form again.');
        }

        if (!$razorpayOrderId) {
            return redirect('/booking')->with('error', 'Invalid payment request. Please try again.');
        }

        // Move photo file from temp to booking folder
        $tempPath = public_path('uploads/temp/' . $data['photo_path']);
        $bookingPath = public_path('uploads/booking/' . $data['photo_path']);
        
        if (file_exists($tempPath)) {
            if (!file_exists(public_path('uploads/booking'))) {
                mkdir(public_path('uploads/booking'), 0755, true);
            }
            rename($tempPath, $bookingPath);
        }

        // Create booking entry with status "paid" (lowercase as requested)
        $booking = Booking::create([
            'full_name' => $data['full_name'],
            'whatsapp' => $data['whatsapp'],
            'email' => $data['email'] ?? null,
            'country' => $data['country'],
            'asnaan_for' => $data['asnaan_for'],
            'person_name' => $data['person_name'] ?? null,
            'purpose' => $data['purpose'],
            'other_purpose' => $data['other_purpose'] ?? null,
            'birthday_date' => $data['birthday_date'] ?? null,
            'additional_message' => $data['additional_message'] ?? null,
            'photo_path' => $data['photo_path'],
            'reveal_name' => $data['reveal_name'] ?? false,
            'post_instagram' => $data['post_instagram'] ?? false,
            'preferred_date' => $data['preferred_date'] ?? null,
            'preferred_time' => $data['preferred_time'] ?? null,
            'status' => "paid",
            'order_id' => $razorpayOrderId,
            'amount' => session('amount'),
            'response' => json_encode($request->all()),
        ]);
        
        if (!empty($booking->email) && filter_var($booking->email, FILTER_VALIDATE_EMAIL)) {

            $mailData = [
                'name' => $booking->full_name,
                'email' => $booking->email,
                'phone' => $booking->whatsapp,
                'date' => $booking->preferred_date,
                'time' => $booking->preferred_time,
                'amount' => $booking->amount,
                'instagram_post' => $booking->post_instagram,
            ];

            Mail::to($booking->email)->send(new BookingPaymentMail($mailData));
        }
        
        // Clear session
        session()->forget(['booking_data', 'order_id', 'amount']);

        return view('payment.success', compact('booking', 'paymentId'));
    }

    public function cancel()
    {
        // Clean up temp photo if exists
        $data = session('booking_data');
        if ($data && isset($data['photo_path'])) {
            $tempPath = public_path('uploads/temp/' . $data['photo_path']);
            if (file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }

        // Clear session
        session()->forget(['booking_data', 'order_id', 'amount']);

        return redirect('/booking')->with('error', 'Payment was cancelled. Please try again when you are ready.');
    }

    public function failed()
    {
        // Clean up temp photo if exists
        $data = session('booking_data');
        if ($data && isset($data['photo_path'])) {
            $tempPath = public_path('uploads/temp/' . $data['photo_path']);
            if (file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }

        // Clear session
        session()->forget(['booking_data', 'order_id', 'amount']);

        return redirect('/booking')->with('error', 'Payment failed. Please try again or contact support if the issue persists.');
    }
}