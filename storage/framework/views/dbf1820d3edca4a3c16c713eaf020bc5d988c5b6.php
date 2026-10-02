N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?> de fecha <?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?>

    
    <?php if(count( $remito->expedientes)): ?>
   
            <?php $__currentLoopData = $remito->expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            y el Expediente N° <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?> de fecha
            <?php echo e($remito->getFechaFormateada(  $value->expediente->sistema_reclamo->FEC_DOC_RECLAMO  )); ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
        <?php else: ?>
       
        <?php endif; ?> 
 <?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/resolucion/considerando.blade.php ENDPATH**/ ?>