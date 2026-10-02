<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head><?php echo $__env->yieldContent('styles'); ?><style>
    p {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 10.4 pt;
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
</style><?php
    $fechaInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d');
    $validadorInforme = $fechaInforme < '2023-02-06' ? '0' : '1';
    $validadorResolucion = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-02-06' ? '0' : '1';
    $anioActual = \Carbon\Carbon::now()->format('Y');
    $contador = $sistema_reclamo->sistema_reclamo_administrado->APE_NOM . $sistema_reclamo->sistema_reclamo_administrado->DIRECCION . $sistema_reclamo->sistema_reclamo_administrado->ubigeo . $remito->getNombreGerenciaByFecha($remito->fecha, 0);
    $cont = strlen($contador);
    $cont_velocidad = intval($papeleta->papeleta_electronica->VEL_DETEC) - intval($papeleta->papeleta_electronica->VEL_REGLA);
?>

<body> <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevofooter'); ?>
        <?php echo $__env->renderComponent(); ?> <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevoheader', [
            'periodo' => $remito->apelacion_periodo->descripcion,
            'remito' => $remito,
        ]); ?>
    <?php echo $__env->renderComponent(); ?> <main>
        <p style="margin: 0px"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?> </p><br>
        <p class="seccion"> EL <?php echo e($remito->getCargoGerenciaByFecha($remito->fecha)); ?> DE LA MUNICIPALIDAD PROVINCIAL DEL
            CALLAO: </p>
        <p class="seccion"> <u>VISTO:</u> </p>
        <p class="parrafo"> El <strong>Informe N°
                <?php echo e($remito_informe->numero_doc); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong>
            de fecha <strong><?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?></strong>, el Expediente
            Administrativo N° <strong><?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?></strong>, presentado por
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, identificado con DNI
            N°<strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?></strong> , señalando domicilio
            en
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?><?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?></strong>;
            mediante el cual interpone <strong>Recurso Impugnatorio</strong> contra la <strong>Resolución Gerencial de
                Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
            de fecha
            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>,
            emitida por la
            <?php echo e($remito->getNombreSubGerenciaByFecha(\Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d'), 0)); ?>

            <?php if($validadorResolucion == '0'): ?>
                <sup>1</sup>
            <?php endif; ?>; y </p>
        <p class="seccion"> <u>CONSIDERANDO:</u> </p>
        <p class="parrafo">Que, según el artículo 194° de la Constitución Política del Perú las municipalidades
            provinciales y distritales son los órganos de gobierno local. Tienen autonomía política, económica y
            administrativa en los asuntos de su competencia;</p>
        <p class="parrafo">Que, de conformidad con el artículo II de la Ley Orgánica de Municipalidades - Ley N°27972,
            los gobiernos locales gozan de autonomía política, económica y administrativa en los asuntos de su
            competencia. La autonomía que la Constitución Política del Perú establece para las municipalidades radica en
            la facultad de ejercer actos de gobierno, administrativos y de administración, con sujeción al ordenamiento
            jurídico;</p>
        <p class="parrafo">Que, esta Corporación Edil, es la autoridad competente en materia de transporte y tránsito,
            teniendo dentro de sus atribuciones, competencia normativa, de gestión y fiscalización, y de esta última
            supervisar, detectar infracciones e imponer sanciones por incumplimiento de los dispositivos legales
            vinculados al transporte y tránsito terrestre, de conformidad con lo dispuesto en el literal l) del numeral
            17.1 del artículo 17 de la Ley General de Transporte y Tránsito Terrestre, Ley N° 27181, y los artículos 5 y
            304 del T.U.O del Reglamento Nacional de Tránsito – Código de Tránsito aprobado por el Decreto Supremo
            N°016-2009-MTC y sus modificatorias;</p>
        <p style="margin: 0px"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?> </p>
        <p class="parrafo"> Que, conforme a lo dispuesto en el artículo 138° del Reglamento de Organización y Funciones
            (ROF) de la Municipalidad Provincial del Callao, aprobado mediante Ordenanza Municipal N° 004-2023-MPC, son
            funciones de la Gerencia de Fiscalización y Transporte, inciso yy) Resolver los recursos de apelación
            interpuestos contra las resoluciones de la Subgerencia de Procedimiento Sancionador referidas a las
            sanciones administrativas impuestas por la comisión de infracción a los Reglamentos Nacionales en materia de
            transporte y tránsito; </p>
        <p class="parrafo"> Que, el artículo 220 del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo
            General aprobado mediante Decreto Supremo N° 004-2019-JUS, establece que el recurso de apelación se
            interpondrá cuando la impugnación se sustente en diferente interpretación de las pruebas producidas o cuando
            se trate de cuestiones de puro derecho, debiendo dirigirse a la autoridad que expidió el acto que se impugna
            para que se eleve lo actuado al superior jerárquico; </p>
        <?php if($validadorResolucion == 0): ?>
            <p style="margin: 0px"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.segundofooter', ['remito' => $remito]); ?> <?php echo $__env->renderComponent(); ?> </p>
        <?php endif; ?>
        <p style="margin: 0px"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?> </p>
        <p class="parrafo">Que, revisada la fecha de notificación del resolutivo impugnado
            <strong>(<?php echo e($fec_noti_res); ?>) </strong> y la fecha de presentación del recurso materia del presente
            <strong>(<?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?>) </strong>, se puede advertir
            que el mismo ha sido interpuesto dentro del plazo previsto en el artículo 15° del Decreto Supremo N°
            004-2020-MTC que aprueba el Reglamento del Procedimiento Administrativo Sancionador Especial de Tramitación
            Sumaria en materia de transporte y tránsito terrestre, y sus servicios complementarios, el mismo que dispone
            que el término para el recurso de apelación es de quince (15) días hábiles desde su notificación; </p>
        <p class="parrafo"> Que, mediante Informe N°
            <?php echo e($remito_informe->numero_doc); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?>,
            del <?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?>, la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito_informe->fecha, 0)); ?> remite el recurso impugnatorio recaído
            en el Expediente N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?> de visto, la misma que cuenta con todos
            los actuados que dieron motivo a la expedición de la misma, con la finalidad de que esta Gerencia resuelva
            en última instancia el mencionado recurso impugnatorio; </p>
        <p class="parrafo"> Que, mediante <strong>Expediente Administrativo N°
                <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de visto, el recurrente interpone <?php if($remito->encauzamiento == 'SI'): ?>
                Recurso Impugnatorio
            <?php else: ?>
                Recurso de Apelación
                <?php endif; ?> contra la <strong>Resolución Gerencial de Sanción
                    N°<?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
                de fecha
                <strong><?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>;</strong>
                <?php if($remito->encauzamiento == 'SI'): ?>
                    el mismo que debe encauzarse como un recurso de apelación, conforme a lo estipulado en el inciso 3
                    del artículo 86 del TUO de la Ley N°27444: “son deberes de las autoridades respecto al procedimiento
                    administrativo, encauzar de oficio el procedimiento, cuando advierta cualquier error u omisión de
                    los administrados”; considerando que, de conformidad con lo dispuesto en el citado artículo 15 del
                    Decreto Supremo N°004-2020-MTC, el administrado puede interponer únicamente el recurso de apelación
                    contra la Resolución Final;
                <?php endif; ?>
        </p>
        <p class="parrafo"> Que, el administrado sustenta su recurso de apelación manifestando: 1) que se le impone una
            papeleta por no respetar los límites de velocidad, sin embargo no entiende la objetividad, certeza,
            veracidad, legalidad se determine la velocidad del vehículo, y que en el hipotético negado, se habría
            excedido sólo en 2 km., que aplicada la tolerancia resulta irrisoria; 2) que el Decreto Supremo
            N°016-2009-MTC, determina que los medios electrónicos deben estar debidamente homologados y/o calibrados,
            contando con el certificado correspondiente, con una antigüedad no mayor de un año; 3) que la Ley 27181 art.
            326 determina los requisitos de validez de las papeletas, punto 2.4 conductor, punto 11 firma del conductor,
            que al no contar serían causales de nulidad; 4) que jamás fue notificado en su domicilio consignado en la
            SUNARP VEHICULAR; por lo que solicita la nulidad de la sanción, por no ajustarse a la verdad ni a la Ley;
        </p>
        <p style="margin: 0px"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?> </p><?php
                $contador = count($propietarios);
                $var = 0;
            ?> <p class="parrafo">Que, mediante la citada <strong>Resolución Gerencial
                de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>,
            la <?php echo e($remito->getNombreSubGerenciaByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, 0)); ?>

            resolvió sancionar administrativamente a <strong>
                <?php if($contador > 1): ?>
                    <?php $__currentLoopData = $propietarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        @__raw_block_2__{{ $value->APE_NOM }}<?php echo e($slash); ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php else: ?><?php echo e($propietarios[0]->APE_NOM); ?>

                <?php endif; ?>
            </strong>, al pago de la multa equivalente al
            <strong><?php echo e($papeleta->getSistemaInfraccionContenidoAttributePorcentaje()); ?>%</strong> de la UIT vigente a
            la fecha de cancelación, por la comisión de la infracción de <strong> Código
                <?php echo e($papeleta->COD_INFRACCION); ?> por
                “<?php echo e(mb_strtoupper($papeleta->sistema_infraccion_contenido, 'UTF-8')); ?>”</strong>, al detectarse que el
            vehículo de placa de rodaje <strong><?php echo e($papeleta->PLACA); ?></strong>, se encontraba circulando a la
            velocidad de <?php echo e(intval($papeleta->papeleta_electronica->VEL_DETEC)); ?>Km/h, por la
            <strong><?php echo e($papeleta->DIR_LUGAR_INFRACCION); ?></strong>, cuando en esa zona de la vía está permitido
            conducir a una velocidad máxima de <?php echo e(intval($papeleta->papeleta_electronica->VEL_REGLA)); ?>Km/h; conforme
            consta en la <strong>Papeleta de Infracción N° <?php echo e($papeleta->NRO_PAPELETA); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($papeleta->FEC_PAPELETA)); ?></strong>; </p>
        <p class="parrafo">Que, la citada infracción al tránsito, fue detectada a través de un Equipo de Fiscalización
            Electrónica conforme lo establece el literal a) del inciso 2 del artículo 327 del citado Reglamento Nacional
            de Tránsito: “Para la imposición de la papeleta por infracción detectada a través de medios electrónicos,
            computarizados u otro tipo de mecanismos tecnológicos la autoridad competente debe: a) contar con medios
            electrónicos computarizados u otro tipo de mecanismos tecnológicos debidamente certificados por la autoridad
            nacional competente (…). La referida certificación no debe tener más de un año de antigüedad (…)”, quedando
            acreditado que el conductor se encontraba conduciendo el vehículo de placa de rodaje
            <?php echo e($papeleta->PLACA); ?>, por encima de los límites de velocidad establecidos en la norma antes glosada; </p>
        <p class="parrafo">Es así que, el Equipo de Fiscalización utilizado para la detección de la infracción materia
            del presente, contaba con la certificación vigente, conforme a lo señalado en la normativa (plazo de un
            año), siendo la fecha de infracción el día
            <strong><?php echo e($remito->getFechaFormateada($papeleta->FEC_PAPELETA)); ?></strong>, y el certificado del equipo de
            Fiscalización utilizado, tiene como fecha de certificación metrológica el
            <strong><?php echo e($remito->getFechaFormateada($papeleta->papeleta_electronica->FEC_CERTIFICADO)); ?></strong>; que
            asimismo, la citada papeleta de infracción registra los datos del funcionario que detectó la comisión de la
            infracción
            (<strong><?php echo e($papeleta->sistema_autoridad ? $papeleta->sistema_autoridad->APE_NOM : ''); ?></strong>,
            Resolución de Alcaldía<?php echo e($papeleta->sistema_autoridad ? $papeleta->sistema_autoridad->CODIGO : ''); ?>,
            incluida la firma digital del funcionario); </p>
        <p style="margin: 0px"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?> </p>
        <p class="parrafo">Que, según el numeral 2.1 del inciso 2 del artículo 326 del citado TUO del Reglamento
            Nacional de Tránsito, cuando se trate de infracciones detectadas mediante medios electrónicos,
            computarizados u otros mecanismos tecnológicos, las papeletas que se impongan por la comisión de
            infracciones de tránsito deben contener lo siguiente: Los campos citados en los numerales 1.1, 1.4, 1.6 y
            1.8 del citado artículo 326, además de la descripción del medio probatorio fílmico, fotográfico u otro
            similar obtenido, el mismo que deberá ser legible; por lo que la papeleta de infracción materia del
            presente, como prueba instrumental resulta válida para todos sus efectos, al haberse cumplido todos los
            requisitos y formalidades legales especificadas en la normativa de la materia;</p>
        <?php if(trim($papeleta->COD_INFRACCION) == 'M20A' ||
                trim($papeleta->COD_INFRACCION) == 'M20B' ||
                trim($papeleta->COD_INFRACCION) == 'M20C' ||
                trim($papeleta->COD_INFRACCION) == 'M20D'): ?>
            <p class="parrafo"> Que, mediante Decreto Supremo N° 025-2021-MTC, que aprueba el Reglamento del Sistema de
                Control de Licencias de Conducir por Puntos y establece otras disposiciones, se modificó el Anexo I del
                Reglamento Nacional de Tránsito, desagregando el código de infracción M20 en cuatro supuestos
                sancionables: (M20a, M20b, M20c y M20d), ello con el objetivo de contribuir a mejorar los hábitos de
                conducción y reducir los índices de siniestralidad en el país; </p>
        <?php endif; ?>
        <p class="parrafo">Que por último, de la evaluación al presente recurso; se tiene que, 1) la infracción al
            tránsito materia del presente, fue detectada a través de un Equipo de Fiscalización Electrónica conforme lo
            establece el literal a) del inciso 2 del artículo 327 del TUO del Reglamento Nacional de Tránsito,
            habiéndose detectado el exceso de la velocidad de <?php echo e($cont_velocidad); ?>km/hora del límite permitido; 2) que
            los equipos electrónicos se encuentran debidamente calibrados, y se encuentran dentro del año de su
            certificación, conforme así se expresa en el formato de la papeleta de infracción; 3) que la papeleta cuenta
            con todos los requisitos exigidos en el inciso 2) del artículo 326 del Decreto Supremo N°016-2009-MTC y sus
            modificatorias, por lo cual la papeleta no estaría incursa en nulidad; 4) que el administrado en su calidad
            de propietario/responsable administrativo del vehículo materia de infracción, fue notificado debidamente al
            domicilio consignado en el Registro Nacional de Identificación y Estado Civil – RENIEC, con la papeleta de
            infracción materia de cuestionamiento, conforme se puede observar de autos, todo ello de acuerdo a lo
            establecido en el inciso 2 del artículo 327 del TUO del Reglamento Nacional de Tránsito; por tanto, los
            argumentos planteados por el recurrente resultan insuficientes para variar lo resuelto en el resolutivo
            impugnado; </p>
        <p class="parrafo">Estando a lo expuesto en la presente y a lo expresado en el <strong>Informe N°
                <?php echo e(substr('000000' . intval($remito->informe_abg), -6)); ?>-<?php echo e($anioActual); ?>-MPC-GFT/<?php echo e($remito->sigla_abg); ?></strong>,
            y de conformidad con la Ley del Procedimiento Administrativo General - Ley N° 27444, la Ley Orgánica de las
            Municipalidades - Ley N° 27972, y en uso de las atribuciones delegadas a la Gerencia de Fiscalización y
            Transporte a través de la Ordenanza Municipal N°004-2023-MPC que aprueba el Reglamento de Organización y
            Funciones (ROF) de la Municipalidad Provincial del Callao;</p>
        <p class="seccion"> <u><strong>SE RESUELVE:</strong></u> </p>
        <p class="parrafo"><strong>ARTÍCULO PRIMERO.-</strong> Declarar <strong><?php echo e($remito->resultado); ?></strong> el
            Recurso Apelación interpuesto por
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, contra la
            <strong>Resolución Gerencial de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
            del
            <strong><?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?></strong>
            , por las razones expuestas en la parte considerativa de la presente Resolución. </p>
        <p class="parrafo"> <strong>ARTÍCULO SEGUNDO.-</strong> Dar por agotada la vía administrativa. </p>
        <p class="parrafo"><strong>ARTÍCULO TERCERO.-</strong> Encargar a la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha, 0)); ?> el cumplimiento de la presente Resolución.</p>
        <p class="parrafo"> <strong>ARTÍCULO CUARTO.-</strong> <strong>NOTIFICAR</strong> la presente Resolución al
            administrado en el domicilio indicado en vistos de acuerdo a Ley, para su conocimiento y fines que estime
            pertinente; </p>
        <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevafirma', [
            'firma' => $remito->apelacion_firma->firma,
            'inicial' => $remito->empleado_emisor->inicial,
            'ini_abg' => $remito->sigla_abg,
        ]); ?>
        <?php echo $__env->renderComponent(); ?>
    </main>
</body>

</html>
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/RESOLUCIÓN28.blade.php ENDPATH**/ ?>