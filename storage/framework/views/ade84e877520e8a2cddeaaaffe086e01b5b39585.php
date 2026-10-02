<?php $__env->startSection('content'); ?>

<div class="container-fluid mt-3">

    <div class="card">
        <div class="card-body">

            <div class="row">
                <div class="col-12 d-flex justify-content-end mt-3">
                    <?php echo e(date('d').'/'.date('m').'/'.date('Y').' '.date('H').':'.date('i').':'.date('s')); ?>

                </div>
            </div>
            <center>
                <P style="font-weight: bold;color:red"><?php echo e($mensaje); ?></P>
                <br>
                <p style="text-align: center">
                    <a id="btn_atras" class="btn" style="background-color:#002940;color:white" href="https://pagopapeletascallao.pe/consulta-pagos">Regresar</a>
                </p>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('appWeb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\apictc\resources\views/fraccionamientoManual/aviso.blade.php ENDPATH**/ ?>