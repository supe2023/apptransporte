<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>   
</head>
<?php echo $__env->yieldContent('styles'); ?>
<style>
    /* body {
        border: 0px;
        padding: 0px;
    } */

    p {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 11pt;
        font-style:italic;        
    }    

    @page  {
        margin: 0cm 0cm;
    }

    body {
        margin-top: 4cm;
        margin-left: 2.5cm;
        margin-right: 2.5cm;
        margin-bottom: 2cm;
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
        bottom: 0cm; 
        left: 2.5cm; 
        right: 2.5cm;
        height: 2cm;
        width:100%;        
    }

    /* div {
        page-break-after: always;
    }

    div:last-child {
        page-break-after: never;
    } */

    .vistoggtu {
        position: fixed;
        bottom: 440px;
        left: -11px;
        right: 0px;
        height: 95px;
    }
    .vistorghz {
        position: fixed;
        bottom: 80px;
        left: -11px;
        right: 0px;
        height: 105px;
    }
    /* main {
        width:82%;
        padding-left:10%;
    } */
    p.parrafo {
        text-align:justify;
    }
    p.seccion{
        font-weight:bold;
    }

    /* .pagenum:before {
        content: counter(page);
    } */
    .ajuste {
        margin-top:0px;margin-bottom:8.5px;
    } 
</style>

<body>            
    
    <?php $__env->startComponent('reporte.apelacion.components.resolucion.footer'); ?> <?php echo $__env->renderComponent(); ?>    
    
    <?php echo $__env->yieldContent('content'); ?>
</body>

</html><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/layouts/app-resolucion.blade.php ENDPATH**/ ?>