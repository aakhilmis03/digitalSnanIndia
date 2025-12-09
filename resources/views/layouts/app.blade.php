<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1"/>
    <link rel="icon" type="image/png" href="{{url('front_assets')}}/img/DS_logo.png" />
    <meta name='keywords' content='Digital Snan India Digital Snan Prayagraj Snan Sangam Snan Holy Snan digital snan at Sangam in Prayagraj Digital Photo Snan holy dip Sangam Mahakumbh Mela,digital snan,holy dip,blind faith,Triveni Sangam digital snan India website for booking snan Website for Digital Snan Booking Digital Snan Cost Book A Digital Snan Deepak Goel'>

    <title>@yield('title', 'Digital Asnaan')</title>
     <!-- Open Graph Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Digital Asnaan')">
    <meta property="og:description" content="Experience the holy dip at Sangam digitally with Digital Snan India. Share your sacred moments with the world.">
    <meta property="og:image" content="{{url('front_assets')}}/img/Opengraph.png">
    <meta property="og:url" content="{{url()->current()}}">
    <meta property="og:site_name" content="Digital Snan India">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Digital Asnaan')">
    <meta name="twitter:description" content="Experience the holy dip at Sangam digitally with Digital Snan India. Share your sacred moments with the world.">
    <meta name="twitter:image" content="{{url('front_assets')}}/img/Opengraph.png">
    <meta name="twitter:site" content="@DigitalSnanIndia">
    <meta name="twitter:creator" content="@DigitalSnanIndia">
    <!-- Tailwind for fast UI -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .nav-glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(6px);
        }
          html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    {{-- Include Navbar --}}
    @include('layouts.nav')

    <main class="pt-20">
        @yield('content')
    </main>
    
     {{-- Include Footer --}}
    @include('layouts.footer')


</body>
</html>
