<?php $__env->startComponent('reporte.apelacion.components.memorandum.nuevoheader', [
    'periodo' => $remito->apelacion_periodo->descripcion,
    'fecha' => $remito->fecha,
]); ?>
<?php echo $__env->renderComponent(); ?>

<?php
    $nuevoIndicadorInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d') >= '2025-04-01' ? 'A' : '';
?>

<?php $__env->startSection('content'); ?>
    <div style="width:80%;padding-left:10%">

        <center style="padding-top: 10px;font-size:1rem;">
            <strong><u><?php echo e($remito->tipo_documento->descripcion); ?> N° <?php if($remito->numero_doc != null || $remito->numero_doc != ''): ?>
                        <?php echo e($remito->numero_doc); ?>

                    <?php else: ?>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <?php endif; ?>-<?php echo e($remito->periodo); ?>-<?php echo e($remito->sigla_doc); ?></u></strong>
        </center>
        <br/>
        <table style="width: 100%;">
            <tr>
                <td style="width: 20%"><strong>A</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 5px;">
                    <span><?php echo e($remito->destino->empleado_destino->cargo); ?>

                        <?php echo e($remito->destino->empleado_destino->nombre_completo); ?><br><strong><?php echo e($remito->destino->dependencia->cargo); ?></strong>
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%"><strong>DE</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 5px;">
                    <span><?php echo e($remito->empleado_emisor->cargo); ?>

                        <?php echo e($remito->empleado_emisor->nombre_completo); ?><br><strong><?php echo e($remito->dependencia->cargo); ?></strong>
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%"><strong>ASUNTO</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 5px;">
                    <span>
                        Devolución de recurso impugnatorio por papeleta de infracción cancelada
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%"><strong>REF</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 5px;">
                    <p>
                        a) Expediente Administrativo <strong>N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong><br>
                        b) Papeleta de Infracción <strong>N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong><br>
                        c) Informe <strong>N°<?php echo e($remito_informe->numero_doc.$nuevoIndicadorInforme); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong>
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 20%"><strong>FECHA</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 5px;">
                    <span>
                        Callao, <?php echo e($remito->getFechaFormateada($remito->fecha)); ?>

                    </span>
                </td>
            </tr>
        </table>
        <hr>
        <p style="font-size:13px;text-align:justify">
            Tengo el agrado de dirigirme a usted, para expresarle mis saludos cordiales y asimismo manifestarle con relación
            a los documentos de la referencia, sobre recurso impugnatorio planteado por <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, con relación a
            la <strong><?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION,$papeleta->COD_INFRACCION)); ?> N°<?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong></strong> de fecha <strong><?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>, referida a
            la Papeleta de Infracción de Tránsito <strong>N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong> de fecha <strong><?php echo e($remito->getFechaFormateada($papeleta->FEC_PAPELETA)); ?></strong>.
        </p>

        <p style="font-size:13px;text-align:justify">
            Que, sobre el particular, de la revisión en el sistema informático de consulta de papeletas de tránsito de la
            comuna edil, se visualiza que la citada Papeleta de Infracción de Tránsito <strong>N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong>, ha sido cancelada por el
            administrado con la suma total de S/ <?php echo e(($pagos) ? $pagos['MONTO'] : ''); ?> (<?php echo e(($pagos) ? $pagos['MONTO_LETRAS'] : ''); ?>)  , mediante recibo de pago N° <?php echo e(($pagos) ? $pagos['NRO_RECIBOS'] : ''); ?>,
            de fecha <?php echo e(($pagos) ? $pagos['FEC_RECIBOS'] : ''); ?>, según se puede observar del reporte adjuntado al presente; reconociendo así,
            la infracción contenida y la sanción impuesta por la comisión de dicha infracción, conforme a lo dispuesto en el
            artículo 336 del TUO del Reglamento Nacional de Tránsito; por lo que, en consecuencia <strong>CARECE DE OBJETO</strong>
            pronunciamiento de este Despacho al respecto.
        </p>

        <p style="font-size:13px;text-align:justify">
            En tal sentido, se remite los actuados y sus acumulados, para la continuación del procedimiento que corresponda.
        </p>

        <br>

        <?php $__env->startComponent('reporte.apelacion.components.memorandum.nuevafirma', [
            'firma' => $remito->apelacion_firma->firma,
            'inicial' => $remito->empleado_emisor->inicial,
            'sigla_abg' => $remito->sigla_abg,
        ]); ?>
        <?php echo $__env->renderComponent(); ?>


    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reporte.apelacion.layouts.app-memorandum', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/MEMORANDO03.blade.php ENDPATH**/ ?>