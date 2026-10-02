<?php
$contador = count($propietarios);
$x = 0;
$y = ' y';
?>

<?php if($contador>1): ?>
        <?php $__currentLoopData = $propietarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $x++; ?>
            <?php if($x == $contador): ?>
                <?php $y = ''; ?>
            <?php endif; ?>

            <?php if($item >= '1'): ?>

                <strong><?php echo e($value->APE_NOM); ?></strong> a su
                domicilio registrado en RENIEC, sito en
                <strong><?php echo e($value->DIRECCION . ' ' . $value->NOM_DISTRITO . ' - ' . $value->NOM_DEPARTAMENTO); ?></strong> <?php echo e($y); ?>

            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
<?php else: ?>
    <strong><?php echo e($propietarios[0]->APE_NOM); ?></strong>
<?php endif; ?>





<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/nulidad/components/resolucion/parrafo-res-nulidad-quinto.blade.php ENDPATH**/ ?>