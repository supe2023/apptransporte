<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles -->
        <link href="{{ asset('public/assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">     
            
</head>

<body>
    <input type="hidden" value="{{ Request::root() }}" id="baseURL">
    @yield('content')
    <script src="{{ asset('public/assets/bootstrap/jquery.min.js') }}" defer></script>
    <script src="{{ asset('public/assets/bootstrap/bootstrap.min.js') }}" defer></script>
    @yield('scripts')
</body>
</html>