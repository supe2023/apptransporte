
<?php $__currentLoopData = $remito->getExpedientesCPK(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

   <?php if($value->FILA=='1'): ?>   
   Que con fecha  
   <?php echo e($value->FECHA_LARGA); ?> 
   el administrado <?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?>

, presenta sus descargos a la citada papeleta de infracción dentro del plazo de cinco (05) días hábiles, mediante Expediente Administrativo N°
 <?php echo e($value->NRO_DOC_RECLAMO); ?>;
   <?php endif; ?>

 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
    <?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/resolucion/parrafo10.blade.php ENDPATH**/ ?>