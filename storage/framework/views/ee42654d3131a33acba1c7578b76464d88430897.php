    
    <?php
    $contador = count($propietarios);
    $x = 0;
    $y = 'y';
    ?>
    
    <?php if($contador>1): ?>
    referidos a 
            <?php $__currentLoopData = $propietarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $x++; ?>
            <?php if($x == $contador): ?>
                <?php $y = ''; ?>
            <?php endif; ?>
             <strong><?php echo e(trim($value->APE_NOM)); ?></strong>, con domicilio en <?php echo e($value->DIRECCION." - ".$value->NOM_DISTRITO); ?> <?php echo e($y); ?>

                
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
    <?php else: ?>
        referido a 
        <strong><?php echo e(trim($propietarios[0]->APE_NOM)); ?></strong>, con domicilio en <?php echo e($propietarios[0]->DIRECCION." - ".$propietarios[0]->NOM_DISTRITO); ?>

    <?php endif; ?>



    

 <?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/nulidad/components/resolucion/parrafo-res-nulidad-primero.blade.php ENDPATH**/ ?>