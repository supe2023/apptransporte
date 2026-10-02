<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>

<style>
    body {
        border: 0px;
        padding: 0px;
    }

    p {
        font-family: Arial;
    }

    .text {
        font-size: 0.9rem;
    }
    footer {
        position: fixed; 
        bottom: -10px; 
        left: 0px; 
        right: 0px;
        height: 50px; 

        /** Extra personal styles **/
        /* background-color: #03a9f4; */
        color: black;
        text-align: center;
        font-size:0.7rem;
        /* line-height: 35px; */
    }
    .vistojsm {
        position: fixed;
        top: 460px;
        left: -45px;
        right: 0px;
        height: 70px;
    }
</style>

<body>   
    @component('reporte.apelacion.components.informe.vistojsm') @endcomponent

    @yield('content')

    @component('reporte.apelacion.components.informe.footer') @endcomponent
</body>
</html>