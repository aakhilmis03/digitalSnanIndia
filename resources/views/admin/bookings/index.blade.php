@extends('layouts.admin')

@section('title', 'Admin • Bookings')

@section('content')
  <section class="py-10">
    <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
      <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <p class="text-sm text-gray-500 uppercase tracking-wide">Digital Asnaan</p>
          <h1 class="text-3xl font-bold text-gray-900">Bookings Dashboard</h1>
          <p class="text-sm text-gray-500">Track who booked, from where, and what they requested.</p>
        </div>
        <div class="flex flex-col items-stretch gap-3 md:items-end">
          <form method="POST" action="{{ route('admin.logout') }}" class="self-end">
            @csrf
            <button type="submit"
              class="inline-flex items-center justify-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
              Sign out
            </button>
          </form>
          <div class="grid grid-cols-3 gap-3">
            <div class="bg-white border border-gray-100 rounded-xl px-4 py-3 text-center shadow-sm">
              <p class="text-xs uppercase text-gray-500 tracking-wide">Total</p>
              <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-xl px-4 py-3 text-center shadow-sm">
              <p class="text-xs uppercase text-gray-500 tracking-wide">Today</p>
              <p class="text-2xl font-bold text-gray-900">{{ $stats['today'] }}</p>
            </div>
            <div class="bg-white border border-gray-100 rounded-xl px-4 py-3 text-center shadow-sm">
              <p class="text-xs uppercase text-gray-500 tracking-wide">Instagram</p>
              <p class="text-2xl font-bold text-gray-900">{{ $stats['instagram'] }}</p>
            </div>
          </div>
      </header>

      <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 space-y-4">
        <form class="grid gap-4 md:grid-cols-[2fr_1fr_auto] items-end" method="GET"
          action="{{ route('admin.bookings.index') }}">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Search</label>
            <div class="relative">
              <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                </svg>
              </span>
              <input type="text" name="search" value="{{ $filters['search'] }}"
                placeholder="Search by name, WhatsApp, email, country..."
                class="w-full pl-9 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
            </div>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Filter by date</label>
            <input type="date" name="date" value="{{ $filters['date'] }}"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
          </div>

          <div class="flex gap-3">
            <button type="submit"
              class="inline-flex items-center justify-center px-5 py-2.5 bg-orange-600 text-white font-semibold rounded-lg shadow hover:bg-orange-700 transition w-full md:w-auto">
              Apply
            </button>
            @if($filters['search'] || $filters['date'])
              <a href="{{ route('admin.bookings.index') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition w-full md:w-auto">
                Clear
              </a>
            @endif
          </div>
        </form>

        @if($filters['search'] || $filters['date'])
          <div class="flex flex-wrap items-center gap-3 text-sm">
            <span class="uppercase text-xs text-gray-500 tracking-wide">Active filters:</span>
            @if($filters['search'])
              <span
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 text-orange-700 border border-orange-100">
                Search: {{ $filters['search'] }}
              </span>
            @endif
            @if($filters['date'])
              <span
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                Date: {{ \Carbon\Carbon::parse($filters['date'])->format('d M Y') }}
              </span>
            @endif
          </div>
        @endif
      </div>

      <div class="bg-white shadow-md rounded-2xl border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap md:flex-nowrap items-center justify-between gap-4">
          <div>
            <h2 class="text-lg font-semibold text-gray-900">Booking Requests</h2>
            <p class="text-sm text-gray-500">Showing {{ $bookings->count() }} of {{ $bookings->total() }} results</p>
          </div>
          <div class="flex items-center gap-2 text-xs text-gray-500 uppercase tracking-wide">
            <span class="inline-flex px-2 py-1 rounded-full bg-gray-100 text-gray-700">Search-friendly</span>
            <span class="inline-flex px-2 py-1 rounded-full bg-gray-100 text-gray-700">Date filter locked until
              cleared</span>
          </div>
        </div>

        <div>
          <table class="w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Photo</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Person</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Contact</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Location</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Purpose &
                  Privacy</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Submitted
                </th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Sent Status</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
              @forelse($bookings as $booking)
                <tr class="hover:bg-orange-50/40 transition">
                  <td class="px-6 py-4">
                    @if($booking->photo_path)
                      <div class="relative inline-block photo-hover-container" data-photo-url="{{url('uploads/booking/'.$booking->photo_path)}}">
                         <a href="{{ url('uploads/booking/'.$booking->photo_path) }}" download="{{ $booking->photo_path }}">
                        <img src="{{url('uploads/booking/'.$booking->photo_path)}}" alt="Booking Photo"
                          class="w-16 h-16 object-cover rounded-lg border border-gray-200 cursor-pointer transition-opacity duration-300 photo-thumb">
                       </a>
                          <!-- Large preview on hover -->
                        <div class="photo-preview"
                          style="display: none; position: fixed; z-index: 9999; pointer-events: none;">
                          <img src="{{url('uploads/booking/'.$booking->photo_path)}}" alt="Booking Photo Preview"
                            class="rounded-lg border-2 border-orange-500 shadow-2xl"
                            style="width: 300px; height: 300px; object-fit: cover;">
                        </div>
                      </div>
                    @else
                      <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                      </div>
                    @endif
                  </td>
                  <td class="px-6 py-4">
                    <div class="text-sm font-semibold text-gray-900">{{ $booking->full_name }}</div>
                    <div class="text-sm font-semibold text-gray-900">Ref Id: {{ $booking->id }}</div>
                    <div class="text-xs text-gray-500">Asnaan for: {{ ucfirst($booking->asnaan_for) }}</div>
                    @if($booking->person_name)
                      <div class="text-xs text-gray-500">Person: {{ $booking->person_name }}</div>
                    @endif
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700">
                    @php
                      $whatsappNumber = preg_replace('/[^0-9]/', '', $booking->whatsapp);
                      $whatsappUrl = 'https://wa.me/+91' . $whatsappNumber;
                    @endphp
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer"
                      class="inline-flex items-center gap-2 text-green-600 hover:text-green-700 font-medium transition">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                          d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                      </svg>
                      {{ $booking->whatsapp }}
                    </a>
                    @if($booking->email)
                      <p class="text-xs text-gray-500 mt-1">{{ $booking->email }}</p>
                    @endif
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700">
                    <p class="font-semibold">{{ $booking->country }}</p>
                    @if($booking->preferred_date)
                      <p class="text-xs text-gray-500">Preferred: {{ $booking->preferred_date->format('d M Y') }}
                        {{ $booking->preferred_time ? '• ' . \Illuminate\Support\Str::headline($booking->preferred_time) : '' }}
                      </p>
                    @endif
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700 space-y-1">
                    <span
                      class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-orange-100 text-orange-800">
                      {{ \Illuminate\Support\Str::headline($booking->purpose) }}
                    </span>
                    <div class="text-xs text-gray-500 flex flex-col">
                      <span>Reveal: {{ $booking->reveal_name ? 'Yes' : 'No' }}</span>
                      <span>Instagram: {{ $booking->post_instagram ? 'Yes' : 'No' }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700">
                    <div>{{ $booking->created_at->format('d M Y') }}</div>
                    <div class="text-xs text-gray-500">{{ $booking->created_at->format('h:i A') }}</div>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700">
                    <div class="text-sm font-semibold text-gray-900">{{ $booking->status }}</div>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700">
                    <div class="text-sm font-semibold text-gray-900">{{ $booking->amount/100 }}</div>
                  </td>
                  <td class="px-6 py-4 text-right">
                    <a href="{{ route('admin.bookings.show', $booking) }}"
                      class="inline-flex items-center px-3 py-2 border border-orange-200 text-sm font-medium rounded-lg text-orange-700 bg-orange-50 hover:bg-orange-100 transition">
                      View
                    </a>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700">
                    <button
                      class="send-toggle-btn px-3 py-1 rounded-lg text-white text-xs font-semibold transition bg-red-600 hover:bg-red-700">
                      Not Sent
                    </button>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700">
                    <button
                      onclick="downloadImage('{{ url('uploads/booking/' . $booking->photo_path) }}', '{{ $booking->photo_path }}', this, '{{ $booking->id }}')"
                      class="download-btn px-3 py-1 rounded-lg text-white text-xs font-semibold transition bg-red-600 hover:bg-red-700"
                      id="download-btn-{{ $booking->id }}">
                      Click to download the image.
                    </button>
                  </td>
                 
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="px-6 py-10 text-center text-gray-500 text-sm">
                    No bookings found for your current filters.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-100">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-700">
              Showing <span class="font-semibold">{{ $bookings->firstItem() }}</span> to <span
                class="font-semibold">{{ $bookings->lastItem() }}</span> of <span
                class="font-semibold">{{ $bookings->total() }}</span> results
            </div>
            <nav class="flex items-center gap-1 flex-wrap justify-center">
              @if ($bookings->hasPages())
                {{-- Previous Page Link --}}
                @if ($bookings->onFirstPage())
                  <span class="px-3 py-2 text-sm text-gray-400 border border-gray-300 rounded-lg cursor-not-allowed">‹
                    Previous</span>
                @else
                  <a href="{{ $bookings->appends($filters)->previousPageUrl() }}"
                    class="px-3 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition">‹
                    Previous</a>
                @endif

                {{-- Page Numbers --}}
                @php
                  $currentPage = $bookings->currentPage();
                  $lastPage = $bookings->lastPage();
                  $startPage = max(1, $currentPage - 2);
                  $endPage = min($lastPage, $currentPage + 2);
                @endphp

                @if ($startPage > 1)
                  <a href="{{ $bookings->appends($filters)->url(1) }}"
                    class="px-3 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition">1</a>
                  @if ($startPage > 2)
                    <span class="px-2 text-gray-500">...</span>
                  @endif
                @endif

                @for ($page = $startPage; $page <= $endPage; $page++)
                  @if ($page == $currentPage)
                    <span
                      class="px-3 py-2 text-sm font-semibold text-white bg-orange-600 border border-orange-600 rounded-lg">{{ $page }}</span>
                  @else
                    <a href="{{ $bookings->appends($filters)->url($page) }}"
                      class="px-3 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition">{{ $page }}</a>
                  @endif
                @endfor

                @if ($endPage < $lastPage)
                  @if ($endPage < $lastPage - 1)
                    <span class="px-2 text-gray-500">...</span>
                  @endif
                  <a href="{{ $bookings->appends($filters)->url($lastPage) }}"
                    class="px-3 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition">{{ $lastPage }}</a>
                @endif

                {{-- Next Page Link --}}
                @if ($bookings->hasMorePages())
                  <a href="{{ $bookings->appends($filters)->nextPageUrl() }}"
                    class="px-3 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Next
                    ›</a>
                @else
                  <span class="px-3 py-2 text-sm text-gray-400 border border-gray-300 rounded-lg cursor-not-allowed">Next
                    ›</span>
                @endif
              @endif
            </nav>
          </div>
        </div>
      </div>
    </div>
  </section>

 

<script>
document.addEventListener('DOMContentLoaded', function() {
  const photoContainers = document.querySelectorAll('.photo-hover-container');

  photoContainers.forEach(function(container) {
    const thumb = container.querySelector('.photo-thumb');
    const preview = container.querySelector('.photo-preview');
    if (!thumb || !preview) return;

    // Move preview to body so it's never clipped by table/td overflow/stacking contexts
    if (preview.parentElement !== document.body) {
      document.body.appendChild(preview);
      preview.style.position = 'absolute';
    }

    let hideTimeout = null;

    // Helper to compute and set preview position with flipping/viewport clamp
    function positionPreview() {
      // Ensure preview is visible to measure its size
      preview.style.display = 'block';
      preview.style.opacity = '0';
      preview.style.transform = 'translateY(-50%) scale(0.95)';

      // allow browser to render preview then measure
      const img = preview.querySelector('img');
      const previewWidth = preview.offsetWidth || (img ? img.naturalWidth : 250);
      const previewHeight = preview.offsetHeight || (img ? img.naturalHeight : 250);

      const rect = thumb.getBoundingClientRect();
      const scrollX = window.pageXOffset || document.documentElement.scrollLeft;
      const scrollY = window.pageYOffset || document.documentElement.scrollTop;

      // default: place to the right and center vertically to the thumbnail
      let left = rect.right + scrollX + 12;
      let top = rect.top + scrollY + (rect.height / 2);

      // if not enough space on the right, flip to left of the thumbnail
      const viewportRight = scrollX + window.innerWidth;
      if (left + previewWidth > viewportRight - 8) {
        // place to left
        left = rect.left + scrollX - previewWidth - 12;
      }

      // clamp vertically inside viewport
      const minTop = scrollY + (previewHeight / 2) + 8;
      const maxTop = scrollY + window.innerHeight - (previewHeight / 2) - 8;
      if (top < minTop) top = minTop;
      if (top > maxTop) top = maxTop;

      // apply position (top is center Y)
      preview.style.left = Math.round(left) + 'px';
      preview.style.top = Math.round(top) + 'px';
    }

    function showPreview() {
      clearTimeout(hideTimeout);
      // position before animate
      positionPreview();

      // animate in
      requestAnimationFrame(() => {
        preview.style.opacity = '1';
        preview.style.transform = 'translateY(-50%) scale(1)';
      });
      thumb.style.opacity = '0.75';
    }

    function hidePreview() {
      preview.style.opacity = '0';
      preview.style.transform = 'translateY(-50%) scale(0.95)';
      hideTimeout = setTimeout(() => {
        preview.style.display = 'none';
      }, 220); // match CSS transition
      thumb.style.opacity = '1';
    }

    // Attach events to both thumbnail and container
    container.addEventListener('mouseenter', showPreview);
    container.addEventListener('mouseleave', hidePreview);
    thumb.addEventListener('mouseenter', showPreview);
    thumb.addEventListener('mouseleave', hidePreview);

    // on window resize or scroll, reposition while visible
    window.addEventListener('scroll', function() {
      if (preview.style.display === 'block' && preview.style.opacity !== '0') {
        positionPreview();
      }
    }, { passive: true });
    window.addEventListener('resize', function() {
      if (preview.style.display === 'block' && preview.style.opacity !== '0') {
        positionPreview();
      }
    });

    // If the preview image is still loading, reposition after load
    const previewImg = preview.querySelector('img');
    if (previewImg) {
      previewImg.addEventListener('load', function() {
        if (preview.style.display === 'block') positionPreview();
      });
    }
  });
});
</script>

  <!-- make for the not send to send -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.send-toggle-btn').forEach((btn, index) => {

        // Load saved state
        const savedState = localStorage.getItem("sendState_" + index);
        if (savedState === "Sent") {
          btn.textContent = "Sent";
          btn.classList.remove("bg-red-600", "hover:bg-red-700");
          btn.classList.add("bg-green-600", "hover:bg-green-700");
        }

        btn.addEventListener('click', function () {
          if (this.textContent.trim() === "Not Sent") {
            this.textContent = "Sent";
            this.classList.remove("bg-red-600", "hover:bg-red-700");
            this.classList.add("bg-green-600", "hover:bg-green-700");

            localStorage.setItem("sendState_" + index, "Sent");

          } else {
            this.textContent = "Not Sent";
            this.classList.remove("bg-green-600", "hover:bg-green-700");
            this.classList.add("bg-red-600", "hover:bg-red-700");

            localStorage.setItem("sendState_" + index, "Not Sent");
          }
        });
      });
    });
  </script>
  <style>
.table-wide {
    min-width: 1400px; /* you can increase this */
}
</style>

<style>
/* Global preview styling (works when preview is moved to document.body) */
.photo-preview {
  display: none;                     /* start hidden */
  position: absolute;                /* script will position it */
  pointer-events: none;              /* don't intercept mouse moves */
  z-index: 2147483647;               /* ensure on top */
  opacity: 0;
  transform: translateY(-50%) scale(0.95); /* vertical centering + small scale */
  transition: opacity 0.22s ease, transform 0.22s ease;
  background: #fff;
  padding: 6px;
  border-radius: 8px;
  box-shadow: 0 14px 30px rgba(0,0,0,0.12);
}

/* Thumbnail transition */
.photo-thumb {
  transition: opacity 0.22s ease;
}

</style>

<!--make the download button and changed it to the downloaded-->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        // Restore state from localStorage
        const buttons = document.querySelectorAll(".download-btn");

        buttons.forEach(btn => {
            const bookingId = btn.id.replace("download-btn-", "");
            const savedState = localStorage.getItem("downloaded_" + bookingId);

            if (savedState === "true") {
                btn.innerText = "Image downloaded ✔";
                btn.classList.remove("bg-red-600", "hover:bg-red-700");
                btn.classList.add("bg-green-600", "hover:bg-green-700");
            }
        });
    });

    function downloadImage(url, filename, btn, bookingId) {
        // Create hidden link to download
        const a = document.createElement("a");
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);

        // Change button state
        btn.innerText = "Image downloaded ✔";
        btn.classList.remove("bg-red-600", "hover:bg-red-700");
        btn.classList.add("bg-green-600", "hover:bg-green-700");

        // Save state to localStorage
        localStorage.setItem("downloaded_" + bookingId, "true");
    }
</script>


@endsection