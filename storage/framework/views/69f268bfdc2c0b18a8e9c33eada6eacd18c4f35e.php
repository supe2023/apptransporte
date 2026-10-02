<?php if($remito->numero_emision=="0000018694" || $remito->numero_emision=="00000018695" || $remito->numero_emision=="0000018697" || $remito->numero_emision=="0000018812" || $remito->numero_emision=="0000018813" || $remito->numero_emision=="0000018814" || $remito->numero_emision=="0000018815" || $remito->numero_emision=="0000018816" ): ?>
 <?php echo $remito->observacion_fecha_blanco; ?>

<?php else: ?>
       {{($remito)?$remito->getFechaFormateada($remito->fecha):''}
<?php endif; ?><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/resolucion/fecha.blade.php ENDPATH**/ ?>