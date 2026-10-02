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
        font-family: helvetica;
    }
    footer {
        position: fixed;
        bottom: -10px;
        left: 0px;
        right: 0px;
        height: 50px;
        width:70%;
        padding-left:10%;
        /** Extra personal styles **/
        /* background-color: #03a9f4; */
        color: black;
        text-align: center;
        font-size:0.7rem;
        /* line-height: 35px; */
    }
    .vistorghz {
        position: fixed;
        bottom: 350px;
        left: -45px;
        right: 0px;
        height: 100px;
    }

    td{
        font-family: helvetica;
        font-size:0.9rem;
    }

    strong{
        font-family: helvetica;
        font-size:0.9rem;
    }
</style>

<body>
    <?php echo $__env->yieldContent('content'); ?>

    <?php $__env->startComponent('reporte.apelacion.components.memorandum.nuevofooter'); ?> <?php echo $__env->renderComponent(); ?>

</body>
</html>
<?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/layouts/app-memorandum.blade.php ENDPATH**/ ?>