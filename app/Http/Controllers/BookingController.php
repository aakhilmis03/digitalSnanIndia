<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $this->filteredBookings($request)->paginate(10);
        // print_r( $bookings); die;
        $filters = [
            'search' => $request->input('search'),
            'date' => $request->input('date'),
        ];

        $stats = [
            'total' => Booking::count(),
            'today' => Booking::whereDate('created_at', now()->toDateString())->count(),
            'instagram' => Booking::where('post_instagram', true)->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'filters', 'stats'));
    }

    public function show(Booking $booking)
    {
        // dd($booking);
        return view('admin.bookings.show', compact('booking'));
    }

    // public function store(Request $request)
    // {
    //     $booking = $this->persistBooking($request);
    //     return redirect()->to('payment?id='. $booking->id);

    // if ($request->expectsJson()) {
    //     return response()->json([
    //         'message' => 'Booking submitted successfully.',
    //         'data' => $booking->fresh(),
    //     ], 201);
    // }

    // return back()->with('status', 'Thank you! Your Digital Asnaan booking request has been received.');
    // }

    //the store controller of the form submit only

    public function store(Request $request)
    {
        // Validate form
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:25',
            'email' => 'nullable|email',
            'country' => 'required|string|max:120',
            'asnaan_for' => 'required',
            'person_name' => 'nullable|string|max:255',
            'purpose' => 'required',
            'other_purpose' => 'nullable',
            'birthday_date' => 'nullable|date',
            'additional_message' => 'nullable|string',
            'photo' => 'required|image|max:5120',
            'preferred_date' => 'nullable|date',
            'preferred_time' => 'nullable',
            'reveal_name' => 'nullable|boolean',
            'post_instagram' => 'nullable|boolean',
        ]);

        // Upload photo temporarily to temp folder
        $fileName = time() . '.' . $request->photo->extension();
        $request->photo->move(public_path('uploads/temp'), $fileName);
        $validated['photo_path'] = $fileName;

        // Remove the 'photo' UploadedFile object from validated data
        // as it cannot be serialized in session
        unset($validated['photo']);

        // Amount based on insta posting
        $amount = $request->post_instagram ? 460 : 60;

        // Create Razorpay order
        $param['amount'] = $amount;
        // $param['amount']=1;
        $param['receipt_number'] = "rcpt_" . time();
        $order = $this->create_razorpay_order($param);

        // Store form data + order in session (without the UploadedFile object)
        session([
            'booking_data' => $validated,
            'order_id' => $order['id'],
            'amount' => $order['amount']
        ]);

        // If AJAX request, return JSON with redirect URL
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect_url' => url('/payment?order_id=' . $order['id'])
            ]);
        }

        // Otherwise return view (for backward compatibility)
        return view('payment', [
            'result' => (object) [
                'amount' => $order['amount'],
                'order_id' => $order['id'],
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'whatsapp' => $validated['whatsapp']
            ]
        ]);
    }


    public function apiIndex(Request $request)
    {
        $bookings = $this->filteredBookings($request)
            ->paginate($request->integer('per_page', 20));

        return response()->json($bookings);
    }

    public function apiShow(Booking $booking)
    {
        return response()->json($booking);
    }

    public function apiStore(Request $request)
    {
        $booking = $this->persistBooking($request);

        return response()->json([
            'message' => 'Booking submitted successfully.',
            'data' => $booking->fresh(),
        ], 201);
    }

    protected function persistBooking(Request $request): Booking
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:255'],
            'country' => ['required', 'string', 'max:120'],
            'asnaan_for' => ['required', Rule::in(['myself', 'friend', 'relative', 'other'])],
            'person_name' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn() => $request->input('asnaan_for') !== 'myself'),
            ],
            'purpose' => [
                'required',
                Rule::in([
                    'birthday',
                    'exam',
                    'health',
                    'spiritual',
                    'success',
                    'marriage',
                    'new_job',
                    'general',
                    'other',
                ]),
            ],
            'other_purpose' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf(fn() => $request->input('purpose') === 'other'),
            ],
            'birthday_date' => [
                'nullable',
                'date',
                Rule::requiredIf(fn() => $request->input('purpose') === 'birthday'),
            ],
            'additional_message' => ['nullable', 'string'],
            'photo' => ['required', 'image', 'max:5120'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'preferred_time' => ['nullable', Rule::in(['morning', 'afternoon', 'evening'])],
            'reveal_name' => ['nullable', 'boolean'],
            'post_instagram' => ['nullable', 'boolean'],
            'status' => ['nullable', 'string', 'max:50'],
        ]);

        if ($request->hasFile('photo')) {
            $file_name = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('uploads/booking'), $file_name);
        } else {
            $file_name = "";
        }
        $validated['photo_path'] = $file_name;
        $validated['reveal_name'] = $request->boolean('reveal_name');
        $validated['post_instagram'] = $request->boolean('post_instagram');

        $amount = $validated['post_instagram'] ? 460 : 60;
        $param['amount'] = $amount;
        $param['receipt_number'] = "rcpt_" . time();
        $order = $this->create_razorpay_order($param);
        $validated['order_id'] = $order['id'];
        $validated['amount'] = $order['amount'];
        return Booking::create($validated);
    }

    protected function filteredBookings(Request $request): Builder
    {
        $query = Booking::query()->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function (Builder $builder) use ($search) {
                $builder
                    ->where('full_name', 'like', "%{$search}%")
                    ->orWhere('whatsapp', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('country', 'like', "%{$search}%")
                    ->orWhere('person_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        return $query;
    }

    public function create_razorpay_order($param)
    {

        // $key_id = "rzp_test_Rj686Usm58CJj2";
        // $key_secret = "8g7a0711F1PQQb0fLZoAYCTL";
        $key_id= "rzp_live_Rl0qm0AlIUKZUF";
        $key_secret= "G7ECHzqelsHCsjAhrC9cRV88";

        $api_url = "https://api.razorpay.com/v1/orders";

        $data = [
            "amount" => 100 * $param['amount'], // ₹100 amount in paise
            "currency" => "INR",
            "receipt" => $param['receipt_number'],
            "payment_capture" => 1
        ];

        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $key_id . ":" . $key_secret);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);
        curl_close($ch);

        $order = json_decode($response, true);

        // return order id to frontend
        return $order;
    }
}

