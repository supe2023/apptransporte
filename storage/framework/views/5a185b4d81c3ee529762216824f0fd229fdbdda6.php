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
    @page  {
        margin: 0cm 0cm;
        margin-left: 1cm;
        margin-right: 1cm;
        margin-top: 0.3cm;
        margin-bottom: 1cm;


    }
    p {
        font-family: helvetica;
        text-align: justify;
        font-size: 0.9rem;
    }

    span {
        font-family: helvetica;
        font-size: 0.9rem;
    }

    td {
        font-family: helvetica;
    }

    .text {
        font-size: 0.9rem;
    }
    footer {
        position: fixed;
        bottom: -10px;
        left: 0px;
        right: 0px;
        height: 45px;
        color: black;
        text-align: center;
        font-size:0.7rem;
    }

    .general{
        font-family: helvetica;
        font-weight: 700;
    }

</style>

<body>

    <?php $fecha = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d'); ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php $__env->startComponent('reporte.apelacion.components.informeabogado.nuevofooter'); ?> <?php echo $__env->renderComponent(); ?>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/layouts/app-informeabogado.blade.php ENDPATH**/ ?>