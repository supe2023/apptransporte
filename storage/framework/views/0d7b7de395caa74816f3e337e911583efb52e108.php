<div class="segundo_footer">
    <hr>
    <p class="parrafo_footer" style="text-align: justify; margin-bottom: 0;">
        <sup>1</sup>Hoy – <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha, 0)); ?>, conforme a lo dispuesto en la
        Ordenanza Municipal N°<?php echo e($remito->getOrdenanzaMunicipalByFecha($remito->fecha)); ?>,
        <?php if($remito->getOrdenanzaMunicipalByFecha($remito->fecha) == '015-2023/MPC'): ?>
            publicada el 30 de agosto del 2023,
        <?php else: ?>
            &nbsp;
        <?php endif; ?> que aprueba el Manual de Operaciones del Programa del Órgano Desconcentrado del
        Sistema de Servicio de Tránsito, Transporte y Movilidad Urbana y
        Funciones (ROF de la Municipalidad Provincial del Callao), y Decreto de Alcaldía
        N°<?php echo e($remito->getDecretoAlcaldiaByFecha($remito->fecha)); ?>, <?php if($remito->getOrdenanzaMunicipalByFecha($remito->fecha) == '015-2023/MPC'): ?>
            publicado el
            30 de agosto del 2023
        <?php else: ?>
            &nbsp;
        <?php endif; ?> que aprueba el Manual de Operaciones del Programa del Órgano Desconcentrado del
        Sistema
        de Servicio de Tránsito, Transporte y Movilidad Urbana.

    </p>
</div>
<?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/resolucion/segundofooter.blade.php ENDPATH**/ ?>