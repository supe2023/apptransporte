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

    @page  {
        margin: 0cm 0cm;
    }

    body {
        margin-top: 4cm;
        margin-left: 1.5cm;
        margin-right: 1.5cm;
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

  
    p.parrafo {
        text-align:justify;
    }
    p.seccion{
        font-weight:bold;
    }


    .ajuste {
        margin-top:0px;margin-bottom:8.5px;
    } 

</style>

<body>
    <?php echo $__env->yieldContent('content'); ?>
</body>

</html><?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/fraccionamiento/layouts/app-resolucion-frac-aprobado.blade.php ENDPATH**/ ?>