<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-type" content="text/html;charset=utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title></title>
</head> <?php echo $__env->yieldContent('styles'); ?><style>
    p {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 10.3pt
    }

    @page  {
        margin: 0
    }

    body {
        margin-top: 5.7cm;
        margin-left: 2.5cm;
        margin-right: 2.4cm;
        margin-bottom: 1.5cm
    }

    header {
        position: fixed;
        top: .2cm;
        left: 2cm;
        right: 0;
        height: 2.5cm;
        font-family: helvetica
    }

    footer {
        position: fixed;
        bottom: 0;
        left: 2.5cm;
        right: 2.5cm;
        height: 2.2cm;
        width: 100%
    }

    .segundo_footer {
        position: absolute;
        bottom: 50px;
        height: 1.2cm;
        width: 100%;
        page-break-after: always
    }

    .vistogtmu {
        position: fixed;
        bottom: 550px;
        left: -2px;
        right: 0;
        height: 90px
    }

    .vistogft {
        position: fixed;
        bottom: 550px;
        left: 2px;
        right: 0;
        height: 90px
    }

    p.parrafo_footer {
        font-size: 10px
    }

    p.parrafo {
        text-align: justify
    }

    p.seccion {
        font-weight: bold
    }

    .ajuste {
        margin-top: 0;
        margin-bottom: 8.5px
    }

    .page_break {
        page-break-before: always
    }
</style><?php
    $validadorResolucion = \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-02-06' ? '0' : '1';
    $nuevoIndicadorInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d') >= '2025-04-01' ? 'A' : '';
    $validarorRes = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d') >= '2025-10-08' ? 'cf' : 'mp';
    $anioActual = \Carbon\Carbon::now()->format('Y');
    $rutaimg = Request::root() . '/public/img/Cabecera_MPC_Actual.png';
    $contador = $sistema_reclamo->sistema_reclamo_administrado->APE_NOM . $sistema_reclamo->sistema_reclamo_administrado->DIRECCION . $sistema_reclamo->sistema_reclamo_administrado->ubigeo . $remito->getNombreSubGerenciaByFecha($remito_informe->fecha, 0);
    $cont = strlen($contador);

    //print_r($validadorResolucion);exit();

?>

<body> <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevofooter'); ?>
        <?php echo $__env->renderComponent(); ?> <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevoheader2', [
            'periodo' => $remito->apelacion_periodo->descripcion,
            'rutaimg' => $rutaimg,
            'remito' => $remito,
        ]); ?>
        <?php echo $__env->renderComponent(); ?> <main><br> <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogft_' . $validarorRes); ?>
        <?php echo $__env->renderComponent(); ?> <p class="seccion">EL <?php echo e($remito->getCargoGerenciaByFecha($remito->fecha)); ?> DE LA MUNICIPALIDAD
            PROVINCIAL DEL CALLAO:</p>
        <p class="seccion"><u>VISTO:</u></p>
        <p class="parrafo">El <strong>Informe N°
                <?php echo e($remito_informe->numero_doc . $nuevoIndicadorInforme); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong>
            de fecha <strong><?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?></strong>,emitido por la
            <?php echo e($remito->getNombreSubGerenciaByFecha($remito_informe->fecha, 0)); ?><strong> y el Expediente Administrativo
                N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de fecha
            <strong><?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?></strong>, presentado por
            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>,identificado con
            <?php echo e($sistema_reclamo->sistema_reclamo_administrado->getTipoDocumentoReclamo($sistema_reclamo->sistema_reclamo_administrado->TIP_DOCUMENTO)); ?>

            N° <?php echo e($sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO); ?>,señalando domicilio
            en<?php echo e($sistema_reclamo->sistema_reclamo_administrado->DIRECCION); ?><?php echo e($sistema_reclamo->sistema_reclamo_administrado->ubigeo); ?>,mediante
            el cual interpone recurso impugnatorio contra
            la<strong><?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION)); ?>

                N°
                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
            de fecha
            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?>,
            emitida por la
            <?php echo e($remito->getNombreSubGerenciaByFecha(\Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d'), 0)); ?>

            <?php if($validadorResolucion == '0'): ?>
                <sup>1</sup>
                <?php endif; ?>;</p>
        <p class="seccion"><u>CONSIDERANDO:</u></p>
        <p class="parrafo">Que,según el artículo 194° de la Constitución Política del Perú las municipalidades
            provinciales y distritales son los órganos de gobierno local.Tienen autonomía política,económica y
            administrativa en los asuntos de su competencia;</p>
        <p class="parrafo">Que,de conformidad con el artículo II de la Ley Orgánica de Municipalidades-Ley N°27972,los
            gobiernos locales gozan de autonomía política,económica y administrativa en los asuntos de su competencia.La
            autonomía que la Constitución Política del Perú establece para las municipalidades radica en la facultad de
            ejercer actos de gobierno,administrativos y de administración,con sujeción al ordenamiento jurídico;</p>
        <p class="parrafo">Que,esta Corporación Edil,es la autoridad competente en materia de transporte y
            tránsito,teniendo dentro de sus atribuciones,competencia normativa,de gestión y fiscalización,y de esta
            última supervisar,detectar infracciones e imponer sanciones por incumplimiento de los dispositivos legales
            vinculados al transporte y tránsito terrestre,de conformidad con lo dispuesto en el literal l)del numeral
            17.1 del artículo 17 de la Ley General de Transporte y Tránsito Terrestre,Ley N°27181,y los artículos 5 y
            304 del T.U.O del Reglamento Nacional de Tránsito–Código de Tránsito aprobado por el Decreto Supremo
            N°016-2009-MTC y sus modificatorias;</p>
        <p class="parrafo">Que,mediante Ordenanza Municipal Nº015-2023/MPC,se aprueba la Nueva Estructura Orgánica y el
            Reglamento de Organización y Funciones(ROF)de la Municipalidad Provincial del Callao;siendo que,mediante
            Decreto de Alcaldía N°017-2023-ALC/MPC se aprueba el Manual de Operaciones del Programa del Órgano
            Desconcentrado del Sistema de Servicio de Tránsito,Transporte y Movilidad Urbana,el mismo que en su artículo
            20 dispone como parte de las funciones de la Gerencia de Fiscalización y Transporte;o)Resolver los recursos
            de apelación interpuestos contra las resoluciones de la Subgerencia de Procedimiento Sancionador referidas a
            las sanciones administrativas impuestas por la comisión de infracción a los Reglamentos Nacionales en
            materia de transporte y tránsito.</p>
        <?php if($validadorResolucion == '0'): ?>
            <p style="margin:0"> <?php $__env->startComponent('reporte.apelacion.components.resolucion.segundofooter', ['remito' => $remito]); ?>
                    <?php echo $__env->renderComponent(); ?> </p> <?php endif; ?> <p class="parrafo">Que,el artículo 220 del T.U.O.de la Ley N°27444,Ley del
                    Procedimiento Administrativo General aprobado mediante Decreto Supremo N°004-2019-JUS,establece que el
                    recurso de apelación se interpondrá cuando la impugnación se sustente en diferente interpretación de las
                    pruebas producidas o cuando se trate de cuestiones de puro derecho,debiendo dirigirse a la autoridad que
                    expidió el acto que se impugna para que se eleve lo actuado al superior jerárquico;</p>
                <p class="parrafo">Que revisada la fecha de notificación del resolutivo impugnado(<?php echo e($fec_noti_res); ?>)y la
                    fecha de presentación del recurso materia del presente
                    (<?php echo e($remito->getFechaFormateada($remito->reclamo_procesado->fecha)); ?>),se puede advertir que el mismo
                    ha sido interpuesto dentro del plazo previsto en el artículo 15° del Decreto Supremo N°004-2020-MTC,que
                    aprueba el Reglamento del Procedimiento Administrativo Sancionador Especial de Tramitación Sumaria en
                    materia de transporte y tránsito terrestre,y sus servicios complementarios,que dispone que el término
                    para la interposición de los recursos es de quince(15)días hábiles desde su notificación;</p>
                <p class="parrafo">Que,mediante Informe <strong>N°
                        <?php echo e($remito_informe->numero_doc . $nuevoIndicadorInforme); ?>-<?php echo e($remito->getAniobyFecha($remito_informe->fecha)); ?><?php echo e($remito->getSiglasByFecha($remito_informe->fecha)); ?></strong>
                    de fecha <strong><?php echo e($remito->getFechaFormateada($remito_informe->fecha)); ?></strong>, la
                    <?php echo e($remito->getNombreSubGerenciaByFecha($remito_informe->fecha, 0)); ?> remite el recurso impugnatorio
                    planteado mediante Expediente Administrativo <strong>N°
                        <?php echo e($remito->reclamo_procesado->nro_reclamo); ?></strong> de visto,por el cual,el recurrente interpone
                    recurso de apelación a la
                    <strong><?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION)); ?>

                        N°
                        <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
                    de fecha
                    <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?>,conforme
                    a lo estipulado en el inciso 3 del artículo 86 del TUO de la Ley N°27444:"son deberes de las autoridades
                    respecto al procedimiento administrativo,encauzar de oficio el procedimiento,cuando advierta cualquier
                    error u omisión de los administrados(…)";considerando que,de conformidad con lo dispuesto en el citado
                    artículo 15 del Reglamento aprobado mediante Decreto Supremo N°004-2020-MTC,el administrado puede
                    interponer únicamente el recurso de apelación contra la Resolución Final;</p>
                <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogft_' . $validarorRes); ?>
                    <?php echo $__env->renderComponent(); ?> <?php if(count($expedientes)): ?>
                        <p class="parrafo">Que,a mérito del artículo 160° del TUO de la Ley 27444;la administración puede
                            disponer mediante resolución irrecurrible de oficio o a iniciativa de parte la acumulación de los
                            procedimientos en trámite que guarden conexión; y estando <?php $__currentLoopData = $expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                el <strong>Expediente Administrativo N°
                                    <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?></strong> de fecha
                                <?php echo e($remito->getFechaFormateada($value->expediente->sistema_reclamo->FEC_DOC_RECLAMO)); ?>

                                <?php if($index < count($expedientes) - 2): ?>
                                    ,
                                <?php elseif($index == count($expedientes) - 2): ?>
                                    y
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>, guardan relación entre sí respecto a la materia(recurso de impugnación)y al
                                solicitante;se procede a su acumulación;</p> <?php endif; ?> <?php
                                    $contador = count($propietarios);
                                    $var = 0;
                                ?> <p class="parrafo">Que,el
                            administrado sustenta su recurso de apelación manifestando
                            que:"…<strong><?php echo e($remito->argumento); ?></strong>…";</p>
                        <p class="parrafo">Que,mediante la
                            <strong><?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION)); ?>

                                N°
                                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?></strong>
                            de fecha
                            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' '); ?>,la
                            <?php echo e($remito->getNombreSubGerenciaByFecha(\Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d'), 0)); ?>resolvió
                            sancionar administrativamente a <strong>
                                <?php if($contador > 1): ?>
                                    <?php $__currentLoopData = $propietarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $var++;
                                            if ($var == $contador) {
                                                $slash = '';
                                            } else {
                                                $slash = '/';
                                            }
                                        ?> <?php echo e($value->APE_NOM); ?><?php echo e($slash ?? ''); ?>

                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> <?php else: ?><?php echo e($propietarios[0]->APE_NOM); ?> <?php endif; ?>
                            </strong> al pago de la multa equivalente al
                            <?php echo e($papeleta->getSistemaInfraccionContenidoAttributePorcentaje()); ?>% de la UIT vigente a la fecha
                            de cancelación,por la comisión de la infracción de Código <?php echo e($papeleta->COD_INFRACCION); ?> por
                            "<strong><?php echo e(mb_strtoupper($papeleta->sistema_infraccion_contenido, 'UTF-8')); ?></strong>",tipificada
                            como tal,en el Cuadro de Tipificación,Sanciones y Medidas Preventivas Aplicables a las Infracciones
                            de Tránsito Terrestre-Anexo I del Reglamento Nacional de Tránsito-Código de Tránsito,infracción
                            detectada en <strong><?php echo e($papeleta->DIR_LUGAR_INFRACCION); ?></strong>, conforme consta en la
                            <strong>Papeleta de Infración N° <?php echo e($papeleta->NRO_PAPELETA); ?> de fecha
                                <?php echo e($remito->getFechaFormateada($papeleta->FEC_PAPELETA)); ?></strong>, de acuerdo a lo previsto
                            en el tercer párrafo del artículo 324 del TUO del Reglamento Nacional de Tránsito;al quedar
                            acreditado que el conductor del vehículo de placa de rodaje <strong>N°
                                <?php echo e($papeleta->PLACA); ?></strong>, se encontraba contraviniendo la norma antes glosada;</p>
                        <p class="parrafo"> Que,asimismo,la citada papeleta de infracción registra los datos del funcionario que
                            validó la comisión de la infracción
                            (<strong><?php echo e($papeleta->sistema_autoridad ? $papeleta->sistema_autoridad->APE_NOM : ''); ?></strong>,Resolución
                            de Alcaldía<?php echo e($papeleta->sistema_autoridad ? $papeleta->sistema_autoridad->CODIGO : ''); ?>,incluida
                            la firma digital del funcionario);</p> <?php $__env->startComponent('reporte.apelacion.components.resolucion.vistogft_' . $validarorRes); ?>
                        <?php echo $__env->renderComponent(); ?> <p class="parrafo">Que,según el numeral 2.1 del inciso 2 del artículo 326 del citado TUO
                            del Reglamento Nacional de Tránsito,cuando se trate de infracciones detectadas mediante medios
                            electrónicos,computarizados u otros mecanismos tecnológicos,las papeletas que se impongan por la
                            comisión de infracciones de tránsito deben contener lo siguiente:Los campos citados en los numerales
                            1.1,1.4,1.6 y 1.8 del citado artículo 326,además de la descripción del medio probatorio
                            fílmico,fotográfico u otro similar obtenido,el mismo que deberá ser legible;por lo que la papeleta
                            de infracción materia del presente,como prueba instrumental resulta válida para todos sus efectos,al
                            haberse cumplido todos los requisitos y formalidades legales especificadas en la normativa de la
                            materia;</p>
                        <p class="parrafo">Que,finalmente,de la evaluación al presente recurso;se tiene
                            que:"<strong><?php echo e($remito->argumento_gerencia); ?></strong>";</p>
                        <p class="parrafo">Que,por último,de la evaluación al presente recurso;se tiene que el numeral 173.2 del
                            artículo 173 del TUO de la Ley N°27444,referido a la carga de la prueba,indica que:"(…)Corresponde a
                            los administrados aportar pruebas mediante la presentación de documentos e informes,proponer
                            pericias,testimonios,inspecciones y demás diligencias permitidas,o aducir alegaciones(…)",esto
                            quiere decir que,el administrado posee la facultad de desvirtuar por intermedio de instrumentos
                            probatorios,la presunta infracción imputada por la administración;hecho que no se presenta en el
                            presente Recurso impugnatorio presentado por la recurrente al no lograr desvirtuar el hecho
                            generador de la infracción de tránsito de código <strong><?php echo e($papeleta->COD_INFRACCION); ?></strong>;
                            por tanto,los argumentos planteados por el recurrente resultan insuficientes para variar lo resuelto
                            en el resolutivo impugnado;</p>
                        <p class="parrafo">Estando a lo expuesto en la presente y a lo expresado en el <strong>Informe N°
                                <?php echo e(substr('000000' . intval($remito->informe_abg), -6)); ?>-<?php echo e($anioActual); ?>-MPC-ODSSTMU-GG-GFT-<?php echo e($usuario_encargado ? strtoupper($usuario_encargado->sigla) : $remito->sigla_abg); ?></strong>,
                            y de conformidad con la Ley del Procedimiento Administrativo General-Ley N°27444,la Ley Orgánica de
                            las Municipalidades-Ley N°27972,y en uso de las atribuciones conferidas a la Gerencia de
                            Fiscalización y Transporte mediante Ordenanza Municipal N°015-2023-MPC y el Decreto de Alcaldía
                            N°017-2023-ALC/MPC;</p>
                        <p class="seccion"><u><strong>SE RESUELVE:</strong></u></p>
                        <p class="parrafo"><strong>ARTÍCULO PRIMERO.-</strong> Declarar
                            <strong><?php echo e($remito->resultado); ?></strong> el Recurso de Apelación interpuesto por
                            <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, contra la
                            <strong><?php echo e($remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION)); ?>

                                N°
                                <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N'); ?></strong>
                            de fecha
                            <?php echo e($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/F.'); ?>,por
                            las razones expuestas en la parte considerativa de la presente Resolución.</p>
                        <p class="parrafo"><strong>ARTÍCULO SEGUNDO.-</strong> Dar por agotada la vía administrativa.</p>
                        <p class="parrafo"><strong>ARTÍCULO TERCERO.-</strong>Encargar a la
                            <?php echo e($remito->getNombreSubGerenciaByFecha($remito->fecha, 0)); ?> dependiente de la
                            <?php echo e($remito->getNombreGerenciaByFecha($remito->fecha, 0)); ?>, el cumplimiento de la presente
                            Resolución.</p>
                        <p class="parrafo"><strong>ARTÍCULO CUARTO.-</strong><strong> NOTIFICAR</strong> la presente Resolución
                            al administrado en el domicilio indicado en vistos de acuerdo a Ley,para su conocimiento y fines que
                            estime pertinente;</p> <?php $__env->startComponent('reporte.apelacion.components.resolucion.nuevafirma', [
                                'firma' => $remito->apelacion_firma->firma,
                                'inicial' => $remito->empleado_emisor->inicial,
                                'ini_abg' => $remito->sigla_abg,
                            ]); ?>
                        <?php echo $__env->renderComponent(); ?>
            </main>
        </body>

        </html>
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/RESOLUCIÓN42.blade.php ENDPATH**/ ?>