<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-type" content="text/html;charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title></title>
</head>@yield('styles')<style>
    p {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 10.4pt
    }

    @page {
        margin: 0
    }

    body {
        margin-top: 5.7cm;
        margin-left: 2.5cm;
        margin-right: 2.4cm;
        margin-bottom: 2.2cm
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
        bottom: 0;
        height: 1.3cm;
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

    .vistogft {
        position: fixed;
        bottom: 550px;
        left: 2px;
        right: 0;
        height: 90px
    }
</style>
@php
    $fechaInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d');
    $validadorInforme = $fechaInforme < '2023-07-17' ? '0' : '1';
    $validarorRes = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d') >= '2025-10-08' ? 'cf' : 'mp';
    $validarorROF = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d') >= '2025-12-15' ? 1 : 0;
    $validadorResolucion =
        \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-07-17'
            ? '0'
            : '1';
    $nomGerencia =
        $fechaInforme < '2023-02-06'
            ? 'Gerencia de Transporte y Tránsito'
            : 'Sub Gerencia de Fiscalización de Tránsito y Transporte';
    $nomGerenciaRes =
        \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('Y-m-d') < '2023-02-06'
            ? 'Gerencia de Transporte y Tránsito'
            : 'Sub Gerencia de Fiscalización de Tránsito y Transporte';
    $nuevoIndicadorInforme = \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d') >= '2025-04-01' ? 'A' : '';
    $anioActual = \Carbon\Carbon::now()->format('Y');
    $contador =
        $sistema_reclamo->sistema_reclamo_administrado->APE_NOM .
        $sistema_reclamo->sistema_reclamo_administrado->DIRECCION .
        $sistema_reclamo->sistema_reclamo_administrado->ubigeo .
        $nomGerenciaRes;
    $cont = strlen($contador);
    $contador_inf = count($infractores);
    $var_i = 0;
@endphp

<body> @component('reporte.apelacion.components.resolucion.nuevofooter')
    @endcomponent
    @component('reporte.apelacion.components.resolucion.nuevoheader', [
        'periodo' => $remito->apelacion_periodo->descripcion,
        'remito' => $remito,
    ])
    @endcomponent <main>
        @component('reporte.apelacion.components.resolucion.vistogft_' . $validarorRes)
        @endcomponent <br>
        <p class="seccion">EL {{ $remito->getCargoGerenciaByFecha($remito->fecha) }} DE LA MUNICIPALIDAD
            PROVINCIAL DEL CALLAO:</p>
        <p class="seccion"><u>VISTO:</u></p>
        <p class="parrafo">El <strong>Informe N°
                {{ $remito_informe->numero_doc . $nuevoIndicadorInforme }}-{{ $remito->getAniobyFecha($remito_informe->fecha) }}{{ $remito->getSiglasByFecha($remito_informe->fecha) }}</strong>
            de fecha <strong>  {{ \Carbon\Carbon::parse($remito_informe->fecha)->format('d/m/Y') }} </strong>, emitido por la
            {{ $remito->getNombreSubGerenciaByFecha($remito_informe->fecha, 0) }}, mediante el cual remite el
            <strong>Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }}</strong> de
            fecha <strong>  {{ \Carbon\Carbon::parse($remito->reclamo_procesado->fecha)->format('d/m/Y') }} </strong>,
            presentado por <strong>{{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}</strong>,
            identificado con
            {{ $sistema_reclamo->sistema_reclamo_administrado->getTipoDocumentoReclamo($sistema_reclamo->sistema_reclamo_administrado->TIP_DOCUMENTO) }}
            N° {{ $sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO }}, señalando domicilio
            en {{ $sistema_reclamo->sistema_reclamo_administrado->DIRECCION }}
            {{ $sistema_reclamo->sistema_reclamo_administrado->ubigeo }},sobre recurso impugnatorio interpuesto
            contra la Resolución Subgerencial de Sanción N°
            {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion
                ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION .
                    $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)
                : ' ' }}, refererida a la
            <strong>Papeleta de Infracción al Tránsito N°
                {{ $papeleta->NRO_PAPELETA }}</strong> de fecha
            {{ \Carbon\Carbon::parse($papeleta->FEC_PAPELETA)->format('d/m/Y') }}, por la
            infracción de código {{ $papeleta->COD_INFRACCION }} ; y
        </p>
        <p class="seccion"><u>CONSIDERANDO:</u></p>
        <p class="parrafo">Que, según el artículo 194° de la Constitución Política del Perú las
            municipalidades provinciales y distritales son los órganos de gobierno local. Tienen autonomía
            política, económica y administrativa en los asuntos de su competencia;</p>
        <p class="parrafo">
            Que, de conformidad con el artículo II de la Ley Orgánica de Municipalidades - Ley N° 27972, los
            gobiernos locales gozan de autonomía política, económica y administrativa en los asuntos de su
            competencia. La autonomía que la Constitución Política del Perú establece para las
            municipalidades radica en la facultad de ejercer actos de gobierno, administrativos y de
            administración, con sujeción al ordenamiento jurídico;
        </p>
        <p class="parrafo">Que, esta Corporación Edil, es la autoridad competente en materia de transporte y
            tránsito, teniendo dentro de sus atribuciones, competencia normativa, de gestión y
            fiscalización, y de esta última supervisar, detectar infracciones e imponer sanciones por
            incumplimiento de los dispositivos legales vinculados al transporte y tránsito terrestre; todo
            ello, de conformidad con lo dispuesto en el literal l) del numeral 17.1 del artículo 17 de la
            Ley General de Transporte y Tránsito Terrestre, Ley N° 27181, y los artículos 5 y 304 del Texto
            Único Ordenado del Reglamento Nacional de Tránsito - Código de Tránsito aprobado por Decreto
            Supremo N° 016-2009-MTC y sus modificatorias, en adelante Código de Tránsito;</p>
        <p class="parrafo">
            Que, mediante Ordenanza Municipal Nº 030-2025/MPC, se aprueba el Reglamento de Organización y
            Funciones (ROF) y la Nueva Estructura Orgánica de la Municipalidad Provincial del Callao; siendo
            que, mediante Decreto de Alcaldía N° 002-2026-ALC/MPC, se aprueba el Manual de Operaciones del
            Programa del Órgano Desconcentrado del Sistema de Servicio de Tránsito, Transporte y Movilidad
            Urbana, el mismo que en su artículo 21° dispone como parte de las funciones de la Gerencia de
            Fiscalización y Transporte; n) Resolver los recursos de apelación interpuestos contra las
            resoluciones de la Subgerencia de Procedimiento Sancionador referidas a las sanciones
            administrativas impuestas por la comisión de infracción a los Reglamentos Nacionales en materia
            de transporte y tránsito;
        </p>
        <p class="parrafo">
            Que, el artículo 220° del Texto Único Ordenado de la Ley N° 27444, Ley del Procedimiento
            Administrativo General aprobado mediante Decreto Supremo N° 004-2019-JUS vigente a la fecha de
            comisión de la infracción (en adelante TUO de la Ley N° 27444), establece que el recurso de
            apelación se interpondrá cuando la impugnación se sustente en diferente interpretación de las
            pruebas producidas o cuando se trate de cuestiones de puro derecho, debiendo dirigirse a la
            autoridad que expidió el acto que se impugna para que se eleve lo actuado al superior
            jerárquico;
        </p>
        <p class="parrafo">
            Que, mediante informe
            {{ $remito_informe->numero_doc . $nuevoIndicadorInforme }}-{{ $remito->getAniobyFecha($remito_informe->fecha) }}{{ $remito->getSiglasByFecha($remito_informe->fecha) }}
            de fecha <strong> {{ \Carbon\Carbon::parse($remito_informe->fecha)->format('d/m/Y') }} </strong>, la subgerencia de
            Procedimiento Sancionador remite el Expediente Administrativo {{ $remito->reclamo_procesado->nro_reclamo }} (copia) de fecha
            {{ \Carbon\Carbon::parse($remito->reclamo_procesado->fecha)->format('d/m/Y') }},
            referida a la <strong>Papeleta de Infracción al Tránsito N°
                {{ $papeleta->NRO_PAPELETA }}</strong> de fecha
            {{ \Carbon\Carbon::parse($papeleta->FEC_PAPELETA)->format('d/m/Y') }}, de
            conformidad con lo dispuesto en el artículo 15° del Reglamento del Procedimiento Administrativo
            Sancionador Especial de Tramitación Sumaria en materia de transporte y tránsito terrestre, y sus
            servicios complementarios aprobado mediante Decreto Supremo N° 004-2020-MTC el administrado
            puede interponer únicamente el recurso de apelación contra la Resolución Final;
        </p>
        @component('reporte.apelacion.components.resolucion.vistogft_' . $validarorRes)
        @endcomponent
        <p class="parrafo">
            Que, revisada la fecha de notificación del resolutivo impugnado <strong>({{ \Carbon\Carbon::parse($notificacion_resolucion->FEC_ENTREGA)->format('d/m/Y') }})</strong> y la fecha de
            presentación del recurso materia del presente <strong>({{ $sistema_reclamo->fec_doc_reclamo_formateado }}),</strong> se puede
            advertir que el mismo ha
            sido interpuesto dentro del plazo previsto en el citado artículo 15 del Reglamento aprobado
            mediante Decreto Supremo N° 004-2020-MTC, el mismo que dispone que el término para la
            interposición del recurso de apelación es de quince (15) días hábiles desde su notificación;
        </p>
        <p class="parrafo">
            Que, en el presente caso se dio inicio al procedimiento administrativo sancionador con fecha
            {{ \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('d/m/Y') }}, con
            la notificación de la papeleta de infracción N° {{ $papeleta->NRO_PAPELETA }} de
            fecha {{ \Carbon\Carbon::parse($papeleta->FEC_PAPELETA)->format('d/m/Y') }}, en
            el lugar del domicilio de {{ $sistema_reclamo->sistema_reclamo_administrado->DIRECCION }}
            {{ $sistema_reclamo->sistema_reclamo_administrado->ubigeo }}; en su calidad de propietario del
            vehículo de placa {{ $papeleta->PLACA }} y
            responsable administrativamente de las infracciones del tránsito del citado vehículo; conforme a
            lo dispuesto en el inciso 24.4 del artículo 24 de la Ley General de Transporte y Tránsito
            Terrestre, Ley N° 27181, en concordancia con el segundo considerando del artículo 289 e inciso 2
            del artículo 329 del T.U.O del Reglamento Nacional de Tránsito; concordante con el artículo 6
            del Reglamento aprobado mediante Decreto Supremo N° 004-2020-MTC
        </p>
        <p class="parrafo">
            Que, mediante la
            {{ $remito->getNombreResolucion(
                $sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION,
                $papeleta->COD_INFRACCION,
            ) }}
            N°
            {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion
                ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION .
                    $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)
                : ' ' }}
            de fecha
            {{ \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('d/m/Y') }},
            notificada con fecha {{ \Carbon\Carbon::parse($notificacion_resolucion->FEC_ENTREGA)->format('d/m/Y') }}, la Subgerencia de Procedimiento Sancionador
            resolvió SANCIONAR administrativamente a  @if ($contador_inf > 1)
                @foreach ($infractores as $value)
                    @php
                        $var_i++;
                        $slash_i = $var_i == $contador_inf ? '' : '/';
                    @endphp{{ $value->APE_NOM }}{{ $slash_i }}
                @endforeach @else{{ $infractores[0]->APE_NOM }}
            @endif al pago de la multa equivalente al
            {{ $papeleta->getSistemaInfraccionContenidoAttributePorcentaje() }}% de la
            UIT vigente a la fecha de cancelación, por la comisión de la infracción de Código
            {{ $papeleta->COD_INFRACCION }}, en
            virtud de la papeleta de infracción N° {{ $papeleta->NRO_PAPELETA }} de
            fecha {{ \Carbon\Carbon::parse($papeleta->FEC_PAPELETA)->format('d/m/Y') }}, de lo cual se
            advierte que,
            entre la fecha de inicio del procedimiento administrativo sancionador
            {{ \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('d/m/Y') }} y la
            notificación de la resolución final de dicho procedimiento {{ \Carbon\Carbon::parse($notificacion_resolucion->FEC_ENTREGA)->format('d/m/Y') }}, ha transcurrido un
            plazo superior a los nueve (09) meses establecidos en el inciso 259.1 del artículo 259° del TUO
            de la Ley N° 27444; por lo que, habría operado la caducidad del citado procedimiento
            administrativo sancionador
        </p>
        <p class="parrafo">
            Que, al haberse verificado el vencimiento del plazo perentorio sin que la autoridad haya
            cumplido con notificar el acto resolutivo conforme a ley, los actos emitidos con posterioridad
            devienen en viciados, incurriéndose en la causal de nulidad prevista en el numeral 1 del
            artículo 10° del T.U.O de la Ley N° 27444, por constituir una vulneración manifiesta al
            ordenamiento jurídico y a las garantías del debido procedimiento administrativo;
        </p>
        <p class="parrafo">
            Que, conforme al numeral 2 del artículo 10 del T.U.O. de la Ley N°27444, son vicios del acto
            administrativo que causan su nulidad de pleno derecho “(...) El defecto o la omisión de alguno
            de sus requisitos de validez, salvo que se presente alguno de los supuestos de conservación del
            acto a que se refiere el artículo 14° (…)”, por lo que, al advertirse la falta de alguno de sus
            elementos esenciales, son susceptibles de ser declarados nulos y por tanto ineficaces; que,
            asimismo, respecto a la nulidad de los actos administrativos, estos pueden ser advertidos por
            parte de los administrados, los mismos que plantean la nulidad de los actos administrativos que
            les conciernen por medio de los recursos administrativos previstos en el Titulo III Capítulo II
            de la acotada Ley; siendo que, la nulidad planteada por medio de un recurso de reconsideración o
            de apelación será conocida y declarada por la autoridad competente para resolverlo; todo ello,
            conforme a lo establecido en el numeral 11.1 y segundo párrafo del numeral 11.2 del artículo 11
            del TUO de la Ley N°27444;
        </p>
        @component('reporte.apelacion.components.resolucion.vistogft_' . $validarorRes)
        @endcomponent
        <p class="parrafo">
            Que, el inciso 213.1 del artículo 213 del TUO de la Ley N° 27444 establece que, en cualquiera de
            los casos enumerados en el artículo 10, puede declararse de oficio la nulidad de los actos
            administrativos, aun cuando hayan quedado firmes, siempre que agravien el interés público o
            lesionen derechos fundamentales, precisando que, la facultad para declarar la nulidad de oficio
            de los actos administrativos prescribe en el plazo de dos (2) años, contados a partir de la
            fecha en que hayan quedado consentidos; siendo que la
            {{ $remito->getNombreResolucion(
                $sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION,
                $papeleta->COD_INFRACCION,
            ) }}
            N°
            {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion
                ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION .
                    $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)
                : ' ' }}
            de fecha
            {{ \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('d/m/Y') }},
            notificada con fecha {{ \Carbon\Carbon::parse($notificacion_resolucion->FEC_ENTREGA)->format('d/m/Y') }} e impugnada con fecha
            {{ $sistema_reclamo->fec_doc_reclamo_formateado }}
            mediante Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }}, dentro del
            plazo de ley, no quedó consentida ni firme; por lo que la autoridad administrativa se encuentra
            con la facultad vigente para declarar su nulidad;
        </p>
        <p class="parrafo">
            Que en tal sentido, corresponde declarar la nulidad de la
            {{ $remito->getNombreResolucion(
                $sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION,
                $papeleta->COD_INFRACCION,
            ) }}
            N°
            {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion
                ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION .
                    $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)
                : ' ' }}
            de fecha
            {{ \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('d/m/Y') }},
            referida a la Papeleta de Infracción de
            Tránsito N° {{ $papeleta->NRO_PAPELETA }} de fecha
            {{ \Carbon\Carbon::parse($papeleta->FEC_PAPELETA)->format('d/m/Y') }} debiendo iniciarse, de
            proceder, un nuevo procedimiento
            administrativo sancionador, conforme a las reglas establecidas en el Reglamento aprobado
            mediante Decreto Supremo N° 004-2020-MTC, y el inciso 4 del artículo 259 del TUO de la Ley
            N°27444; considerando el cómputo de plazos respectivo;
        </p>
        <p class="parrafo">
            Que finalmente, con relación al Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }}
            de vistos, sobre
            recurso impugnativo planteado por {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }},
            contra la
            {{ $remito->getNombreResolucion(
                $sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION,
                $papeleta->COD_INFRACCION,
            ) }}
            N°
            {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion
                ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION .
                    $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)
                : ' ' }};
            carecería de objeto un pronunciamiento al respecto
        </p>
        <p class="parrafo">
            Estando a lo expuesto en la presente y a lo expresado en el Informe
            N°{{ substr('000000' . intval($remito->informe_abg), -6) }}-{{ $anioActual }}-MPC-ODSSTMU/GFT/{{ $remito->sigla_abg }},
            y de conformidad con la Ley del
            Procedimiento Administrativo General - Ley
            N° 27444, la Ley Orgánica de las Municipalidades - Ley N° 27972, y en uso de las atribuciones
            conferidas a la Gerencia de Fiscalización y Transporte mediante Ordenanza Municipal N°
            030-2025/MPC y el Decreto de Alcaldía N° 002-2026-ALC/MPC;
        </p>
        @component('reporte.apelacion.components.resolucion.vistogft_' . $validarorRes)
         @php
            $contador = count($propietarios);
            $contador_inf = count($infractores);
            $var = 0;
            $var_i = 0;
        @endphp
        @endcomponent
        <p class="seccion"><u><strong>SE RESUELVE:</strong></u></p>
        <p class="parrafo"><strong>ARTÍCULO PRIMERO.-</strong> Declarar la <strong>NULIDAD </strong> de la
            <strong>{{ $remito->getNombreResolucion(
                $sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION,
                $papeleta->COD_INFRACCION,
            ) }}
                N°
                {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion
                    ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION .
                        $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)
                    : ' ' }}</strong>
            de fecha
            {{ \Carbon\Carbon::parse($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)->format('d/m/Y') }}
            que sanciona a @if ($contador_inf > 1)
                @foreach ($infractores as $value)
                    @php
                        $var_i++;
                        $slash_i = $var_i == $contador_inf ? '' : '/';
                    @endphp{{ $value->APE_NOM }}{{ $slash_i }}
                @endforeach @else{{ $infractores[0]->APE_NOM }}
            @endif  con relacion a la papeleta de Infracción de Tránsito N°{{ $papeleta->NRO_PAPELETA }} de
            fecha
            {{ \Carbon\Carbon::parse($papeleta->FEC_PAPELETA)->format('d/m/Y') }}, por la infracción de
            código {{ $papeleta->COD_INFRACCION }}
            consecuentemente, <strong>RETROTRAER</strong> el Procedimiento Administrativo Sancionador hasta
            antes de la emisión del acto administrativo materia de nulidad; en mérito a los fundamentos
            fácticos y de derecho expuestos en la parte considerativa de la presente Resolución.
        </p>
        <p class="parrafo"><strong>ARTÍCULO SEGUNDO.-</strong> <strong>CARECE DE OBJETO </strong> interpuesto por
            <strong>
                {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}</strong> mediante
            <strong>Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }}</strong> de
            fecha <strong>{{ $remito->getFechaFormateada($remito->reclamo_procesado->fecha) }}</strong>
            contra la
            <strong>{{ $remito->getNombreResolucion(
                $sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION,
                $papeleta->COD_INFRACCION,
            ) }}
                N°
                {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion
                    ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION .
                        $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION)
                    : ' ' }}</strong>,por
            los fundamentos expuestos en la parte considerativa de la presente Resolución.
        </p>
        <p class="parrafo"><strong>ARTÍCULO TERCERO.- DERIVAR</strong> copia de la presente resolución y los
            actuados administrativos pertinentes, a la Secretaría Técnica del Procedimiento Administrativo
            Disciplinario, a efectos de su evaluación conforme corresponda, para deslindar las
            responsabilidades que hubiere lugar respecto al presente caso.</p>
        <p class="parrafo"><strong>ARTÍCULO CUARTO.-</strong><strong>NOTIFICAR</strong> la presente
            Resolución a <strong>{{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}</strong> con
            domicilio en <strong>{{ $sistema_reclamo->sistema_reclamo_administrado->DIRECCION }}
                {{ $sistema_reclamo->sistema_reclamo_administrado->ubigeo }}</strong>, para su conocimiento y
            acciones correspondientes.</p>
        <p class="parrafo"><strong>ARTÍCULO QUINTO.-</strong>Devolver los actuados a la Subgerencia de
            Procedimiento Sancionador dependiente de la Gerencia de Fiscalización y Transporte para que
            proceda conforme a sus atribuciones y de acuerdo a lo señalado en la presente Resolución.</p>
        @component('reporte.apelacion.components.resolucion.nuevafirma', [
            'firma' => $remito->apelacion_firma->firma,
            'inicial' => $remito->empleado_emisor->inicial,
            'ini_abg' => $remito->sigla_abg,
        ])
        @endcomponent
    </main>
</body>

</html>
