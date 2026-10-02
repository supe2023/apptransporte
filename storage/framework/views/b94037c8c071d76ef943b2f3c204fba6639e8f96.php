
<?php
$ger_gtt = 'Gerencia de Transporte y Tránsito';
$ger_ggtu = 'Gerencia General de Transporte Urbano';
if(\Carbon\Carbon::parse($fecha)->format('Y-m-d')>='2023-02-06'){
    $ger_gtt = 'SubGerencia de Fiscalizacion de Transito y Transporte';
    $ger_ggtu = 'Gerencia de Transporte y Movilidad Urbana';
}
?>

<footer style="width:90%;padding-left:5%">
    <hr>
    <strong><?php echo e(strtoupper($ger_ggtu)); ?></strong><br>
    <strong><?php echo e(strtoupper($ger_gtt)); ?></strong><br>
    <span>Jr. Supe N° 521 Urb. Santa Marina Sur - Callao TELÉFONO: 201-6411 Anexo 1211</span>
</footer><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/informe/footer.blade.php ENDPATH**/ ?>