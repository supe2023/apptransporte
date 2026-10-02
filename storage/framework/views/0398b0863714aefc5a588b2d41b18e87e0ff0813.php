<?php $__env->startComponent('reporte.apelacion.components.informe.nuevoheader', [
    'periodo' => $remito->apelacion_periodo->descripcion,
    'fecha' => $remito->fecha,
]); ?>
<?php echo $__env->renderComponent(); ?>
<?php $__env->startSection('content'); ?>
    <?php $exp_copia =($remito->exp_copia == 'ORIGINAL') ? "(original)" : "(con copia)"; ?>

    <div style="width:90%;padding-left:5%">

        <center style="padding-top: 8px;font-size:1rem;font-family: 'helvetica'; text-decoration:underline ">
            <strong><?php echo e($remito->tipo_documento->descripcion); ?> N°
                <?php echo e($remito->numero_doc); ?>-<?php echo e($remito->periodo); ?><?php echo e($remito->getSiglasByFecha($remito->fecha)); ?></strong>
        </center>
        <br>
        <table style="width: 100%;font-family: 'helvetica'; font-size:14px">
            <tr>
                <td class="general" style="width: 20%">A</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <span><b><?php echo e($remito->destino->empleado_destino->cargo); ?>

                            <?php echo e($remito->destino->empleado_destino->nombre_completo); ?></b><br><?php echo e($remito->destino->dependencia->cargo); ?>

                        <?php echo e($remito->destino->empleado_des_id == '00009' ? '(e)' : ''); ?>

                    </span>
                </td>
            </tr>
            <tr>
                <td class="general" style="width: 20%">DE</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <span><b><?php echo e($remito->empleado_emisor->cargo); ?>

                            <?php echo e($remito->empleado_emisor->nombre_completo); ?></b><br><?php echo e($remito->dependencia->cargo); ?>

                    </span>
                </td>
            </tr>
            <tr>
                <td class="general" style="width: 20%">ASUNTO</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <span style="text-transform: uppercase; font-weight:700">
                        <?php echo e($remito->asunto); ?>

                    </span>
                </td>
            </tr>
            <tr>
                <td class="general" style="width: 20%">REFERENCIA</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <p style="text-transform: uppercase; font-weight:700; font-family: 'helvetica'">
                        Expediente Administrativo N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?> <span
                            style="text-transform: lowercase !important"><?php echo e($exp_copia); ?></span><br>
                        <?php if(count($remito->expedientes)): ?>
                            <?php $__currentLoopData = $remito->expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                Expediente Administrativo N°<?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?>

                                <span style="text-transform: lowercase !important"><?php echo e($exp_copia); ?></span><br>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            &nbsp;
                        <?php endif; ?>
                        <span
                            style="text-indent: 20px;">&#8226;&emsp;<?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?>

                        </span>
                    </p>
                </td>
            </tr>
            <tr>
                <td class="general" style="width: 20%">FECHA</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <span>
                        Callao, <?php echo e($remito->getFechaFormateada($remito->fecha)); ?>

                    </span>
                </td>
            </tr>
        </table>
        <hr>
        <p style="font-size:13px;text-align:justify">
            Tengo a bien dirigirme a Usted, en aplicación de lo dispuesto en el artículo 220° del TUO de la Ley N° 27444 –
            Ley del Procedimiento Administrativo General, a efectos de elevar el Recurso de Apelación interpuesto contra la
            <strong>Resolución Gerencial de
                Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : '        '); ?></strong>,
            y actuados que dieron origen a la
            expedición de la misma.
        </p>

        <p style="font-size:12.8px;text-align:justify;">
            En ese contexto, habiéndose verificado la existencia de expedientes administrativos en trámite, que guardan
            conexión, en aplicación del artículo 160° de T.U.O.de la Ley N° 27444 - Ley del Procedimiento Administrativo
            General, aprobado mediante D.S. N° 004-2019-JUS de fecha 25.01.2019, se procede a derivar los siguientes
            expedientes para su respectiva atención:
        </p>

        <p class="general" style="font-size:13px;text-align:justify; text-indent:13%">
            Expediente Administrativo N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?> - Fecha:
            <?php echo e($remito->getFormatFecha($remito->reclamo_procesado->fecha)); ?> <?php echo e($exp_copia); ?>

            <?php if(count($remito->expedientes)): ?>
                <br>
                <?php $__currentLoopData = $remito->expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span style="margin-left:13%">Expediente Administrativo N°
                        <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?> - Fecha:
                        <?php echo e($remito->getFormatFecha($value->expediente->sistema_reclamo->FEC_DOC_RECLAMO)); ?>

                        <?php echo e($exp_copia); ?> </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                &nbsp;
            <?php endif; ?>
        </p>


        <p style="font-size:13px;text-align:justify">
            Del mismo modo, resulta pertinente indicar que el recurso administrativo interpuesto por el administrado, reúne
            los requisitos establecidos en los artículos 124° y 221° del T.U.O.de la Ley N° 27444 - Ley del Procedimiento
            Administrativo General, aprobado mediante D.S. N° 004-2019-JUS de fecha 25.01.2019; motivo por el cual, se
            elevan todos los antecedentes a su despacho, por ser la instancia competente para resolver el presente recurso
            impugnatorio, en conformidad a lo dispuesto en el artículo 159° inciso y) del Reglamento de Organización y
            Funciones - ROF de la Municipalidad Provincial del Callao, aprobado mediante Ordenanza Municipal N° 015-2023/MPC
            de fecha 12.06.2023, así como también en atención a las funciones establecidas en el artículo 21° literal o) y
            artículo 24° literal l) del Manual de Operaciones del Órgano Desconcentrado del Sistema de Servicios de
            Tránsito, Transporte y Movilidad Urbana de la Municipalidad Provincial del Callao, aprobado por Decreto de
            Alcaldía N° 017-2023-ALC/MPC de fecha 02.08.2023.
        </p>
        <p style="font-size:13px;text-align:justify">
            Finalmente, estando a las consultas realizadas se precisa lo siguiente:
        </p>
        <p class="general" style="font-size:13px;text-align:justify">
            Estado de la Papeleta&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: PENDIENTE<br>
            Proceso Administrativo sancionador&nbsp;: VIGENTE
        </p>
        <?php $__env->startComponent('reporte.apelacion.components.informe.nuevafirma', [
            'firma' => $remito->apelacion_firma->firma,
            'inicial' => $remito->empleado_emisor->inicial,
            'sigla_abg' => $remito->sigla_abg,
        ]); ?>
        <?php echo $__env->renderComponent(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reporte.apelacion.layouts.app-informe', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/INFORME03.blade.php ENDPATH**/ ?>