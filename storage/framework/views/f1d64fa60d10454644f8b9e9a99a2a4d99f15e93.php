<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>
<?php echo $__env->yieldContent('styles'); ?>
<style>
    p {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 10.2 pt;
    }

    @page  {
        margin: 0cm 0cm;
    }

    body {
        margin-top: 5.7cm;
        margin-left: 2.5cm;
        margin-right: 2.4cm;
        margin-bottom: 2.2cm;
    }

    header {
        position: fixed;
        top: 0.2cm;
        left: 2cm;
        right: 0cm;
        height: 2.5cm;
        font-family: 'helvetica';
    }

    footer {
        position: fixed;
        bottom: 0cm;
        left: 2.5cm;
        right: 2.5cm;
        height: 2.2cm;
        width: 100%;
    }

    .segundo_footer {
        position: absolute;
        bottom: 0px;
        height: 1.1cm;
        width: 100%;
        page-break-after: always;
    }



    .vistogtmu {
        position: fixed;
        bottom: 550px;
        left: -2px;
        right: 0px;
        height: 90px;
    }


    p.parrafo_footer {
        font-size: 10px;
    }

    p.parrafo {
        text-align: justify;
    }

    p.seccion {
        font-weight: bold;
    }

    .ajuste {
        margin-top: 0px;
        margin-bottom: 8.5px;
    }


    .page_break {
        page-break-before: always;
    }

    .capitalizar {
        text-transform: capitalize !important;
    }
</style>

<?php
    
    $fechaInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d');
    $validadorInforme = $fechaInforme < '2023-02-06' ? '0' : '1';
    $validadorResolucion = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-02-06' ? '0' : '1';
    $anioActual = \Carbon\Carbon::now()->format('Y');
    $contador = $sistema_reclamo->sistema_reclamo_administrado->APE_NOM . $sistema_reclamo->sistema_reclamo_administrado->DIRECCION . $sistema_reclamo->sistema_reclamo_administrado->ubigeo . $remito->getNombreGerenciaByFecha($remito->fecha, 0);
    $cont = strlen($contador);
    $cont_velocidad = intval($papeleta->papeleta_electronica->VEL_DETEC) + intval($papeleta->papeleta_electronica->VEL_REGLA);
    
?>

<body>
    <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevofooter'); ?>
    <?php echo $__env->renderComponent(); ?>
    <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevoheader', [
        'periodo' => $remito->apelacion_periodo->descripcion,
        'remito' => $remito,
    ]); ?>
    <?php echo $__env->renderComponent(); ?>
    <main>
        <p style="margin: 0px">
            <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?>
        </p>

        <br>
        <p class="seccion"> EL <?php echo e($remito->getCargoGerenciaByFecha($remito->fecha)); ?> DE LA MUNICIPALIDAD PROVINCIAL DEL
            CALLAO: </p>
        <p class="seccion"> <u>VISTO:</u> </p>
        <p class="parrafo">
            El <strong>Informe N°
                <?php echo e($remito_informe->numero_doc); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong>
            de fecha <strong><?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?></strong>, remitido por la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito_informe->fecha,0)); ?> <?php if($validadorInforme == 1): ?>
                <sup>1</sup>
            <?php endif; ?>
            , Expediente Administrativo N°<strong> <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?></strong>,
            presentado por <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, identificado
            con DNI N°<strong> <?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?></strong> , señalando
            domicilio en <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?>

                <?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?></strong> ; mediante el
            cual interpone <strong>Recurso Impugnatorio</strong> contra la <strong>Resolución Gerencial de Sanción
                N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
            de fecha
            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>

            ; notificada el <strong><?php echo e($fec_noti_res); ?></strong>;
        </p>
        <p class="seccion"> <u>CONSIDERANDO:</u> </p>
        <p class="parrafo">Que, según el artículo 194° de la Constitución Política del Perú las municipalidades
            provinciales y distritales son los órganos de gobierno local que tienen autonomía política, económica y
            administrativa en los asuntos de su competencia;</p>

        <p class="parrafo">Que, de conformidad con el artículo II de la Ley Orgánica de Municipalidades - Ley N° 27972,
            los gobiernos locales gozan de autonomía política, económica y administrativa en los asuntos de su
            competencia. La autonomía que la Constitución Política del Perú establece para las municipalidades radica en
            la facultad de ejercer actos de gobierno, administrativos y de administración, con sujeción al ordenamiento
            jurídico;</p>

        <p class="parrafo">Que, esta Corporación Edil, es la autoridad competente en materia de transporte y tránsito,
            teniendo dentro de sus atribuciones, competencia normativa, de gestión y fiscalización, y de esta última
            supervisar, detectar infracciones e imponer sanciones por incumplimiento de los dispositivos legales
            vinculados al transporte y tránsito terrestre, de conformidad con lo dispuesto en el literal l) del numeral
            17.1 del artículo 17 de la Ley General de Transporte y Tránsito Terrestre, Ley N° 27181, y los artículos 5 y
            304 del T.U.O del Reglamento Nacional de Tránsito – Código de Tránsito aprobado por el Decreto Supremo N°
            016-2009-MTC y sus modificatorias;</p>

        <p style="margin: 0px">
            <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?>
        </p>

        <p class="parrafo"> Que, conforme a lo dispuesto en el artículo 138° del Reglamento de Organización y Funciones
            (ROF) de la Municipalidad Provincial del Callao, aprobado mediante Ordenanza Municipal N° 004-2023-MPC, son
            funciones de la Gerencia de Fiscalización y Transporte, inciso yy) Resolver los recursos de apelación
            interpuestos contra las resoluciones de la Subgerencia de Procedimiento Sancionador referidas a
            las sanciones administrativas impuestas por la comisión de infracción a los Reglamentos Nacionales en
            materia de transporte y tránsito; </p>


        <p class="parrafo"> Que, el artículo 220 del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo
            General (Decreto Supremo N° 004-2019-JUS), establece que el recurso de apelación se interpondrá cuando la
            impugnación se sustente en diferente interpretación de las pruebas producidas o cuando se trate de
            cuestiones de puro derecho, debiendo dirigirse a la autoridad que expidió el acto que se impugna para que se
            eleve lo actuado al superior jerárquico;
        </p>

        <?php if($validadorResolucion == 0): ?>


            <p style="margin: 0px">
                <?php $__env->startComponent('reporte.apelacion.components.resolucion.segundofooter', ['remito' => $remito]); ?>
                <?php echo $__env->renderComponent(); ?>
            </p>

        <?php endif; ?>


        <p class="parrafo">
            Que, a mérito del artículo 160° del Texto Único Ordenado de la Ley de Procedimiento Administrativo General -
            Ley N°27444 aprobado mediante Decreto Supremo N°004-2019-JUS (TUO de la Ley 27444); la administración puede
            disponer mediante resolución irrecurrible de oficio o a iniciativa de parte la acumulación de los
            procedimientos en trámite que guarden conexión; y estando a que el <strong> Expediente Administrativo N°  <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha <?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?>,
            
            <?php if(count( $expedientes)): ?>
                    
                <?php $__currentLoopData = $expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                y el <strong>Expediente Administrativo N° <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?></strong> de fecha <?php echo e($remito->getFechaFormateada($value->expediente->sistema_reclamo->FEC_DOC_RECLAMO).' '); ?> 
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php endif; ?> 

            ,guardan relación entre sí respecto a la materia y al solicitante; se procede a su
            acumulación;
        </p>


        <p style="margin: 0px">
            <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?>
        </p>



        <p class="parrafo">
            Que, mediante Informe
            N°<?php echo e($remito_informe->numero_doc); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?>,
            de fecha <?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?>

            
            
            ,la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito_informe->fecha,0)); ?> (Hoy Subgerencia de Procedimiento
            Sancionador), deriva el <strong> Expediente Administrativo N°  <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha <?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?>;
            
            <?php if(count( $expedientes)): ?>
                    
                <?php $__currentLoopData = $expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                y el <strong>Expediente Administrativo N° <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?></strong> de fecha <?php echo e($remito->getFechaFormateada($value->expediente->sistema_reclamo->FEC_DOC_RECLAMO)); ?> 
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php endif; ?> 
            
            de vistos; mediante el cual el administrado interpone recurso contra la Resolución Gerencial de Sanción N° <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?>;
            notificada el <?php echo e($fec_noti_res); ?> de vistos;
        </p>

        <p class="parrafo">
            Que, revisada la fecha de notificación del resolutivo impugnado (<?php echo e($fec_noti_res); ?>) y la fecha de
            presentación de los recursos materia del presente (<?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?>  
            <?php if(count( $expedientes)): ?>
                    
                <?php $__currentLoopData = $expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                y <?php echo e($remito->getFechaFormateada($value->expediente->sistema_reclamo->FEC_DOC_RECLAMO).' '); ?> 
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php endif; ?> ), se puede
            advertir que el mismo ha sido interpuesto fuera del plazo previsto en el artículo 15° del Decreto Supremo N°
            004-2020-MTC que aprueba el Reglamento del Procedimiento Administrativo Sancionador Especial de Tramitación
            Sumaria en materia de transporte y tránsito terrestre, y sus servicios complementarios, el mismo que dispone
            que el término para interponer el recurso de apelación es de quince (15) días hábiles desde su notificación;
            por lo que, en aplicación del Artículo 222 de T.U.O. de la Ley N° 27444, el mismo que refiere que “una vez
            vencidos los plazos para interponer los recursos administrativos se perderá el derecho a articularlos
            quedando firme el acto”; el recurso interpuesto deviene en improcedente por extemporáneo;
        </p>

        <p class="parrafo">
            Estando a lo expuesto en la presente y a lo expresado en el Informe N° <?php echo e(substr('000000' . intval($remito->informe_abg), -6)); ?>-<?php echo e($anioActual); ?>-MPC-GFT/<?php echo e($remito->sigla_abg); ?>, y de
            conformidad con la Ley del Procedimiento Administrativo General - Ley N° 27444, la Ley Orgánica de las
            Municipalidades - Ley N° 27972, y en uso de las atribuciones delegadas a la Gerencia de Fiscalización y
            Transporte mediante Ordenanza Municipal N° XXX-2023/MPC que aprueba el Reglamento de Organización y
            Funciones;
        </p>

        <p style="margin: 0px">
            <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?>
        </p>

        <p class="seccion"> <u><strong>SE RESUELVE:</strong></u> </p>

        <p class="parrafo"><strong>ARTÍCULO PRIMERO.-</strong> Declarar <strong>IMPROCEDENTE POR EXTEMPORÁNEO </strong> el
            Recurso impugnatorio interpuesto por
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong> identificado con N°<?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?>, contra la
            <strong>Resolución Gerencial de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
            emitida por la  <?php echo e($remito->getNombreSubGerenciaByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION,0)); ?> (Hoy <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha,0)); ?>) y notificada el <?php echo e($fec_noti_res); ?>

            , por las razones expuestas en la parte considerativa de la presente Resolución.
        </p>

        <p class="parrafo"> <strong>ARTÍCULO SEGUNDO.-</strong> Dar por agotada la vía administrativa. </p>

        <p class="parrafo"><strong>ARTÍCULO TERCERO.-</strong> Encargar a la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha,0)); ?> el cumplimiento de la presente Resolución.</p>

        <p class="parrafo"> <strong>ARTÍCULO CUARTO.-</strong> <strong>NOTIFICAR</strong> la presente Resolución a <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>
            en su domicilio <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?>

                <?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?></strong> de acuerdo a Ley, para su conocimiento y fines que estime
            pertinente;
        </p>
        <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevafirma', [
            'firma' => $remito->apelacion_firma->firma,
            'inicial' => $remito->empleado_emisor->inicial,
            'ini_abg' => $remito->sigla_abg,
        ]); ?>
        <?php echo $__env->renderComponent(); ?>
    </main>
</body>

</html>
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/RESOLUCIÓN29.blade.php ENDPATH**/ ?>