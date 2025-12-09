@extends('layouts.admin')
@section('title', 'Admin • Booking Detail')

@section('content')
  <section class="py-10">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
      <div>
        <a href="{{ route('admin.bookings.index') }}"
          class="inline-flex items-center text-sm text-orange-600 hover:text-orange-700">
          ← Back to bookings
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Booking #{{ $booking->id }}</h1>
        <p class="text-sm text-gray-500">Submitted on {{ $booking->created_at->format('d M Y, h:i A') }}</p>
      </div>

      <div class="bg-white rounded-xl shadow border border-gray-100 divide-y divide-gray-100">
        <div class="px-6 py-5">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h2>
          <dl class="grid md:grid-cols-2 gap-4 text-sm">
            <div>
              <dt class="font-semibold text-gray-600">Full Name</dt>
              <dd class="text-gray-900">{{ $booking->full_name }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">WhatsApp</dt>
              <dd class="text-gray-900">{{ $booking->whatsapp }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Email</dt>
              <dd class="text-gray-900">{{ $booking->email ?? '—' }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Country</dt>
              <dd class="text-gray-900">{{ $booking->country }}</dd>
            </div>
          </dl>
        </div>

        <div class="px-6 py-5">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">Snan Details</h2>
          <dl class="grid md:grid-cols-2 gap-4 text-sm">
            <div>
              <dt class="font-semibold text-gray-600">Snan For</dt>
              <dd class="text-gray-900">{{ ucfirst($booking->asnaan_for) }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Person Name</dt>
              <dd class="text-gray-900">{{ $booking->person_name ?? '—' }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Purpose</dt>
              <dd class="text-gray-900">{{ \Illuminate\Support\Str::headline($booking->purpose) }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Other Purpose</dt>
              <dd class="text-gray-900">{{ $booking->other_purpose ?? '—' }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Birthday Date</dt>
              <dd class="text-gray-900">{{ optional($booking->birthday_date)->format('d M Y') ?? '—' }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Preferred Date</dt>
              <dd class="text-gray-900">{{ optional($booking->preferred_date)->format('d M Y') ?? '—' }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Preferred Time</dt>
              <dd class="text-gray-900">
                {{ $booking->preferred_time ? \Illuminate\Support\Str::headline($booking->preferred_time) : '—' }}</dd>
            </div>
          </dl>
          <div class="mt-4">
            <dt class="font-semibold text-gray-600">Additional Message</dt>
            <dd class="text-gray-900 whitespace-pre-line">{{ $booking->additional_message ?? '—' }}</dd>
          </div>
        </div>

        <div class="px-6 py-5">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">Privacy & Sharing</h2>
          <dl class="grid md:grid-cols-2 gap-4 text-sm">
            <div>
              <dt class="font-semibold text-gray-600">Reveal Name</dt>
              <dd class="text-gray-900">{{ $booking->reveal_name ? 'Yes' : 'No' }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-gray-600">Post on Instagram</dt>
              <dd class="text-gray-900">{{ $booking->post_instagram ? 'Yes' : 'No' }}</dd>
            </div>
          </dl>
        </div>

        <div class="px-6 py-5">
          <h2 class="text-lg font-semibold text-gray-900 mb-4">Uploaded Photo</h2>
          @if($booking->photo_path)
            <div class="flex flex-col md:flex-row gap-4 items-start">
              <div class="flex-shrink-0">
                <img src="{{url('uploads/booking/' . $booking->photo_path)}}" alt="Booking Photo"
                  class="max-w-md w-full h-auto rounded-lg border-2 border-gray-200 shadow-md object-cover"
                  onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'300\'%3E%3Crect fill=\'%23f3f4f6\' width=\'400\' height=\'300\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%239ca3af\' font-family=\'sans-serif\' font-size=\'16\'%3EImage not found%3C/text%3E%3C/svg%3E';">
              </div>
              <div class="flex-1">
                <a href="{{ url('uploads/booking/' . $booking->photo_path) }}" target="_blank" 
                  class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-orange-600 text-white font-semibold hover:bg-orange-700 transition">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                  </svg>
                  Open Full Size in New Tab
                </a>
                <p class="text-sm text-gray-500 mt-2">Click the button above to view the full-size image in a new tab.</p>
              </div>
            </div>
          @else
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 text-center">
              <svg class="w-16 h-16 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <p class="text-gray-500">No photo was uploaded for this booking.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </section>
@endsection