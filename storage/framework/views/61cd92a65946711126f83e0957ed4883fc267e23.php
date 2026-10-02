    
    <?php
    $contador = count($propietarios);
    $x = 0;
    $y = ' y';
    ?>
    
    <?php if($contador>1): ?>
            <?php $__currentLoopData = $propietarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $x++; ?>
            <?php if($x == $contador): ?>
                <?php $y = ''; ?>
            <?php endif; ?>
             <strong><?php echo e($value->DIRECCION .' - '.$value->NOM_DISTRITO); ?></strong><?php echo e($y); ?>

                
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
    <?php else: ?>
        <strong><?php echo e($propietarios[0]->DIRECCION .' - '.$propietarios[0]->NOM_DISTRITO); ?></strong>
    <?php endif; ?>



    

 <?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/nulidad/components/resolucion/parrafo-res-nulidad-tercero.blade.php ENDPATH**/ ?>