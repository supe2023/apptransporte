<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles -->
        <link href="{{ asset('public/css/app.css') }}" rel="stylesheet">
        <style>
                [v-cloak] {
                        display: none
                }

                /*[v-cloak] > * { display:none }*/
                /*[v-cloak]::before { content: "Cargando..." }*/
        </style>        
</head>

<body>
        <input type="hidden" value="{{ Request::root() }}" id="baseURL">

        <div id="app" v-cloak></div>

        <script src="{{ asset('public/js/manifest.js?v=') }}<?php echo env('APP_VERSION')?>"></script>
        <script src="{{ asset('public/js/vendor.js?v=') }}<?php echo env('APP_VERSION')?>"></script>
        <script src="{{ asset('public/js/app.js?v=') }}<?php echo env('APP_VERSION')?>"></script>
</body>

</html>