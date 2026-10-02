<?php $__env->startComponent('reporte.apelacion.components.informeabogado.nuevoheader', [
    'periodo' => $remito->apelacion_periodo->descripcion,
    'fecha' => $remito->fecha,
]); ?>
<?php echo $__env->renderComponent(); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $anioActual = \Carbon\Carbon::now()->format('Y');
        $anioResolucion = \Carbon\Carbon::parse($remito->fecha)->format('Y');
        $nuevoIndicadorInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d') >= '2025-04-01' ? 'A' : '';
    ?>

    <div style="width:85%;padding-left:7%">
        <center style="padding-top: 10px;font-size:1rem; text-decoration: underline;">
            <strong> INFORME N°
                <?php echo e(substr('000000' . intval($remito->informe_abg), -6)); ?>-<?php echo e($anioResolucion); ?>-<?php echo e($remito->sigla_doc); ?>-<?php echo e($usuario_encargado ? strtoupper($usuario_encargado->sigla) : $remito->sigla_abg); ?></strong>
        </center>
        <br>
        <table style="width: 100%;">
            <tr>
                <td style="width: 20%">A</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span><?php echo e($remito->destino->empleado_destino->cargo); ?>

                        <?php echo e($remito->destino->empleado_destino->nombre_completo); ?><br><strong><?php echo e($remito->destino->dependencia->cargo); ?></strong>
                        <?php echo e($remito->destino->empleado_des_id == '00009' ? '(e)' : ''); ?>

                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">DE</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>Abog. <?php echo e($usuario_encargado->nombres); ?>

                        <?php echo e($usuario_encargado->apellidos); ?><br><strong><?php echo e($usuario_encargado->cargo); ?></strong>

                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">ASUNTO</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        Se remite proyecto de resolución gerencial
                    </span>
                    
                </td>
            </tr>
            <tr>
                <td style="width: 20%">REFERENCIA</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <p>
                        Informe <strong>N°
                            <?php echo e($remito_informe->numero_doc . $nuevoIndicadorInforme); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong><br />
                        <?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION)); ?>

                        <strong>N°
                            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong><br />
                        Papeleta de Infracción<strong> N° <?php echo e($papeleta->NRO_PAPELETA); ?></strong><br />
                        Expediente Administrativo<strong> N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?>

                            (Copia)</strong><br>
                        <?php if(count($remito->expedientes)): ?>
                            <?php $__currentLoopData = $remito->expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                Expediente Administrativo <strong>N°
                                    <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?> (Copia)</strong> <br>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                        <?php endif; ?>
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">FECHA</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        Callao, <?php echo e($remito->getFechaFormateada($remito->fecha)); ?>

                    </span>
                </td>
            </tr>
        </table>
        <hr>

        <?php if(($remito->tipo == '47' || $remito->tipo == '48') && $remito->resultado == 'NULIDAD DE OFICIO'): ?>
            <p style="font-size:0.9rem;text-align:justify !important;">
                Tengo el agrado de dirigirme a usted, para expresarle mis cordiales saludos y asimismo en atención a la
                evaluación solicitada por su Despacho, remitirle los actuados de la referencia y sus acumulados, adjuntando
                el proyecto
                de
                resolución gerencial que resuelve el requerimiento de nulidad planteado por la Subgerencia de Procedimiento
                Sancionador,
                contra la
                <?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION)); ?>

                N° <strong>
                    <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>,
                que sanciona a <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong> con relación
                a la papeleta de infracción <strong>N° <?php echo e($papeleta->NRO_PAPELETA); ?></strong>, declarando la
                <strong><?php echo e($remito->resultado); ?></strong>, de la
                <?php echo e(strtolower($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION))); ?> indicada, por los fundamentos
                expresados en la parte considerativa del citado proyecto de resolución.
            </p>
        <?php else: ?>
            <?php if($remito->resultado == 'APELACION CON NULIDAD'): ?>
                <p style="font-size:0.9rem;text-align:justify !important;">

                    Tengo el agrado de dirigirme a usted, para expresarle mis cordiales saludos y asimismo en atención a la
                    evaluación solicitada por su Despacho, remitirle los actuados de la referencia y sus acumulados,
                    adjuntando un proyecto de resolución gerencial que resuelve el recurso impugnativo interpuesto por
                    <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, contra la
                    <?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION)); ?>

                    N° <strong>
                        <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>,
                    relacionada a la papeleta de infracción <strong>N° <?php echo e($papeleta->NRO_PAPELETA); ?></strong>, declarando
                    la
                    <strong><?php echo e($remito->resultado); ?></strong> de la
                    <?php echo e(strtolower($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION))); ?>

                    indicada, por los fundamentos expresados en la parte considerativa
                    del citado proyecto de resolución.
                </p>
            <?php else: ?>
                <p style="font-size:0.9rem;text-align:justify !important;">
                    Tengo el agrado de dirigirme a usted, para expresarle mis cordiales saludos y asimismo en atención a la
                    evaluación
                    solicitada por su Despacho, remitirle los actuados de la referencia y sus acumulados, adjuntando el
                    proyecto de
                    resolución gerencial que resuelve el recurso impugnativo interpuesto por
                    <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, contra la
                    <?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION)); ?>

                    N° <strong>
                        <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>,
                    relacionada a la papeleta de infracción <strong>N° <?php echo e($papeleta->NRO_PAPELETA); ?></strong>, declarando
                    <strong><?php echo e($remito->resultado); ?></strong>
                    el recurso planteado, por los fundamentos expresados en la parte considerativa
                    del citado proyecto de resolución.
                </p>
            <?php endif; ?>
        <?php endif; ?>

        <p style="font-size:0.9rem;text-align:justify">
            Cabe precisar que, debido a la elevada carga de expedientes que recibe el Área de Apelaciones, éstos se vienen
            asignando progresivamente para su atención.
        </p>
        <p style="font-size:0.9rem;text-align:justify">
            En tal virtud, remito el proyecto de Resolución Gerencial correspondiente para su consideración.
        </p>


        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="10%" style="vertical-align: top; text-align: left;">
                    <p style="margin:0px;font-size:13px;margin-bottom:5%">Atentamente,</p>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <p style="margin:0px;font-size:0.6rem;">Archivo</p>
                    <p style="margin:0px;font-size:0.6rem;">
                        <?php echo e($usuario_encargado ? strtoupper($usuario_encargado->sigla) : $remito->sigla_abg); ?>

                        <?php if($remito->sigla_abg == 'rchz' || $remito->sigla_abg == 'nlmp'): ?>
                            &nbsp;
                        <?php else: ?>
                            <span style="margin:0px;font-size:0.6rem;">/<?php echo e($remito->sigla_abg); ?></span>
                        <?php endif; ?>
                    </p>
                </td>

                <td width="90%" style="text-align: center; vertical-align: middle; height: 100px;">
                    <div style="flex-direction: column; align-items: center; justify-content: center;">
                        <span>---------------------------------------------------</span><br />
                        <span> <?php echo e($usuario_encargado->nombres); ?> <?php echo e($usuario_encargado->apellidos); ?> <br />
                            <?php echo e($usuario_encargado->cargo); ?>

                        </span>

                    </div>
                </td>
            </tr>
        </table>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('reporte.apelacion.layouts.app-informeabogado', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/INFORMEABOGADO01.blade.php ENDPATH**/ ?>