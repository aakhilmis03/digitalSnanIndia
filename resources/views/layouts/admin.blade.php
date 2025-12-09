<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width,initial-scale=1"/>

    <title>@yield('title', 'Admin - Digital Asnaan')</title>

    <!-- Tailwind for fast UI -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">
    @yield('content')
</body>
</html>

