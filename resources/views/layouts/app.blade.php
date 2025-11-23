<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title', 'Digital Asnaan')</title>

  <!-- Tailwind CDN for quick prototyping (not recommended for production) -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Optional: small style tweak -->
  <style>
    /* small shadow for navbar */
    .nav-glass {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(6px);
    }
  </style>
</head>

<body class="bg-gray-50 text-gray-800">

  <!-- NAVBAR -->
  <nav class="nav-glass fixed top-0 left-0 right-0 z-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <!-- Left: Logo -->
        <div class="flex items-center flex-1">
          <a href="{{ url('/') }}" class="flex items-center gap-3">
            <!-- Replace src with your logo path -->
            <img src="{{url('front_assets')}}/img/DS_logo.png" alt="Logo" class="h-10 w-auto object-contain">
          </a>
        </div>

        <!-- Center: Nav Links (hidden on xs, visible on md) -->
        <div class="hidden md:flex md:items-center md:justify-center md:flex-1">
          <div class="flex space-x-8">
            <a href="{{ url('/') }}" class="text-gray-700 hover:text-green-600 font-medium">Home</a>
            <a href="{{ url('/booking') }}" class="text-gray-700 hover:text-green-600 font-medium">Book for a Digital
              Asnaan</a>
          </div>
        </div>

        <!-- Right: WhatsApp Query + Hamburger -->
        <div class="flex items-center gap-3">
          <!-- WhatsApp button (hidden on small, visible on md) -->
          <a href="https://wa.me/916392635494?text=Hello%20Digital%20Asnaan,%20I%20have%20a%20query" target="_blank"
            rel="noopener noreferrer"
            class="hidden md:inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md text-sm font-semibold shadow"
            aria-label="Query on WhatsApp">
            <!-- simple icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"
              aria-hidden="true">
              <path
                d="M20.52 3.48A11.8 11.8 0 0 0 12 0C5.37 0 0 5.37 0 12c0 2.11.55 4.08 1.6 5.83L0 24l6.48-1.68A11.8 11.8 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.19-1.24-6.16-3.48-8.52zM12 21.5c-1.27 0-2.52-.2-3.68-.6l-.26-.09-3.86 1 1.03-3.75-.08-.28A9.5 9.5 0 1 1 21.5 12 9.5 9.5 0 0 1 12 21.5z" />
            </svg>
            <span>Query on WhatsApp</span>
          </a>

          <!-- Mobile Hamburger -->
          <button id="navToggle" aria-expanded="false" aria-controls="mobileMenu"
            class="inline-flex items-center justify-center p-2 rounded-md text-gray-700 hover:bg-gray-100 md:hidden focus:outline-none focus:ring-2 focus:ring-inset focus:ring-green-500">
            <span class="sr-only">Open main menu</span>
            <!-- Icon: hamburger -->
            <svg id="hamburgerIcon" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
              stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Mobile Menu (hidden by default) -->
    <div id="mobileMenu" class="md:hidden hidden border-t border-gray-100">
      <div class="px-4 pt-4 pb-6 space-y-4">
        <a href="{{ url('/') }}" class="block text-gray-800 hover:text-green-600 font-medium">Home</a>
        <a href="{{ url('/booking') }}" class="block text-gray-800 hover:text-green-600 font-medium">Book for a Digital
          Asnaan</a>

        <!-- WhatsApp button (visible on mobile menu) -->
        <a href="https://wa.me/919999999999?text=Hello%20Digital%20Asnaan,%20I%20have%20a%20query" target="_blank"
          rel="noopener noreferrer"
          class="mt-2 inline-flex w-full items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"
            aria-hidden="true">
            <path
              d="M20.52 3.48A11.8 11.8 0 0 0 12 0C5.37 0 0 5.37 0 12c0 2.11.55 4.08 1.6 5.83L0 24l6.48-1.68A11.8 11.8 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.19-1.24-6.16-3.48-8.52zM12 21.5c-1.27 0-2.52-.2-3.68-.6l-.26-.09-3.86 1 1.03-3.75-.08-.28A9.5 9.5 0 1 1 21.5 12 9.5 9.5 0 0 1 12 21.5z" />
          </svg>
          Query on WhatsApp
        </a>
      </div>
    </div>
  </nav>

  <!-- Main content -->
  <main class="pt-20">
    @yield(section: 'content')
  </main>

  <!-- Small script to toggle mobile menu -->
  <script>
    (function () {
      const toggle = document.getElementById('navToggle');
      const menu = document.getElementById('mobileMenu');
      const hamburger = document.getElementById('hamburgerIcon');

      if (!toggle || !menu) return;

      toggle.addEventListener('click', function () {
        const isOpen = menu.classList.toggle('hidden') === false;
        // set aria-expanded
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        // optionally animate icon into X
        if (isOpen) {
          hamburger.innerHTML = '<path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M6 18L18 6M6 6l12 12\" />';
        } else {
          hamburger.innerHTML = '<path stroke-linecap=\"round\" stroke-linejoin=\"round\" stroke-width=\"2\" d=\"M4 6h16M4 12h16M4 18h16\" />';
        }
      });
    })();
  </script>

</body>

</html>