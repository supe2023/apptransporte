<?php
    $contador = count($remito->getExpedientesCPK());
    $x = ' y';
    $coma = ',';
?> Los expedientes Administrativos <?php if($sistema_reclamo->sistema_reclamo_administrado->TIP_DOCUMENTO == '002'): ?>
    <?php $__currentLoopData = $remito->getExpedientesCPK(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo e($value->NRO_DOC_RECLAMO); ?> de <?php echo e($value->FECHA_LARGA); ?><?php if($value->item != '1'): ?>
            <?php echo e($x); ?><?php else: ?><?php echo e($coma); ?>

        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> presentados por <?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?> identificado con
        D.N.I. N° <?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?>, señalando domicilio en
        <?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?>

        <?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?>; mediante el cual interpone Recurso de Apelación
        contra la Resolución Gerencial de Sanción N°
        <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . '-MPC-GGTU/GTT' : 'S/N'); ?>

        de fecha
        <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>;<?php endif; ?>
        <?php if($sistema_reclamo->sistema_reclamo_administrado->TIP_DOCUMENTO != '002'): ?>
            <?php $__currentLoopData = $remito->getExpedientesCPK(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($value->NRO_DOC_RECLAMO); ?> de fecha <?php echo e($value->FECHA_LARGA); ?>y
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php if($value->item != '1'): ?>
                    y
                <?php endif; ?>, presentado por
                <?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?>, con R.U.C. N°
                <?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?>, representado por
                <?php echo e($sistema_reclamo->APE_NOM_REPRESENTANTE); ?> identificado con D.N.I. N°
                <?php echo e($sistema_reclamo->NRO_DOC_REPRESENTANTE); ?>, señalando domicilio en
                <?php echo e($sistema_reclamo->DIR_REPRESENTANTE); ?> <?php echo e($sistema_reclamo->ubigeo_representante); ?>; mediante el
                cual interpone Recurso de Apelación contra la Resolución Gerencial de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . '-MPC-GGTU/GTT' : 'S/N'); ?>

                de fecha
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>;
            <?php endif; ?>
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/resolucion/vistoapelaciondescargo.blade.php ENDPATH**/ ?>