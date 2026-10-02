<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <div class="card">
        <div class="card-header" style="background-color:#002940;color:white;">
            Información
        </div>
        <div class="card-body">

            <div class="alert alert-info pt-1 pb-1" role="alert">
                <p>La papeleta <strong><?php echo e($papeleta->NRO_PAPELETA); ?></strong> seleccionada no puede ser fraccionada porque:</p>
                <p><strong> <?php echo e($mensaje); ?> </strong></p>            
            </div>  
            <?php if($mensaje=='El monto de la papeleta debe ser mayor a S/ 176'): ?>
            <div class="alert pt-1 pb-1" role="alert" style="background-color:#00BEA4;color:white">
                <center><p style="font-size: 1.5rem"><strong>¡ SU PAPELETA TIENE DESCUENTO !</strong></p></center>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php if($mensaje=='El monto de la papeleta debe ser mayor a S/ 176'): ?>
    <div class="card">
        <div class="card-header" style="background-color:#002940;color:white;">
            Contáctese
        </div>
        <div class="card-body">

            <div class="alert alert-info pt-1 pb-1" role="alert">
                <p><strong>(01)201-6411 / (01)201-6410 - Anexo 1211 / 1207</strong></p>            
            </div>              
        </div>
    </div>
    <?php endif; ?>

</div>
<?php $__env->startSection('scripts'); ?>

<script>            
            
</script>
<?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('appWeb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\apictc\resources\views/fraccionamiento/form-contacto.blade.php ENDPATH**/ ?>