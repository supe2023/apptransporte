<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>

<style>
    body {
        border: 0px;
        padding: 0px;
    }

    p {
        font-family: helvetica;
    }

    .text {
        font-size: 0.9rem;
    }
    footer {
        position: fixed;
        bottom: -10px;
        left: 0px;
        right: 0px;
        height: 50px;
        color: black;
        text-align: center;
        font-size:0.7rem;
    }
    span{
        font-family: helvetica;
    }
    td{
        font-family: helvetica;
    }

    .negrita{
        font-weight: bold;
    }

    .page-break {
        page-break-after: always;
    }
</style>

<?php
    /* Extraer las dos imágenes base64 embebidas en CARGO.blade.php */
    $cargoFile = file_get_contents(resource_path('views/reporte/apelacion/CARGO.blade.php'));

    /* Logo institucional (PNG) */
    preg_match('/src="(data:image\/png;base64,[^"]+)"/', $cargoFile, $logoMatch);
    $logoSrc = $logoMatch[1] ?? '';

    /* Imagen de firma/sello (JPEG) */
    preg_match('/src="(data:image\/jpeg;base64,[^"]+)"/', $cargoFile, $firmaMatch);
    $firmaSrc = $firmaMatch[1] ?? '';

    unset($cargoFile);
?>

<body>

<?php $__currentLoopData = $cargos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cargo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php
        $remito                   = $cargo['remito'];
        $sistema_reclamo          = $cargo['sistema_reclamo'];
        $papeleta                 = $cargo['papeleta'];
        $doc                      = $cargo['doc'];

        $barcodeGen = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $barcodeBase64 = !empty($doc->CODIGO_BARRA)
            ? base64_encode($barcodeGen->getBarcode($doc->CODIGO_BARRA, $barcodeGen::TYPE_CODE_128))
            : null;

        $fecha = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d');
        $nomGerencia = ($fecha < '2023-02-06')
            ? 'Gerencia General de Transporte Urbano'
            : 'Gerencia de Transporte y Movilidad Urbana';

        if ($remito->tipo_documento_id == '006' || $remito->tipo_documento_id == '008') {
            $nomDocumento = 'Carta';
        } elseif ($remito->tipo_documento_id == '007') {
            $nomDocumento = 'Memorando';
        } else {
            $nomDocumento = 'Resolución Gerencial';
        }
    ?>

    <table border="0" cellpadding="0" cellspacing="0" style="width:100%; margin-top:-2%;">
        <tr>
            <td style="vertical-align:middle;">
                <table border="0" cellpadding="0" cellspacing="0" style="line-height:1;">
                    <tr>
                        <td rowspan="3" style="padding-right:4px;"><img style="height:50px;" src="<?php echo e($logoSrc); ?>"></td>
                        <td style="padding-bottom:0px;"><span style="font-family:Helvetica,Arial,sans-serif; font-size:12px;">&nbsp; Municipalidad Provincial del Callao</span></td>
                    </tr>
                    <tr>
                        <td><span style="font-family:Helvetica,Arial,sans-serif; font-size:12px;">&nbsp; Gerencia de Fiscalización y Transporte</span></td>
                    </tr>
                </table>
            </td>
            <?php if($barcodeBase64): ?>
            <td style="width:200px; text-align:center; vertical-align:top;">
                <img style="width:250px; height:40px;" src="data:image/png;base64,<?php echo e($barcodeBase64); ?>" alt="<?php echo e($doc->CODIGO_BARRA); ?>">
                <br><span style="font-size:1rem; margin-top: 5px; font-family:helvetica; letter-spacing:1px; font-weight:bold;"><?php echo e($doc->CODIGO_BARRA); ?></span>
            </td>
            <?php endif; ?>
        </tr>
    </table>

    <div style="width:100%;">
        <span style="font-size: 1.0rem;font-weight:bold;"><u style="padding-left:8px;">CARGO DE NOTIFICACIÓN</u></span>
        <table style="width: 100%;font-size:0.7rem;margin-top:10px" cellspacing="0">
            <tr>
                <td class="negrita" style="width: 10%;padding-left:8px;">DESTINATARIO</td>
                <td class="negrita" style="width: 5%">:</td>
                <td class="negrita" style="width: 85%;">
                    <span><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?>

                    </span>
                </td>
            </tr>
            <tr>
                <td class="negrita" style="width: 10%;padding-left:8px;">DIRECCIÓN</td>
                <td class="negrita" style="width: 5%">:</td>
                <td class="negrita" style="width: 85%;">
                    <span><?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?>

                    </span>
                </td>
            </tr>
            <tr>
                <td class="negrita" style="width: 10%;padding-left:8px;">DISTRITO</td>
                <td class="negrita" style="width: 5%">:</td>
                <td class="negrita" style="width: 85%;">
                    <span>
                        <?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?>

                    </span>
                </td>
            </tr>
        </table>

        <span class="negrita" style="font-size: 0.759rem;padding-left:8px;">I. DOCUMENTO</span>
        <table style="width: 100%;font-size:0.7rem; padding-left:10px;" cellspacing="0" border="1">
            <tr>
                <td style="width: 100%;font-size:0.7rem; padding: 5px;">
                    <?php echo e($nomDocumento); ?> N°<?php echo e($remito->numero_doc); ?>-<?php echo e($remito->periodo); ?>-<?php echo e($remito->sigla_doc); ?>  de fecha <?php echo e(\Carbon\Carbon::parse($remito->fecha)->format('d/m/Y')); ?>.<br>
                    Ref: <?php $__env->startComponent('reporte.apelacion.components.resolucion.expedientecargo',['sistema_reclamo'=>$sistema_reclamo,'remito'=>$remito]); ?> <?php echo $__env->renderComponent(); ?> <br>Placa N° <?php echo e($papeleta->PLACA); ?>    Papeleta N° <?php echo e($papeleta->NRO_PAPELETA); ?>

                </td>
            </tr>
        </table>
        
        <table style="width: 100%;" cellspacing="0">
            <tr>
                <td style="width: 100%;margin-top:10px;">
                    <img width="710" src="<?php echo e($firmaSrc); ?>">
                </td>
            </tr>
        </table>

    </div>

    <?php if(!$loop->last): ?>
        <div class="page-break"></div>
    <?php endif; ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

</body>

</html>
<?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/CARGO_NOTIFICACION_INDIVIDUAL.blade.php ENDPATH**/ ?>