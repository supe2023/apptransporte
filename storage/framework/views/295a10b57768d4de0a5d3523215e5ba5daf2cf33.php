<?php
    $firstCargo        = $todosLosCargos[0];
    $administradoAnexo = $firstCargo['sistema_reclamo']->sistema_reclamo_administrado;
    $nroOrdenAnexo     = $firstCargo['doc']->NRO_ORDEN .'-'. $firstCargo['doc']->NRO_CORRELATO; // Ejemplo de cómo generar un nuevo número de orden para el anexo

    $barcodeGenAnexo    = new \Picqer\Barcode\BarcodeGeneratorPNG();
    $barcodeAnexoBase64 = base64_encode(
        $barcodeGenAnexo->getBarcode($nroOrdenAnexo, $barcodeGenAnexo::TYPE_CODE_128)
    );
?>


<table border="0" cellpadding="0" cellspacing="0" style="width:100%; margin-top:-2%;">
    <tr>
        <td style="vertical-align:middle;">
            <table border="0" cellpadding="0" cellspacing="0" style="line-height:1;">
                <tr>
                    <td rowspan="2" style="padding-right:4px;"><img style="height:50px;" src="<?php echo e($logoSrc); ?>"></td>
                    <td><span style="font-family:Helvetica,Arial,sans-serif; font-size:12px;">&nbsp; Municipalidad Provincial del Callao</span></td>
                </tr>
                <tr>
                    <td><span style="font-family:Helvetica,Arial,sans-serif; font-size:12px;">&nbsp; Gerencia de Fiscalización y Transporte</span></td>
                </tr>
            </table>
        </td>
        <td style="width:200px; text-align:center; vertical-align:top;">
            <img style="width:250px; height:40px;" src="data:image/png;base64,<?php echo e($barcodeAnexoBase64); ?>" alt="<?php echo e($nroOrdenAnexo); ?>">
            <br><span style="font-size:1rem; margin-top:5px; font-family:helvetica; letter-spacing:1px; font-weight:bold;"><?php echo e($nroOrdenAnexo); ?></span>
        </td>
    </tr>
</table>


<div style="text-align:center; margin-top:10px; margin-bottom:8px;">
    <span style="font-size:1.0rem; font-weight:bold; font-family:Helvetica,Arial,sans-serif; text-decoration:underline;">
        ANEXO N° 01 – CARGO DE NOTIFICACIÓN N° <?php echo e($nroOrdenAnexo); ?>

    </span>
</div>


<span style="font-size:0.75rem; font-weight:bold; font-family:Helvetica,Arial,sans-serif; padding-left:8px;">I. DATOS DEL PROPIETARIO DEL VEHÍCULO :</span>
<table style="width:100%; font-size:0.7rem; margin-top:4px;" cellspacing="0" border="1">
    <tr>
        <td style="width:28%; padding:5px 9px; font-weight:bold;">Nombre / Razón Social</td>
        <td style="width:72%; padding:5px 9px;"><?php echo e($administradoAnexo->APE_NOM); ?></td>
    </tr>
    <tr>
        <td style="padding:5px 9px; font-weight:bold;">DNI / RUC</td>
        <td style="padding:5px 9px;"><?php echo e($administradoAnexo->NRO_DOCUMENTO); ?></td>
    </tr>
    <tr>
        <td style="padding:5px 9px; font-weight:bold;">Dirección</td>
        <td style="padding:5px 9px;"><?php echo e($administradoAnexo->DIRECCION); ?></td>
    </tr>
    <tr>
        <td style="padding:5px 9px; font-weight:bold;">Distrito</td>
        <td style="padding:5px 9px;"><?php echo e($administradoAnexo->ubigeo); ?></td>
    </tr>
</table>


<span style="font-size:0.75rem; font-weight:bold; font-family:Helvetica,Arial,sans-serif; padding-left:8px; margin-top:10px; display:block;">II. RESOLUCIONES GERENCIALES :</span>
<table style="width:100%; font-size:0.7rem; margin-top:4px;" cellspacing="0" border="1">
    <thead>
        <tr style="background-color:#e8e8e8;">
            <th style="padding:6px 9px; text-align:center;">Papeleta N°</th>
            <th style="padding:6px 9px; text-align:center;">Placa</th>
            <th style="padding:6px 9px; text-align:center;">Expediente</th>
            <th style="padding:6px 9px; text-align:center;">Resolución Gerencial</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $todosLosCargos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cargo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td style="padding:5px 9px; text-align:center;"><?php echo e($cargo['papeleta']->NRO_PAPELETA); ?></td>
            <td style="padding:5px 9px; text-align:center;"><?php echo e($cargo['papeleta']->PLACA); ?></td>
            <td style="padding:5px 9px; text-align:center;"><?php echo e($cargo['doc']->NRO_EXPEDIENTE); ?></td>
            <td style="padding:5px 9px; text-align:center;"><?php echo e($cargo['doc']->NRO_RESOLUCION); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>


<div style="margin-top:10px; font-size:0.7rem; font-family:Helvetica,Arial,sans-serif;">
    <span style="font-weight:bold; padding-left:8px;">III. OBSERVACIONES:</span>
    <div style="border:1px solid #000; min-height:50px; margin-top:4px; padding:7px;"></div>
</div>


<div style="margin-top:10px; font-size:0.65rem; font-family:Helvetica,Arial,sans-serif; border:1px solid #000; padding:8px;">
    <strong>IMPORTANTE:</strong> Para consultas puede acercarse a la oficina de atención al ciudadano de la Gerencia de Fiscalización y Transporte ubicada en Jr. Supe 521, Callao o a cualquiera de nuestras agencias en el horario de lunes a viernes de 8:00 am a 4:00 pm y sábados de 9:00 am a 12:30 pm, o contactar a la central telefónica 01 201-6411 / 01 572-7991 anexos 1207 y 1211 o escribir a los números de whatsapp 910089978 / 945102940.
</div>
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/ANEXO_CARGO_NOTIFICACION.blade.php ENDPATH**/ ?>