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
    $validadorInforme = $fechaInforme < '2023-07-17' ? '0' : '1';
    $validadorResolucion = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-07-17' ? '0' : '1';
    $nomGerencia = $fechaInforme < '2023-07-17' ? 'Gerencia de Transporte y Tránsito' : 'Sub Gerencia de Fiscalización de Tránsito y Transporte';
    $nomGerenciaRes = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-07-17' ? 'Gerencia de Transporte y Tránsito' : 'Sub Gerencia de Fiscalización de Tránsito y Transporte';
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
        <p class="parrafo"> El <strong> Informe N°
                <?php echo e($remito_informe->numero_doc); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong>
            de fecha <strong><?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?></strong>, emitido por la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito_informe->fecha, 0)); ?><strong> y el Expediente Administrativo
                N°<?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?></strong>, presentado por
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, identificado con DNI N°
            <?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?>, señalando domicilio
            en<?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?><?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?>,
            mediante el cual interpone recurso impugnatorio contra la <strong>Resolución Gerencial de Sanción
                N°<?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>,
            emitida por la
            <?php echo e($remito->getNombreSubGerenciaByFecha(\Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d'), 0)); ?>

            <?php if($validadorResolucion == '0'): ?>
                <sup>1</sup>
            <?php endif; ?>, y notificada el <?php echo e($fec_noti_res); ?>, referida a la <strong> Papeleta de
                Infracción N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong>, notificada el <?php echo e($fec_noti_pap); ?>;
        </p>
        <p class="seccion"> <u>CONSIDERANDO:</u> </p>
        <p class="parrafo">Que, según el artículo 194° de la Constitución Política del Perú las municipalidades
            provinciales y distritales son los órganos de gobierno local. Tienen autonomía política, económica y
            administrativa en los asuntos de su competencia; </p>
        <p class="parrafo">Que, esta Corporación Edil, es la autoridad competente en materia de transporte y tránsito,
            teniendo dentro de sus atribuciones, competencia normativa, de gestión y fiscalización, y de esta última
            supervisar, detectar infracciones e imponer sanciones por incumplimiento de los dispositivos legales
            vinculados al transporte y tránsito terrestre, de conformidad con lo dispuesto en el literal l) del numeral
            17.1 del artículo 17 de la Ley General de Transporte y Tránsito Terrestre, Ley N° 27181, y los artículos 5 y
            304 del T.U.O del Reglamento Nacional de Tránsito – Código de Tránsito aprobado por el Decreto Supremo N°
            016-2009-MTC y sus modificatorias; </p>
        <p class="parrafo">Que, conforme a lo dispuesto en el numeral 1.2 del articulo IV del Titulo Preliminar del TUO
            de la Ley del Procedimiento Administrativo General, referente al principio del debido procedimiento, se
            establece que: “Los Administrados gozan de los derechos y garantías implícitos al debido procedimiento
            administrativo. Tales derechos y garantías comprenden, de modo enunciativo mas no limititativo, los derechos
            a ser notificados; acceder al expediente; a refutar los cargos imputados; a exponer argumentos y a presentar
            alegatos complementarios; a ofrecer y producir pruebas (…); </p>
        <p class="parrafo">Qué, asimismo, el artículo 289 del Código de Tránsito establece que “Cuando no se llegue a
            identificar al conductor infractor, se presume la responsabilidad administrativa del propietario del
            vehículo, salvo que acredite de manera indubitable que lo había enajenado, o no estaba bajo su tenencia o
            posesión, denunciando en ese supuesto al comprador, tenedor o poseedor como responsable”; </p>
        <?php if($validadorResolucion == '0'): ?>
            <p style="margin: 0px"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.segundofooter', ['remito' => $remito]); ?>
                <?php echo $__env->renderComponent(); ?> </p>
        <?php endif; ?>
        <p class="parrafo">Que, de acuerdo al numeral 5 del artículo 3° del TUO de la
            Ley del Procedimiento Administrativo General, son requisitos de validez del acto administrativo: “(…) 5.
            Procedimiento Regular. – Antes de su emisión, el acto debe ser conformado mediante el cumplimiento del
            procedimiento administrativo previsto para su generación”, es decir, que cada una de las diligencias,
            etapas y actos generados para la emisión de un acto administrativo deben estar dotados de una adecuada y
            correcta formulación, libre de vicios o cualquier defecto, que pueda provocar una afectación a los
            intereses, obligaciones o derechos de los administrados; </p>
        <p class="parrafo"> Que, conforme al numeral 2 del artículo 10° del TUO de la Ley del Procedimiento
            Administrativo General, son vicios del acto administrativo que causen su nulidad de pleno derecho <span
                style="font-style:italic">“(…) El defecto o la omisión de alguno de sus requisitos de validez, salvo
                que se presente alguno de los supuestos de conservación del acto a que se refiere el artículo 14”
                (…)”</span>, por lo que al advertirse la falta de alguno de sus elementos esenciales, aquellos que
            resguardan la legitimidad del acto administrativo, son susceptibles de ser declarados nulos y por tanto
            ineficaces; </p>
        <p class="parrafo"> Que, mediante Ordenanza Municipal Nº 015-2023/MPC, se aprueba la Nueva Estructura
            Orgánica y el Reglamento de Organización y Funciones (ROF) de la Municipalidad Provincial del Callao;
            siendo que, mediante Decreto de Alcaldía N°017-2023-ALC/MPC se aprueba el Manual de Operaciones del
            Programa del Órgano Desconcentrado del Sistema de Servicio de Tránsito, Transporte y Movilidad Urbana,
            el mismo que en su artículo 20 dispone como parte de las funciones de la Gerencia de Fiscalización y
            Transporte; o) Resolver los recursos de apelación interpuestos contra las resoluciones de la Subgerencia
            de Procedimiento Sancionador referidas a las sanciones administrativas impuestas por la comisión de
            infracción a los Reglamentos Nacionales en materia de transporte y tránsito.</p>
        <p class="parrafo"> Que, asimismo, con respecto a la nulidad de los actos administrativos, cabe indicar que
            estos pueden ser advertidos por parte de los administrados, así como de oficio, y es en este último
            caso, que la ley establece que quién conoce de la nulidad de oficio, es la autoridad superior de quien
            dictó el acto administrativo viciado, esto, según el numeral 11.2 del articulo 11° del TUO de la Ley del
            Procedimiento Administrativo General, así como por lo establecido por el artículo 213° de la referida
            normal, cuando se agravien el interés público o lesionen derechos fundamentales; </p>
        <p class="parrafo"> Que, el artículo 7° del Decreto Supremo N°004-2020-MTC, que aprueba el Reglamento del
            Procedimiento Administrativo Sancionador Especial de Tramitación Sumaria en Materia de Transporte y
            Tránsito Terrestre, y sus Servicios Complementarios, indica que, notificado el documento de imputación
            de cargos, el administrado puede: <span style="font-style: italic">“7.2 Efectuar los descargos de la
                imputación efectuada: El administrado puede presentar sus descargos por escrito ante la unidad
                orgánica o dependencia de la autoridad competente a cargo de la instrucción del procedimiento, a fin
                de desvirtuar la imputación efectuada, ofreciendo los medios probatorios que considere pertinentes.
                El plazo para la presentación de descargos es de cinco (5) dias hábiles contados a partir del día
                siguiente de la notificación del cocumento de imputación de cargos”</span>, estableciendose con
            ello, una de las garantías mínimas concernientes al derecho al debido procedimiento, al establecer un
            plazo razonable para que el administrado pueda defenderse y formular sus alegatos para desvirtuar las
            imputaciones que pudieran hacerse en su contra; </p>

        <p class="parrafo">Que, en ese sentido, el derecho de defensa constituye un derecho fundamental reconocido en el
            numeral 1.2 del artículo IV del Titulo Preliminar del TUO de la Ley N°27444, el cual refiere que todo
            administrado tiene derecho a exponer los argumentos que sustente su defensa; mientras que el numeral 254.1
            del artículo 254° del TUO de la Ley N°27444, reconoce que el administrado tiene derecho a contar con un
            plazo razonable para ejercer su derecho de defensa, señalando que: <span style="font-style: italic;">“Para
                el ejercicio de la potestad
                sancionadora se requiere obligatoriamente haber seguido el procedimiento legal o reglamentariamente
                establecido caracterizado por: (…) 4.- Otorgar al administrado un plazo de cinco dias para formular sus
                alegaciones y utilizar los medios de defensa, admitidos por el ordenamiento juridico (…)”</span>, por lo
            que
            cualquier acto u omisión que intente impedir, obstaculizar o rechazar la oportunidad con la que cuenta el
            administrado para ejercer su defensa, y ser tomado en cuenta, es causal de vulneración a las garantías
            mínimas referidas al debido procedimiento; </p>

        <p class="parrafo">Que, asimismo, cuando nos referimos a la vulneración del derecho del administrado para
            ofrecer pruebas, lo que debe ser tomado en cuenta es el hecho que la administración omita la calificación y
            ponderación del descargo, en el cual no solo se ejercería una defensa jurídica sino también un
            cuestionamiento sobre las circunstancias y hechos imputados, vulnerando el derecho del administrado a contar
            con la oportunidad de demostrar lo que a su derecho convenga, y de contar con una decision justa y conforme
            a derecho, en base a lo expresado y probado por éste en el procedimiento que se le sigue; es decir, que no
            se puede resolver una determinada imputación, sin tener en cuenta todos los hechos, argumentos y fundamentos
            probatorios que ofrece el administrado, en mérito a su derecho de defensa;</p>

        <?php
            $contador = count($propietarios);
            $var = 0;
        ?> <p class="parrafo">Que, de la revisión del presente procedimiento
            administrativo sancionador contra <strong>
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
                    <?php echo e($propietarios[0]->APE_NOM); ?>

                <?php endif; ?>
            </strong>, se puede observar, que el mismo se inició con la notificación de la <strong>Papeleta de
                infracción N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong>, por la presunta comisión
            de la infracción al tránsito de código <strong><?php echo e($papeleta->COD_INFRACCION); ?></strong>;
            <strong>“<?php echo e(mb_strtoupper($papeleta->sistema_infraccion_contenido, 'UTF-8')); ?>”</strong>,
            infracción detectada durante la conduccion del vehiculo de placa de rodaje
            <strong><?php echo e($papeleta->PLACA); ?></strong>; siendo que, en el
            presente caso, la notificación del documento de imputación de cargos (papeleta de infracción) se entenderá
            validamenrte reazliada con su entrega en el domicilio del conductor presntu responsable, todo ello acorde a
            las disposiciones contenidas em los incisos 6.1 y 6.4 del Decreto Supremo N°004-2020-MTC, que aprueba el
            Reglamento del Procedimiento Administrativo Sancionador Especial de Tramitación Sumaria en Materia de
            Transporte y Transito Terrestre, y sys servicios complementarios, concordante con el inciso 1 del artículo
            329° del Reglamento Nacional de Tránsito;
        </p>

        <p class="parrafo">Que, el administrado sustenta su recurso de apelación manifestando; que la resolución
            impugnada le causa agravio, por no encontrarla con arreglo a derecho, toda vez
            que: <?php echo e($remito->argumento); ?>;</p>


        <p class="parrafo">Que, en virtud a la mencionada papeleta de infracción se emite el <strong>Informe Final de
                Instrucción N°<?php echo e($papeleta->informe_instruccion->NRO_INFORME); ?></strong> y la <strong>Resolución
                Gerencial de Sanción
                N°<?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>,
            que
            sanciona administrativamente a <strong>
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
                    <?php echo e($propietarios[0]->APE_NOM); ?>

                <?php endif; ?>
            </strong>, al pago de la multa
            equivalente al <?php echo e($papeleta->getSistemaInfraccionContenidoAttributePorcentaje()); ?>% de la
            UIT vigente a la fecha de cancelación, por la comisión de la infracción de código
            <strong><?php echo e($papeleta->COD_INFRACCION); ?></strong>,
            infracción contenida
            en el cuadro de tipificación, sanciones y medidas preventivas aplicables a las Infracciones al Tránsito
            Terrestre del Código de Tránsito, precisando que el presunto infractor <strong>“NO HA PRESENTADO
                DESCARGOS”</strong>;
            notificado con fecha <strong><?php echo e($fec_noti_res); ?></strong>, en el domicilio del administrado;
        </p>

        <p class="parrafo">Que, el administrado presenta su descargo contra la papeleta de infracción impuesta dentro
            del plazo de ley; sin embargo no hubo pronunciamiento alguno al respecto, ni en el Informe Final de
            Instrucción, ni en la Resolución Gerencial de Sanción; incurriendo con ello en el supuesto de nulidad de
            acto administrativo contemplado en el numeral 2 del artículo 10° del TUO de la Ley N°27444;</p>

        <p class="parrafo">Que, en tal sentido, se puede advertir en el presente caso, una vulneración al debido
            procedimiento a los derechos del administrado, tales como: afectación de su derecho de defensa, derecho a
            ofrecer pruebas, así como su derecho a una decision motivada y fundada en derecho, contraviniendo el numeral
            1.2 del articulo IV del Título Preliminar del TUO de la Ley N°27444, así como el numeral 2 del artículo 10°
            y numeral 2 del artículo 248° de la referida normal; al emitir y notificar el <strong>Informe Final de
                Instrucción
                N°<?php echo e($papeleta->informe_instruccion->NRO_INFORME); ?></strong> y la <strong>Resolución Gerencial de
                Sanción
                N°<?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>,
            sin considerar el
            descargo presentado por el administrado dentro de los cinco (5) días de ley, a fin de valorar los argumentos
            y pruebas ofrecidas antes de la emision de la Resolucion de Sanción, por lo tanto, en vista de esta omision
            es que corresponde a declarar la nulidad de los mismos y retrotraer el procedimiento administrativo
            sancionador seguido contra <strong>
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
                    <?php echo e($propietarios[0]->APE_NOM); ?>

                <?php endif; ?>
            </strong>, hasta el momento de producido el
            vicio, es decir,
            retrotraer el procedimiento hasta la presentación de descargo presentado contra la papeleta de infracción
            <strong>N° <?php echo e($papeleta->NRO_PAPELETA); ?></strong>;
        </p>

        <p class="parrafo">Que por último, de la evaluación al presente recurso; se tiene que,
            <?php echo e($remito->argumento_gerencia); ?></p>

        <p class="parrafo">Que, el inciso 213.1 del artículo 213° del TUO de la Ley N°27444, establece que, en
            cualqueira de los casos enumerados en el artículo 10°, puede declararse de oficio la nulidad de los actos
            administrativos, aun cuando hayan quedado firmes, siempre que agravien el interés público o lesionen
            derechos fundamentales; precisando que la facultad para declarar la nulidad de oficio de los actos
            administrativos prescribe en el plazo de dos (2) años, contados a partir de la fecha en que hayan quedado
            consentidos; por lo que la autoridad admnistrativa se encuentra con la facultad vigente para declarar su
            nulidad de oficio;</p>

        <p class="parrafo"> Estando a lo expuesto en la presente y a lo expresado en el <strong>Informe N°
                <?php echo e(substr('000000' . intval($remito->informe_abg), -6)); ?>-<?php echo e($anioActual); ?>-MPC-ODSSTMU/GFT/<?php echo e($remito->sigla_abg); ?></strong>,
            y de conformidad con la Ley del Procedimiento Administrativo General - Ley N° 27444, la Ley Orgánica de
            las Municipalidades - Ley N° 27972, y en uso de las atribuciones delegadas a la Gerencia de
            Fiscalización y Transporte mediante Ordenanza Municipal Nº 015-2023/MPC y el Decreto de Alcaldía
            N°017-2023-ALC/MPC; </p>
        <p class="seccion"> <u><strong>SE RESUELVE:</strong></u> </p>
        <p class="parrafo"><strong>ARTÍCULO PRIMERO.-</strong> <strong>CARECE DE OBJETO EMITIR PRONUNCIAMIENTO SOBRE
                EL RECURSO DE APELACION</strong> interpuesto por
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, contra la
            <strong>Resolución Gerencial
                N°<?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>.
        </p>
        <p class="parrafo"><strong>ARTÍCULO SEGUNDO.-</strong> <strong>Declarar la nulidad de oficio</strong> del
            <strong> Informe Final de Instrucción N° <?php echo e($papeleta->informe_instruccion->NRO_INFORME); ?></strong> de
            fecha <?php echo e($remito->getFechaFormateada($papeleta->informe_instruccion->FEC_INFORME)); ?> y la
            <strong>Resolución Gerencial de Sanción N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
            de fecha
            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?>,
            </strong>, y consecuentemente, <strong>RETROTRAER</strong> el Procedimiento Administrativo Sancionador hasta
            la presentación
            de descargo contra la papeleta de infracción <strong>N°<?php echo e($papeleta->NRO_PAPELETA); ?></strong>; por las
            razones expuestas en la parte
            considerativa de la presente Resolución;;
        </p>
        <p class="parrafo"><strong>ARTÍCULO TERCERO.- DERIVAR </strong> copia de la presente resolución y los actuados
            administrativos pertinentes, a la Secretaría Técnica de los Órganos Instructores del Procedimiento
            Administrativo Disciplinario, a efectos de su evaluación conforme corresponda, para deslindar las
            responsabilidades que hubiere lugar respecto al presente caso. </p>
        <p class="parrafo"> <strong>ARTÍCULO CUARTO.- </strong><strong>DEVOLVER</strong> los actuados a la Subgerencia
            de Procedimiento Sancionador, dependiente de la Gerencia de Fiscalización y Transporte, para que proceda
            conforme a sus atribuciones y de acuerdo a lo señalado en la presente Resolución. </p>
        <p class="parrafo"><strong>ARTÍCULO QUINTO.-</strong><strong>NOTIFICAR</strong> la presente Resolución a
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong> con domicilio en
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?>

                <?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?></strong>,
            de acuerdo a Ley, para su conocimiento y fines que estime pertinentes.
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
<?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/RESOLUCIÓN39.blade.php ENDPATH**/ ?>