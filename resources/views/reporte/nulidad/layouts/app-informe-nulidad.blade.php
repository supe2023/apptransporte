<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>
@yield('styles')
<style>
    body {
        margin-top: 4cm;
        margin-left: 2.5cm;
        margin-right: 2.5cm;
        margin-bottom: 2cm;
    }
    @page {
        margin: 0cm 0cm;
    }

    p {
        font-family: Arial;
    }

    .text {
        font-size: 0.9rem;
    }
    header {
        position: fixed;
        top: 0.4cm;
        left: 0cm;
        right: 0cm;
        height: 3cm;              
    }
    footer {
        position: fixed; 
        bottom: 0; 
        left: 0px; 
        right: 0px;
        height: 2cm; 
        color: #4C4B4B;
        text-align: center;
        font-size:0.7rem;
    }
</style>
<body>   
    @component('reporte.nulidad.components.informe.footer') @endcomponent

    @yield('content')

   

</body>
</html>