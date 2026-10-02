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
        font-size: 9.8 pt;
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
        height: 1.3cm;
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
</style>

<?php
    
    $fechaInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d');
    $validadorInforme = $fechaInforme < '2023-02-06' ? '0' : '1';
    $validadorResolucion = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-02-06' ? '0' : '1';
    $nomGerencia = $fechaInforme < '2023-02-06' ? 'Gerencia de Transporte y Tránsito' : 'Sub Gerencia de Fiscalización de Tránsito y Transporte';
    $nomGerenciaRes = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-02-06' ? 'Gerencia de Transporte y Tránsito' : 'Sub Gerencia de Fiscalización de Tránsito y Transporte';
    $anioActual = \Carbon\Carbon::now()->format('Y');
    $contador = $sistema_reclamo->sistema_reclamo_administrado->APE_NOM . $sistema_reclamo->sistema_reclamo_administrado->DIRECCION . $sistema_reclamo->sistema_reclamo_administrado->ubigeo . $nomGerenciaRes;
    $cont = strlen($contador);
    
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
            <?php echo e($nomGerencia); ?><?php if($validadorInforme == '0'): ?>
                <sup>1</sup>
            <?php endif; ?>; <strong>Expediente Administrativo N°
                <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?></strong>,
            presentado por <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, identificado
            con DNI N°
            <?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?> , señalando
            domicilio en <?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?>

            <?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?> ; mediante el
            cual interpone <strong>Recurso de Apelación</strong> contra la <strong>Resolución Gerencial de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
            de fecha
            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>

            , emitida por la
            <?php echo e($remito->getNombreSubGerenciaByFecha(\Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d'), 0)); ?>

            <?php if($validadorResolucion == '0'): ?>
                <sup>1</sup>
            <?php endif; ?>, notificada el <strong><?php echo e($fec_noti_res); ?></strong>;
        </p>
        <p class="seccion"> <u>CONSIDERANDO:</u> </p>
        <p class="parrafo">Que, según el artículo 194° de la Constitución Política del Perú las municipalidades
            provinciales y distritales son los órganos de gobierno local que tienen autonomía política, económica y
            administrativa en los asuntos de su competencia; </p>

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
            016-2009-MTC y sus modificatorias; </p>

        <p style="margin: 0px">
            <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?>
        </p>

        <p class="parrafo"> Que, de acuerdo a lo dispuesto en el artículo 138 del Reglamento de Organización y
            Funciones, aprobado mediante Ordenanza Municipal N° 004-2023/MPC de fecha 30 de enero del 2023, la
            <?php echo e($remito->getNombreGerenciaByFecha($remito->fecha, 0)); ?>, tiene como función: <strong><i>“yy) Resolver los
                    recursos de apelación impuestos
                    contra las resoluciones de la <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha, 0)); ?>

                    referidas a las
                    sanciones administrativas impuestas por la comisión de la infracción a los Reglamentos Nacionales en
                    materia
                    de transporte y tránsito”</i></strong>; </p>

        <p class="parrafo">Que, el artículo 220 del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo
            General (Decreto Supremo N° 004-2019-JUS), establece que el recurso de apelación se interpondrá cuando la
            impugnación se sustente en diferente interpretación de las pruebas producidas o cuando se trate de
            cuestiones de puro derecho, debiendo dirigirse a la autoridad que expidió el acto que se impugna para que se
            eleve lo actuado al superior jerárquico;</p>

        <?php if($validadorResolucion == '0'): ?>

            <p style="margin: 0px">
                <?php $__env->startComponent('reporte.apelacion.components.resolucion.segundofooter', ['remito' => $remito]); ?>
                <?php echo $__env->renderComponent(); ?>
            </p>

            <p class="parrafo"> Que, mediante <strong>Expediente Administrativo N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha <strong>
                <?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?></strong> de vistos, el administrado interpone Recurso de Apelación contra la <strong>Resolución Gerencial de Sanción N°
                    <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
                    de fecha <strong><?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?></strong>, <strong>notificada el <?php echo e($fec_noti_res); ?></strong> ; por lo  que, corresponde darle trámite de recurso impugnatorio, por cuanto este reúne los requisitos establecidos en
                    los artículos 124 y 221 del TUO de la Ley N° 27444, Ley del Procedimiento Administrativo General, aprobado
                    mediante Decreto Supremo N° 004-2019-JUS, advirtiéndose además que ha sido interpuesto dentro del plazo
                    previsto en el artículo 15° del Decreto Supremo N° 004-2020-MTC, el mismo que dispone que el término para la
                    interposición de los recursos es de quince (15) días hábiles desde su notificación; <?php if($remito->encauzamiento == 'SI'): ?> que asimismo, en
                    aplicación del numeral 3 del artículo 84 del TUO de la Ley N° 27444; que establece como deber de la
                    autoridad en el procedimiento: <strong><i>"Encauzar de oficio el procedimiento, cuando advierta cualquier error u
                    omisión de los administrados, sin perjuicio de la actuación que les corresponda a ellos"</i></strong>; por lo tanto,
                    corresponde encauzar el presente como un recurso de apelación;<?php endif; ?>
            </p>

        <?php else: ?>

            <p class="parrafo"> Que, mediante <strong>Expediente Administrativo N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha <strong>
                <?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?></strong> de vistos, el administrado interpone Recurso de Apelación contra la <strong>Resolución Gerencial de Sanción N°
                    <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
                    de fecha <strong><?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?></strong>, <strong>notificada el <?php echo e($fec_noti_res); ?></strong> ; por lo  que, corresponde darle trámite de recurso impugnatorio, por cuanto este reúne los requisitos establecidos en
                    los artículos 124 y 221 del TUO de la Ley N° 27444, Ley del Procedimiento Administrativo General, aprobado
                    mediante Decreto Supremo N° 004-2019-JUS, advirtiéndose además que ha sido interpuesto dentro del plazo
                    previsto en el artículo 15° del Decreto Supremo N° 004-2020-MTC, el mismo que dispone que el término para la
                    interposición de los recursos es de quince (15) días hábiles desde su notificación; <?php if($remito->encauzamiento == 'SI'): ?> que asimismo, en
                    aplicación del numeral 3 del artículo 84 del TUO de la Ley N° 27444; que establece como deber de la
                    autoridad en el procedimiento: <strong><i>"Encauzar de oficio el procedimiento, cuando advierta cualquier error u
                    omisión de los administrados, sin perjuicio de la actuación que les corresponda a ellos"</i></strong>; por lo tanto,
                    corresponde encauzar el presente como un recurso de apelación;<?php endif; ?>
            </p>

        <?php endif; ?>




        <p style="margin: 0px">
            <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?>
        </p>


        <p class="parrafo">Que, en el recurso sub – materia, el impugnante manifiesta que: “…<strong>
                <?php echo e($remito->argumento); ?></strong>…”;
        </p>
        <p style="margin: 0px">
            <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?>
        </p>

        <?php
            $contador = count($propietarios);
            $var = 0;
        ?>





        <p class="parrafo">Que, mediante la citada <strong>Resolución Gerencial de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>,
            la
            <?php echo e($remito->getNombreSubGerenciaByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, 0)); ?> (Hoy
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha, 0)); ?>) resolvió
            sancionar administrativamente a <strong>
                <?php if($contador > 1): ?>
                    <?php $__currentLoopData = $propietarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $var++;
                            $slash = $var == $contador ? '' : '/';
                        ?> <?php echo e($value->APE_NOM); ?> <?php echo e($slash); ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <?php echo e($propietarios[0]->APE_NOM); ?>

                <?php endif; ?>
            </strong>,
            al pago de la multa equivalente al
            <strong><?php echo e($papeleta->getSistemaInfraccionContenidoAttributePorcentaje()); ?>%</strong> de la UIT vigente a
            la fecha de cancelación, por la comisión de la
            infracción de <strong>Código <?php echo e($papeleta->COD_INFRACCION); ?>:
                “<?php echo e(mb_strtoupper($papeleta->sistema_infraccion_contenido, 'UTF-8')); ?>”</strong>,
            tipificada en el Cuadro de Tipificación, Sanciones y Medidas Preventivas Aplicables a las
            Infracciones de Tránsito Terrestre - Anexo I del Reglamento Nacional de Transito - Código de Tránsito, al
            detectarse que el vehículo de Placa de Rodaje N° <strong><?php echo e($papeleta->PLACA); ?></strong>, contravenia la
            norma en la ubicación sito en <strong><?php echo e($papeleta->DIR_LUGAR_INFRACCION); ?></strong>,
            conforme consta de la Papeleta de Infracción <strong>N° <?php echo e($papeleta->NRO_PAPELETA); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($papeleta->FEC_PAPELETA)); ?></strong>;
        </p>

        <p class="parrafo">Que, conforme a lo dispuesto en el literal a) del inciso 2 del artículo 327 del citado
            Reglamento Nacional de Transito, que establece:<strong>“Para la imposicion de la papeleta de infraccion
                detectada a traves de medios electronicos, computarizados u otro tipo de mecanismos tecnológicos la
                autoridad competente debe: a) Contar con medios electronicos computarizados u otro tipo de mecanismos
                tecnologicos debidamente certificados por la autoridad nacional competente…”</strong>; por lo que, la
            Papeleta de Infracción materia del presente, queda acreditado válidamente que el conductor del vehículo de
            Placa de Rodaje N° <strong><?php echo e($papeleta->PLACA); ?></strong>, se encontraba cometiendo la infraccion de la
            norma antes glosada; </p>

        <p class="parrafo">Que, de la evaluacion del presente recurso, se observa que en el presente caso se dio inicio
            al procedimiento sancionador con la notificación de la Papeleta de Infracción Nº
            <strong><?php echo e($papeleta->NRO_PAPELETA); ?></strong> al propietario del vehículo en su domicilio, notificado el
            <strong><?php echo e($fec_noti_pap); ?></strong>, con la consecuente emisión de la <strong>Resolución Gerencial de
                Sanción
                N°<?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>,
            notificada el <strong><?php echo e($fec_noti_res); ?></strong>, actos administrativos los cuales han sido validamente
            notificados conforme a lo dispuesto en el numeral 21.3 del articulo 21 del TUO de la Ley N° 27444,
            concordante con lo señalado en la la parte “in fine” del literal c) del numeral 2 del artículo 327 del
            Decreto Supremo N° 016-2009-MTC que establece: <strong>“La notificación de la papeleta al propietario del
                vehículo se produce con la entrega de la papeleta en el lugar de su domicilio. En cualquier caso,
                tratándose de papeletas de infracción detectadas a través de medios electrónicos, computarizados u otro
                tipo de mecanismos tecnológicos, para efectos de la notificación de la papeleta se debe adjuntar la
                copia del testimonio documental, fílmico, fotográfico, electrónico o magnético respectivo”</strong>,
            habiendose dejado constancia de las circunstancias de la notificacion conforme a lo preceptuado en el
            numeral 6.6 del artículo 6 del Decreto Supremo N° 004-2020-MTC, por cuanto estos han sido recepcionados por
            persona distinta e incluso el propio impugnante; </p>

        <p class="parrafo">Que, según el numeral 2.1 del inciso 2 del artículo 326 del citado TUO del Reglamento
            Nacional de Tránsito, cuando se trate de infracciones detectadas mediante medios electrónicos,
            computarizados u otros mecanismos tecnológicos, las papeletas que se impongan por la comisión de
            infracciones de tránsito deben contener lo siguiente: “<span style="font-style: italic; font-weight:bolder">2.1.Los campos citados en los numerales
                    1.1, 1.4, 1.6 y 1.8 del citado artículo 326, además de la descripción del medio probatorio fílmico,
                    fotográfico u otro similar obtenido, el mismo que deberá ser legible… 2.2. . Identificación y firma
                    del funcionario de la autoridad competente facultado para la suscripción del acto administrativo que
                    inicia el procedimiento sancionador</span>”; por lo que la papeleta de infracción materia del
            presente, como prueba instrumental resulta válida para todos sus efectos, al haberse cumplido todos los
            requisitos y formalidades legales especificadas en la normativa de la materia, las cuales son las
            siguientes: <strong>1.1. Fecha de comisión de la presunta infracción; 1.4. Número de la Placa Única Nacional
                de Rodaje del vehículo motorizado; 1.6. Apellidos, nombres y domicilio del propietario del vehículo y
                1.8. Información adicional que contribuya a la determinación precisa de la infracción
                denunciada;</strong> </p>

        <p class="parrafo">Que, asimismo resulta pertinente señalar lo dispuesto en el Artículo 5 del Decreto Supremo N°
            016-2009-MTC, modificado por el Artículo 1 del Decreto Supremo Nº 003-2014-MTC, en el cual se establecen las
            competencias de las municipalidades provinciales en materia de tránsito terreste, en cuyo numeral 3 se
            describen las competencias de fiscalizacion, tales como: <strong><i>a) Supervisar, detectar infracciones,
                    imponer
                    sanciones y aplicar las medidas preventivas que correspondan por el incumplimiento de las
                    disposiciones del
                    presente Reglamento y sus normas complementarias.</i></strong> b) Inscribir en el Registro Nacional
            de Sanciones, las
            papeletas de infracción impuestas en el ámbito de su competencia; así como las medidas preventivas y
            sanciones que imponga en la red vial (vecinal, rural y urbana), disposición legal que faculta a la
            Municipalidad del Callao para imponer las sanciones administrativas respectivas, en caso de incumplimiento a
            la normativa; además de observarse que en la citada Papeleta de Infracción impuesta, se registran los datos
            del funcionario que validó la comisión de la infracción
            (<strong><?php echo e($papeleta->sistema_autoridad ? $papeleta->sistema_autoridad->APE_NOM : ''); ?></strong>,
            Resolución de
            Alcaldía <?php echo e($papeleta->sistema_autoridad ? $papeleta->sistema_autoridad->CODIGO : ''); ?>, incluida la firma
            digital del funcionario);</p>

        <p class="parrafo">Que, finalmente se observa del recurso impugnado que este no cumple con lo previsto en el
            artículo 220 del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo General (Decreto Supremo N°
            004-2019-JUS); por lo que los argumentos planteados por el impugnante son insuficientes para variar lo
            resuelto en el acto resolutivo impugnado;</p>

        <p class="parrafo">Por lo tanto, la Resolución impugnada se sustenta y se encuentra debidamente motivada por las
            normas referidas anteriormente;</p>

        <p class="parrafo">Estando a lo expuesto en la presente y a lo expresado en el <strong>Informe N°
                <?php echo e(substr('000000' . intval($remito->informe_abg), -6)); ?>-<?php echo e($anioActual); ?>-MPC-GTMU/<?php echo e($remito->sigla_abg); ?></strong>
            , y de conformidad con la Ley del Procedimiento Administrativo General - Ley N° 27444, la Ley Orgánica de
            las Municipalidades - Ley N° 27972 y, en uso de las atribuciones delegadas a la Gerencia de Transporte y
            Movilidad Urbana mediante Ordenanza Municipal N° 004-2023/MPC que aprueba el Reglamento de Organización y
            Funciones;</p>

        <p class="seccion"> <u><strong>SE RESUELVE:</strong></u> </p>

        <p class="parrafo"><strong>ARTÍCULO PRIMERO.-</strong> Declarar <strong><?php echo e($remito->resultado); ?></strong> el
            Recurso impugnatorio interpuesto
            por <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, contra la
            <strong>Resolución Gerencial de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
            de fecha
            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>

            emitida por la
            <?php echo e($remito->getNombreSubGerenciaByFecha(\Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d'), 0)); ?>

            (Hoy <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha, 0)); ?>); notificada el <?php echo e($fec_noti_res); ?> ,
            por
            las razones expuestas en la parte considerativa de la presente Resolución. </p>

        <p style="margin: 0px">
            <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogtmu'); ?>
            <?php echo $__env->renderComponent(); ?>
        </p>

        <p class="parrafo"> <strong>ARTÍCULO SEGUNDO.-</strong>Dar por agotada la vía administrativa. </p>

        <p class="parrafo"><strong>ARTÍCULO TERCERO.-</strong>Encargar a la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha, 0)); ?> dependiente de la
            <?php echo e($remito->getNombreGerenciaByFecha($remito->fecha, 0)); ?>, el cumplimiento de la presente
            Resolución.</p>

        <p class="parrafo"> <strong>ARTÍCULO CUARTO.-</strong><strong>NOTIFICAR</strong> la presente Resolución a
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, con domicilio en
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?>

                <?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?></strong>,
            de acuerdo a Ley, para su conocimiento y fines que estime pertinente.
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
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/RESOLUCIÓN27.blade.php ENDPATH**/ ?>