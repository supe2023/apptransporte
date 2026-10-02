
<?php if($remito->tipo=='09'  || $remito->tipo=='10'  || $remito->tipo=='17'  || $remito->tipo=='18' || $remito->tipo=='19' || $remito->tipo=='20' || $remito->tipo=='21' || $remito->tipo=='22'   ): ?>

EXPEDIENTES ADMINISTRATIVOS N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?> 

 
 <?php if(count( $remito->expedientes)): ?>

         <?php $__currentLoopData = $remito->expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                 / <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?>.

         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

     <?php else: ?>
    
     <?php endif; ?>


<?php else: ?>
    EXPEDIENTE ADMINISTRATIVO N°  <?php echo e($remito->reclamo_procesado->nro_reclamo); ?>

<?php endif; ?><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/resolucion/expedientecargo.blade.php ENDPATH**/ ?>