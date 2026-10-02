<?php $__currentLoopData = $remito->getExpedientesCPK(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    
   <?php if($value->FILA=='1'): ?>   
   <?php echo e($value->FECHA_LARGA); ?>

    <?php endif; ?>

 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


       
     
   
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/resolucion/descargofecha.blade.php ENDPATH**/ ?>