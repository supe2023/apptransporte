<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head> <?php echo $__env->yieldContent('styles'); ?><style>
    p {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 10.3 pt;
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
</style><?php
    $fechaInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d');
    $validadorInforme = $fechaInforme < '2023-02-06' ? '0' : '1';
    $validadorResolucion = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-02-06' ? '0' : '1';
    $nomGerencia = $fechaInforme < '2023-02-06' ? 'Gerencia de Transporte y Tránsito' : 'Sub Gerencia de Fiscalización de Tránsito y Transporte';
    $nomGerenciaRes = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-02-06' ? 'Gerencia de Transporte y Tránsito' : 'Sub Gerencia de Fiscalización de Tránsito y Transporte';
    $anioActual = \Carbon\Carbon::now()->format('Y');
    $contador = $sistema_reclamo->sistema_reclamo_administrado->APE_NOM . $sistema_reclamo->sistema_reclamo_administrado->DIRECCION . $sistema_reclamo->sistema_reclamo_administrado->ubigeo . $nomGerenciaRes;
    $cont = strlen($contador);
?>

<body> <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevofooter'); ?>
        <?php echo $__env->renderComponent(); ?> <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevoheader', [
            'periodo' => $remito->apelacion_periodo->descripcion,
            'remito' => $remito,
        ]); ?>
    <?php echo $__env->renderComponent(); ?> <main> <br>
        <p class="seccion"> EL <?php echo e($remito->getCargoGerenciaByFecha($remito->fecha)); ?> DE LA MUNICIPALIDAD PROVINCIAL DEL
            CALLAO: </p>
        <p class="seccion"> <u>VISTO:</u> </p>
        <p class="parrafo"> El <strong>Informe N°
                <?php echo e($remito_informe->numero_doc); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong>
            de fecha <strong><?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?></strong>, emitido por la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito_informe->fecha, 0)); ?><strong> y el Expediente Administrativo
                N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?></strong>, presentado por
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, identificado con DNI N°
            <?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?>, señalando domicilio en
            <?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?>

            <?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?>, mediante el cual interpone recurso
            impugnatorio contra la <strong>Resolución Gerencial de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
            de fecha
            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?>,
            emitida por la
            <?php echo e($remito->getNombreSubGerenciaByFecha(\Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d'), 0)); ?>

            <?php if($validadorResolucion == '0'): ?>
                <sup>1</sup>
                <?php endif; ?>, y; </p>
        <p class="seccion"> <u>CONSIDERANDO:</u> </p>
        <p class="parrafo">Que, según el artículo 194° de la Constitución Política del Perú las municipalidades
            provinciales y distritales son los órganos de gobierno local. Tienen autonomía política, económica y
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
        <p class="parrafo">Que, mediante Ordenanza Municipal Nº 015-2023/MPC, se aprueba la Nueva Estructura Orgánica y
            el Reglamento de Organización y Funciones (ROF) de la Municipalidad Provincial del Callao; siendo que,
            mediante Decreto de Alcaldía N° 017-2023-ALC/MPC se aprueba el Manual de Operaciones del Programa del Órgano
            Desconcentrado del Sistema de Servicio de Tránsito, Transporte y Movilidad Urbana, el mismo que en su
            artículo 20 dispone como parte de las funciones de la Gerencia de Fiscalización y Transporte; o) Resolver
            los recursos de apelación interpuestos contra las resoluciones de la Subgerencia de Procedimiento
            Sancionador referidas a las sanciones administrativas impuestas por la comisión de infracción a los
            Reglamentos Nacionales en materia de transporte y tránsito. </p>
        <?php if($validadorResolucion == '0'): ?>
            <p style="margin: 0px"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.segundofooter', ['remito' => $remito]); ?>
                    <?php echo $__env->renderComponent(); ?> </p> <?php endif; ?> <p class="parrafo">Que, el artículo 220 del T.U.O. de la Ley N° 27444, Ley del
                    Procedimiento Administrativo General aprobado mediante Decreto Supremo N° 004-2019-JUS, establece que el
                    recurso de apelación se interpondrá cuando la impugnación se sustente en diferente interpretación de las
                    pruebas producidas o cuando se trate de cuestiones de puro derecho, debiendo dirigirse a la autoridad
                    que expidió el acto que se impugna para que se eleve lo actuado al superior jerárquico; </p>
                <?php if($remito->encauzamiento == 'SI'): ?>
                    <p class="parrafo"> Que, mediante <strong>Expediente Administrativo N°
                            <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de visto, el recurrente interpone
                        Recurso de Reclamación contra la Papeleta de Infracción N° <?php echo e($papeleta->NRO_PAPELETA); ?>, la misma
                        que deberá encauzarse como un recurso de apelación contra la <strong>Resolución Gerencial de Sanción
                            N°
                            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
                        de fecha
                        <strong><?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>,
                        conforme a lo estipulado en el inciso 3 del artículo 86 del TUO de la Ley N° 27444: “son deberes de
                        las autoridades respecto al procedimiento administrativo, encauzar de oficio el procedimiento,
                        cuando advierta cualquier error u omisión de los administrados”; considerando que, de conformidad
                        con lo dispuesto en el citado artículo 15 del Decreto Supremo N° 004-2020-MTC, el administrado puede
                        interponer únicamente el recurso de apelación contra la Resolución Final; </p>
                <?php else: ?>
                    <p class="parrafo"> Que, mediante <strong>Expediente Administrativo N°
                            <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de visto, el recurrente interpone
                        Recurso de Apelación contra la <strong>Resolución SubGerencial de Sanción N°
                            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
                        de fecha
                        <strong><?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>.
                    </p>
                <?php endif; ?>
                <p class="parrafo">Que revisada la fecha de notificación del resolutivo impugnado (<?php echo e($fec_noti_res); ?>) y
                    la fecha de presentación del recurso materia del presente
                    (<?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?>), se puede advertir que el mismo
                    ha sido interpuesto dentro del plazo previsto en el artículo 218.2 del artículo 218 del T.U.O. de la Ley
                    N° 27444, citado en el párrafo anterior, el mismo que señala que el término para la interposición de los
                    recursos administrativos es de quince (15) días perentorios; </p>
                <?php if($remito->acumulacion == 'SI'): ?>
                    <p class="parrafo">Que, a mérito del artículo 160° del TUO de la Ley 27444; la administración puede
                        disponer mediante resolución irrecurrible de oficio o a iniciativa de parte la acumulación de los
                        procedimientos en trámite que guarden conexión; y estando el <strong> Expediente Administrativo N°
                            <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de
                        fecha<?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?> <?php if(count($expedientes)): ?>
                            <?php $__currentLoopData = $expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                y el <strong>Expediente Administrativo N°
                                    <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?></strong> de fecha
                                <?php echo e($remito->getFechaFormateada($value->expediente->sistema_reclamo->FEC_DOC_RECLAMO)); ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php endif; ?> ,guardan relación entre sí respecto a la materia y al solicitante; se
                                procede a su acumulación;</p> <?php endif; ?> <p class="parrafo">Que, mediante Informe <strong>N°
                            <?php echo e($remito_informe->numero_doc); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong>
                        de fecha <strong><?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?></strong>,
                        la<?php echo e($remito->getNombreSubGerenciaByFecha($remito_informe->fecha, 0)); ?> remite el recurso
                        impugnatorio planteado mediante Expediente Administrativo N°
                        <?php echo e($remito->reclamo_procesado->nro_reclamo); ?>de visto, por el cual, el recurrente interpone recurso
                        de apelación a la <strong>Resolución Gerencial N°
                            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
                        de fecha
                        <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?>;
                    </p> <?php
                        $contador = count($propietarios);
                        $var = 0;
                    ?> <p class="parrafo"> Que, el administrado sustenta su recurso de apelación
                        manifestando que: “…<strong><?php echo e($remito->argumento); ?></strong>…”; </p>
                    <p class="parrafo"> Que, en el presente caso se dio inicio al procedimiento sancionador con la
                        notificación de la papeleta de infracción N° <?php echo e($papeleta->NRO_PAPELETA); ?>al domicilio del
                        propietario, presumiéndose como responsable administrativo de la infracción detectada, conforme a
                        las disposiciones prescritas en el inciso 24.4 del artículo 24 de la Ley General de Transporte y
                        Tránsito Terrestre, Ley N° 27181, en concordancia con el segundo considerando del artículo 289 e
                        inciso 2 del artículo 329 del T.U.O del Reglamento Nacional de Tránsito; siendo que, el numeral 34.1
                        del artículo 34 de la Ley N° 27181, establece: “La transferencia de propiedad y otros actos
                        modificatorios referidos a vehículos automotores se formaliza mediante su inscripción en el Registro
                        de Propiedad Vehicular”; </p>
                    <p class="parrafo"> Que, obra en los actuados la papeleta de infracción en cuestión, en donde es de
                        verse que, la infracción es de Código <strong><?php echo e($papeleta->COD_INFRACCION); ?></strong>, por
                        <strong>“<?php echo e(mb_strtoupper($papeleta->sistema_infraccion_contenido, 'UTF-8')); ?>”</strong>,
                        tipificada como infracción en el Cuadro de Tipificación, Sanciones y Medidas Preventivas Aplicables
                        a las Infracciones de Tránsito Terrestre - Anexo I del Reglamento Nacional de Transito - Código de
                        Tránsito; infracción detectada en <strong><?php echo e($papeleta->DIR_LUGAR_INFRACCION); ?></strong>, conforme
                        consta en la Papeleta de Infracción <strong>N° <?php echo e($papeleta->NRO_PAPELETA); ?></strong> de fecha
                        <strong><?php echo e($remito->getFechaFormateada($papeleta->FEC_PAPELETA)); ?></strong>; </p>
                    <p class="parrafo"> Que, mediante la <strong>Resolución Gerencial N°
                            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
                        de fecha
                        <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?>,
                        la
                        <?php echo e($remito->getNombreSubGerenciaByFecha(\Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d'), 0)); ?>resolvió
                        sancionar administrativamente a <strong>
                            <?php if($contador > 1): ?>
                                <?php $__currentLoopData = $propietarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $var++;
                                        if ($var == $contador) {
                                            $slash = '';
                                        } else {
                                            $slash = ' / ';
                                        }
                                    ?> <?php echo e($value->APE_NOM); ?><?php echo e($slash ?? ''); ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <?php echo e($propietarios[0]->APE_NOM); ?> <?php endif; ?>
                        </strong> al pago de la multa equivalente
                        al<?php echo e($papeleta->getSistemaInfraccionContenidoAttributePorcentaje()); ?>% de la UIT vigente a la fecha
                        de cancelación, por la comisión de la infracción de Código <?php echo e($papeleta->COD_INFRACCION); ?>;
                        verificada mediante papeleta de infración N° <?php echo e($papeleta->NRO_PAPELETA); ?>, al quedar acreditado
                        que el conductor del vehículo de placa de rodaje <?php echo e($papeleta->PLACA); ?> se encontraba
                        contraviniendo la norma antes glosada; </p>
                    <p class="parrafo">Que, estando a lo dispuesto en el numeral 2) del artículo 327 que establece:
                        <strong><span style="font-style: italic">“Para la imposición de la papeleta por infracción detectada
                                la autoridad competente deberá: b) Probar de manera verosímil la comisión de la infracción y
                                la identificación del vehículo en que se comete la misma.- La papeleta de infracción que se
                                imponga deberá ser notificada en el domicilio del propietario del vehículo, de acuerdo a la
                                información que figure en el Registro de Propiedad Vehicular, presumiéndose a éste como
                                responsable de la comisión de la infracción, <span style="text-decoration: underline">salvo
                                    que acredite de manera indubitable, que el vehículo con el que se cometió la infracción
                                    lo había enajenado, no estaba bajo su tenencia o posesión, debiendo denunciar ante la
                                    autoridad competente, los datos del comprador, tenedor o poseedor del vehículo
                                    responsable</span>”</span></strong>; </p>
                    <p class="parrafo">Que, asimismo resulta pertinente señalar lo dispuesto en el Artículo 5 del Decreto
                        Supremo N° 016-2009-MTC, modificado por el Artículo 1° del Decreto Supremo N° 003-2014-MTC, en el
                        cual se establecen las <strong>competencias de las municipalidad provinciales en materia de tránsito
                            terrestre,</strong> cuyo numeral 3 se describen las competencias de fiscalización, tales como:
                        <strong><span style="font-style: italic; text-decoration:underline;">a) Supervisar, detectar
                                infracciones, imponer sanciones y aplicar las medidas preventivas que correspondan por el
                                incumplimientio de las disposiciones del presente Reglamento y sus normas
                                complementarias,</span></strong> b) Inscribir en el Registro Nacional de Sanciones, las
                        papeletas de infracción impuestas en el ámbito de su competencia; así como las medidas preventivas y
                        sanciones que imponga en la red vial (vecinal, rural y urbana), disposición legal que faculta a la
                        Municipalidad Provincial del Callao para imponer las sanciones administrativas respectivas, en caso
                        de incumplimiento a la normativa; </p>
                    <p class="parrafo">Que, según el numeral 2.1 del inciso 2 del artículo 326 del citado TUO del Reglamento
                        Nacional de Tránsito, cuando se trate de infracciones detectadas mediante medios electrónicos,
                        computarizados u otros mecanismos tecnológicos, las papeletas que se impongan por la comisión de
                        infracciones de tránsito deben contener lo siguiente: Los campos citados en los numerales 1.1, 1.4,
                        1.6 y 1.8 del citado artículo 326, además de la descripción del medio probatorio fílmico,
                        fotográfico u otro similar obtenido, el mismo que deberá ser legible; por lo que la papeleta de
                        infracción materia del presente, como prueba instrumental resulta válida para todos sus efectos, al
                        haberse cumplido todos los requisitos y formalidades legales especificadas en la normativa de la
                        materia;</p>
                    <p class="parrafo"> Que, la citada infracción al tránsito, fue detectada a través de un Equipo de
                        Fiscalización Electrónica conforme lo establece el literal a) del inciso 2 del artículo 327 del
                        citado Reglamento Nacional de Tránsito: “Para la imposición de la papeleta por infracción detectada
                        a través de medios electrónicos, computarizados u otro tipo de mecanismos tecnológicos la autoridad
                        competente debe: a) contar con medios electrónicos computarizados u otro tipo de mecanismos
                        tecnológicos debidamente certificados por la autoridad nacional competente (…). La referida
                        certificación no debe tener más de un año de antigüedad (…)”; </p>
                    <p class="parrafo">Es así que, la citada papeleta de infracción registra los datos del funcionario que
                        detectó la comisión de la infracción
                        (<strong><?php echo e($papeleta->sistema_autoridad ? $papeleta->sistema_autoridad->APE_NOM : ''); ?></strong>,
                        Resolución de
                        Alcaldía<?php echo e($papeleta->sistema_autoridad ? $papeleta->sistema_autoridad->CODIGO : ''); ?>, incluida la
                        firma digital del funcionario);</p>
                    <p class="parrafo">Que por último, de la evaluación al presente recurso; se tiene que,
                        "<strong><?php echo e($remito->argumento_gerencia); ?></strong>";</p>
                    <p class="parrafo">Que, en ese contexto, el TUO de la Ley N° 27444 – Ley de Procedimiento administrativo
                        General, Artículo 173° Carga de la Prueba, 173.2 indica: “(…) Corresponde a los administrados
                        aportar pruebas mediante la presentación de documentos e informes, proponer pericias, testimonios,
                        inspecciones y demás diligencias permitidas, o aducir alegaciones (…)”, esto quiere decir que el
                        administrado posee la facultad de desvirtuar por intermedio de instrumentos probatorios, la presunta
                        infracción imputada por la administración; hecho que no se presenta en el presente Recurso
                        Apelatorio considerando que no se demuestra lo alegado por el recurrente;</p>
                    <p class="parrafo"> Por lo tanto, la Resolución impugnada se sustenta y se encuentra debidamente
                        motivada por las normas referidas anteriormente; </p>
                    <p class="parrafo"> Estando a lo expuesto en la presente y a lo expresado en el <strong>Informe N°
                            <?php echo e(substr('000000' . intval($remito->informe_abg), -6)); ?>-<?php echo e($anioActual); ?>-MPC-ODSSTMU/GFT/<?php echo e($remito->sigla_abg); ?></strong>,
                        y de conformidad con la Ley del Procedimiento Administrativo General - Ley N° 27444, la Ley Orgánica
                        de las Municipalidades - Ley N° 27972, y en uso de las atribuciones conferidas a la Gerencia de
                        Fiscalización y Transporte a través de la Ordenanza Municipal N° 015-2023-MPC que aprueba el
                        Reglamento de Organización y Funciones (ROF) de la Municipalidad Provincial del Callao; </p>
                    <p class="seccion"> <u><strong>SE RESUELVE:</strong></u> </p>
                    <p class="parrafo"><strong>ARTÍCULO PRIMERO.-</strong> Declarar
                        <strong><?php echo e($remito->resultado); ?></strong> el Recurso de Apelación interpuesto por
                        <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, contra la
                        <strong>Resolución Gerencial de Sanción N°
                            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
                        de
                        fecha<?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>,
                        por las razones expuestas en la parte considerativa de la presente Resolución. </p>
                    <p class="parrafo"> <strong>ARTÍCULO SEGUNDO.-</strong>Dar por agotada la vía administrativa. </p>
                    <p class="parrafo"><strong>ARTÍCULO TERCERO.-</strong>Encargar a la
                        <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha, 0)); ?> dependiente de la
                        <?php echo e($remito->getNombreGerenciaByFecha($remito->fecha, 0)); ?>, el cumplimiento de la presente
                        Resolución. </p>
                    <p class="parrafo"> <strong>ARTÍCULO CUARTO.-</strong><strong>NOTIFICAR</strong> la presente Resolución
                        al administrado en el domicilio indicado en vistos de acuerdo a Ley, para su conocimiento y fines
                        que estime pertinente; </p> <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevafirma', [
                            'firma' => $remito->apelacion_firma->firma,
                            'inicial' => $remito->empleado_emisor->inicial,
                            'ini_abg' => $remito->sigla_abg,
                        ]); ?>
                    <?php echo $__env->renderComponent(); ?>
        </main>
    </body>

    </html>
<?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/RESOLUCIÓN30.blade.php ENDPATH**/ ?>