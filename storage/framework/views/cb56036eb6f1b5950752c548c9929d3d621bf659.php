<?php $__env->startComponent('reporte.apelacion.components.carta.nuevoheader', [
    'periodo' => $remito->apelacion_periodo->descripcion,
    'remito' => $remito,
]); ?>
<?php echo $__env->renderComponent(); ?>

<?php
    $indicadorNuevaGerencia = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d') >= '2025-11-01' ? 'CF' : 'MP';
?>


<?php $__env->startSection('content'); ?>
    <div style="width:80%;padding-left:10%">

        <p style="padding-top: 10px;font-size:1rem; text-align: left;">
            <strong><u><?php echo e($remito->tipo_documento->descripcion); ?> N° <?php if($remito->numero_doc != null || $remito->numero_doc != ''): ?>
                        <?php echo e($remito->numero_doc); ?>

                    <?php else: ?>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <?php endif; ?>-<?php echo e($remito->periodo); ?>-<?php echo e($remito->sigla_doc); ?></u></strong>
        </p>


        <p style="font-size:13px;text-align:justify;margin-top:3%;">
            Señor:<br />
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong><br />
            <span><?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?><?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?>

            </span>
        </p>
        <p style="font-size:13px;text-align:justify;text-decoration:underline;">
            <strong>PRESENTE.-</strong>
        </p>

        <br />

        <p style="font-size:13px;text-align:justify;">
            <strong>REF.:</strong>
            <span style="margin-left: 10%;font-weight:700;">
                Expediente Administrativo N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?>

                <?php if(count($remito->expedientes)): ?>
                    <br>
                    <?php $__currentLoopData = $remito->expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span style="margin-left:18%;font-weight:700;">Expediente Administrativo N°
                            <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?> <br /></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    &nbsp;
                <?php endif; ?>
            </span>
        </p>


        <p style="font-size:13px;text-align:justify;margin-top:3%;">
            Tengo el agrado de dirigirme a usted, para saludarlo cordialmente y, a su vez manifestarle que, en atención al
            documento de la referencia, por el cual formula recurso impugnatorio, vinculado al procedimiento administrativo
            sancionador instaurado mediante la Papeleta <strong>N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($papeleta->FEC_PAPELETA)); ?></strong>.
        </p>

        <?php if($indicadorNuevaGerencia === 'MP'): ?>
            <p style="font-size:13px;text-align:justify">

                Que, sobre el particular, de la revisión en el sistema informático de consulta de papeletas de tránsito de
                la
                comuna edil, se visualiza que la citada Papeleta de Infracción de Tránsito
                <strong>N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong>, ha sido cancelada por el
                administrado con la suma total de S/ <?php echo e($pagos ? $pagos['MONTO'] : ''); ?>

                (<?php echo e($pagos ? $pagos['MONTO_LETRAS'] : ''); ?>), mediante recibo de pago N°
                <?php echo e($pagos ? $pagos['NRO_RECIBOS'] : ''); ?>, de fecha <?php echo e($pagos ? $pagos['FEC_RECIBOS'] : ''); ?>;
                reconociendo así, la infracción contenida y la sanción impuesta por la comisión
                de dicha infracción, conforme a lo dispuesto en el artículo 336 del TUO del Reglamento Nacional de Tránsito;
                por
                lo que, en consecuencia <strong>CARECE DE OBJETO</strong> pronunciamiento de este Despacho al respecto.
            </p>

            <p style="font-size:13px;text-align:justify">
                Asimismo, se deriva copia del presente a la Subgerencia de Procedimiento Sancionador dependiente de la
                Gerencia
                de Fiscalización y Transporte para que proceda con el <strong>ARCHIVO DEFINITIVO</strong> en virtud de la
                cancelación efectuada,
                conforme a sus atribuciones y de acuerdo a lo señalado en la presente carta.
            </p>
        <?php else: ?>
            <p style="font-size:13px;text-align:justify">
                Que, sobre el particular, de la revisión en el sistema informático de consulta de papeletas de tránsito de
                la comuna edil, se visualiza que la citada Papeleta de Infracción de Tránsito <strong>N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong>,
                ha sido cancelada
                por el administrado con la suma total de <strong>S/ <?php echo e($pagos ? $pagos['MONTO'] : ''); ?></strong> (<?php echo e($pagos ? $pagos['MONTO_LETRAS'] : ''); ?>), mediante
                recibo de pago <strong>N° <?php echo e($pagos ? $pagos['NRO_RECIBOS'] : ''); ?></strong>, de fecha <?php echo e($pagos ? $pagos['FEC_RECIBOS'] : ''); ?>; reconociendo así, la
                infracción contenida y
                la sanción impuesta por la comisión de dicha infracción, conforme a lo dispuesto en el numeral 1.1 segundo
                párrafo y numeral 1.2 del artículo 336 del TUO del Reglamento Nacional de Tránsito - Código de Tránsito;
                aprobado por el Decreto Supremo N° 016-2009-MTC y sus modificatorias; <strong
                    style="font-style: italic;font-size:13px;">“Recibida la copia de la papeleta de
                    infracción, el presunto infractor, ya sea conductor o peatón, según corresponda, puede: 1. Si existe
                    reconocimiento voluntario de la infracción (…); Ante la cancelación correspondiente, la Municipalidad
                    Provincial competente (…), dará por concluido el procedimiento administrativo, sin perjuicio de su
                    ingreso
                    en el Registro Nacional de Sanciones. 1.2. El pago es el reconocimiento de la infracción y sanción
                    impuesta
                    (…)”</strong> por lo que, el <strong style="font-size:13px;">Procedimiento Administrativo Sancionador</strong> debe
                <strong  style="font-size:13px;">CONCLUIRSE</strong>.

            </p>

            <p style="font-size:13px;text-align:justify">
                En ese sentido, se deriva copia del presente a la Subgerencia de Procedimiento Sancionador dependiente de la
                Gerencia de Fiscalización y Transporte para que proceda conforme a lo indicado anteriormente en virtud de la
                cancelación efectuada, conforme a sus atribuciones y de acuerdo a lo señalado en la presente carta.
            </p>
        <?php endif; ?>

        <p style="font-size:13px;text-align:justify">
            Sin otro particular, quedo a Usted.
        </p>

        <br>

        <?php $__env->startComponent('reporte.apelacion.components.carta.nuevafirma', [
            'firma' => $remito->apelacion_firma->firma_sello,
            'inicial' => $remito->empleado_emisor->inicial,
            'sigla_abg' => $remito->sigla_abg,
        ]); ?>
        <?php echo $__env->renderComponent(); ?>


    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reporte.apelacion.layouts.app-carta', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/CARTA01.blade.php ENDPATH**/ ?>