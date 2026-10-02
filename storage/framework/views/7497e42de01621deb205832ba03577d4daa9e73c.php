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
    .vistojsm {
        position: fixed;
        top: 460px;
        left: -45px;
        right: 0px;
        height: 70px;
    }

    .vistohrc {
        position: fixed;
        top: 460px;
        left: -40px;
        right: 0px;
        height: 95px;
    }

    .general{
        font-family: helvetica;
        font-weight: 700;
    }

    /* @font-face {
        font-family: 'Britannic Bold';
        src:  url('https://desarrollosupe.municallao.gob.pe/apictc/public/fonts/06126_BRITANIC.ttf');
    } */

    

</style>

<body> 

    <?php $fecha = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d'); ?>

    
    <?php if($fecha >='2023-03-01'): ?>
        
    <?php else: ?>
        <?php $__env->startComponent('reporte.apelacion.components.informe.vistojsm'); ?> <?php echo $__env->renderComponent(); ?>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php if($fecha >='2023-03-01'): ?>
        <?php $__env->startComponent('reporte.apelacion.components.informe.nuevofooter'); ?> <?php echo $__env->renderComponent(); ?>
    <?php else: ?>
        <?php $__env->startComponent('reporte.apelacion.components.informe.footer',['fecha'=>$remito->fecha]); ?> <?php echo $__env->renderComponent(); ?>
    <?php endif; ?>

    
</body>
</html><?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/layouts/app-informe.blade.php ENDPATH**/ ?>