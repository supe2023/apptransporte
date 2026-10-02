@extends('reporte.apelacion.layouts.app-informe')
@component('reporte.apelacion.components.informe.nuevoheader', [
    'periodo' => $remito->apelacion_periodo->descripcion,
    'fecha' => $remito->fecha,
])
@endcomponent
@section('content')
    @php
        $exp_copia = $remito->exp_copia == 'ORIGINAL' ? '(original)' : '(con copia)';
        $validarorROF = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d') >= '2025-12-15' ? 1 : 0;

        // Artículos que cambiaron a partir del 04/05/2026
        $fechaDoc = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d');
        $art_elevacion = $fechaDoc >= '2026-05-04' ? '209°' : '220°'; // Elevación del recurso de apelación 0
        $art_elevacion_uno = $fechaDoc >= '2026-05-04' ? '113°' : '124°'; // Elevación del recurso de apelación 1
        $art_elevacion_dos = $fechaDoc >= '2026-05-04' ? '211°' : '221°'; // Elevación del recurso de apelación 2
        $art_elevacion_tres = $fechaDoc >= '2026-05-04' ? '149°' : '160°'; // Elevación del recurso de apelación 3
        $art_elevacion_cuatro = $fechaDoc >= '2026-05-04' ? ' de la ' : ' del T.U.O.de la Ley N° 27444 - '; // Elevación del recurso de apelación 4
        $decretoSupremo =
            $fechaDoc >= '2026-05-04'
                ? 'D.S. N° 006-2026-JUS de fecha 30.04.2026'
                : 'D.S. N° 004-2019-JUS de fecha 25.01.2019'; // Elevación del recurso de apelación 3

    @endphp

    <div style="width:90%;padding-left:5%">

        <center style="padding-top: 10px;font-size:1rem;font-family: 'helvetica'; text-decoration:underline ">
            <strong>{{ $remito->tipo_documento->descripcion }} N°
                {{ $remito->numero_doc }}A-{{ $remito->periodo }}{{ $remito->getSiglasByFecha($remito->fecha) }}</strong>
        </center>
        <br>
        <table style="width: 100%;font-family: 'helvetica'; font-size:14px">
            <tr>
                <td class="general" style="width: 20%">A</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span><b>{{ $remito->destino->empleado_destino->cargo }}
                            {{ $remito->destino->empleado_destino->nombre_completo }}</b><br>{{ $remito->destino->dependencia->cargo }}
                        {{ $remito->destino->empleado_des_id == '00009' ? '(e)' : '' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="general" style="width: 20%">DE</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <span><b>{{ $remito->empleado_emisor->cargo }}
                            {{ $remito->empleado_emisor->nombre_completo }}</b><br>{{ $remito->dependencia->cargo }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="general" style="width: 20%">ASUNTO</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <span style="text-transform: uppercase; font-weight:700">
                        {{ $remito->asunto }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="general" style="width: 20%">REFERENCIA</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <p style="text-transform: uppercase; font-weight:700; font-family: 'helvetica'">
                        Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }} <span
                            style="text-transform: lowercase !important">{{ $exp_copia }}</span><br>
                        <span
                            style="text-indent: 20px;">&#8226;&emsp;{{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}
                        </span>
                    </p>
                </td>
            </tr>
            <tr>
                <td class="general" style="width: 20%">FECHA</td>
                <td class="general" style="width: 5%">:</td>
                <td style="width: 75%;padding: 5px;">
                    <span>
                        Callao, {{ $remito->getFechaFormateada($remito->fecha) }}
                    </span>
                </td>
            </tr>
        </table>
        <hr>
        <p style="font-size:13px;text-align:justify">
            Tengo a bien dirigirme a Usted, en aplicación de lo dispuesto en el artículo {{ $art_elevacion }}
            {{ $art_elevacion_cuatro }}
            Ley del Procedimiento Administrativo General y, estando a lo dispuesto en el numeral 3) del artículo 86° del
            {{ $decretoSupremo }} - TUO de la Ley N° 27444, que establece: <strong>“Encauzar de oficio el
                procedimiento,
                cuando advierta cualquier error u omisión de los administrados, sin perjuicio de la actuación que les
                corresponda a ellos”</strong>, se procede a <strong>elevar</strong> el Recurso de Apelación interpuesto
            contra la <strong>Resolución Subgerencial de
                Sanción N°
                {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : '        ' }}</strong>,
            acompañando para ello los actuados que dieron origen a la
            expedición de la misma.
        </p>

        <p style="font-size:12.8px;text-align:justify;">
            En ese contexto, se acompaña al presente informe, los siguientes documentos:
        </p>

        <p class="general" style="font-size:13px;text-align:justify; text-indent:23%">
            Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }} {{ $exp_copia }}
        </p>

        <p style="font-size:13px;text-align:justify">
            Cabe señalar, que habiendo revisado el referido <strong>Expediente Administrativo N°
                {{ $remito->reclamo_procesado->nro_reclamo }}, solo
                corresponde elevar los actuados en relación a la Papeleta de Infracción N°
                {{ $papeleta->NRO_PAPELETA }}</strong>, en razón de cumplir con
            los requisitos para ser elevada al superior jerárquico.
        </p>


        @if ($validarorROF == 0)
            <p style="font-size:13px;text-align:justify">
                Cabe mencionar, el referido recurso reúne los requisitos establecidos en los artículos
                {{ $art_elevacion_uno }} y {{ $art_elevacion_dos }} {{ $art_elevacion_cuatro }} Ley del Procedimiento Administrativo General, aprobado mediante {{ $decretoSupremo }};
                motivo por el cual, se derivan todos los antecedentes a su Despacho, por ser la instancia
                competente
                para resolver el presente recurso impugnatorio, en conformidad a lo dispuesto en el artículo 138° inciso y)
                del
                Reglamento de Organización y Funciones - ROF de la Municipalidad Provincial del Callao, aprobado mediante
                Ordenanza Municipal N° {{ $remito->getOrdenanzaMunicipalByFecha($remito->fecha) }}, así como también en
                atención a las funciones
                establecidas en el artículo 21° literal o) y artículo 24° literal l) del Manual de Operaciones del Órgano
                Desconcentrado del Sistema de Servicios de Tránsito, Transporte y Movilidad Urbana de la Municipalidad
                Provincial del Callao, aprobado por Decreto de Alcaldía N°
                {{ $remito->getDecretoAlcaldiaByFecha($remito->fecha) }}.
            </p>
        @else
            <p style="font-size:13px;text-align:justify">
                Cabe mencionar, el referido recurso administrativo, reúne los requisitos establecidos en los artículos
                {{ $art_elevacion_uno }} y {{ $art_elevacion_dos }} {{ $art_elevacion_cuatro }} Ley del Procedimiento
                Administrativo General, aprobado mediante {{ $decretoSupremo }}; motivo por el cual, se elevan todos los
                antecedentes a su despacho, por
                ser la instancia competente para resolver el presente recurso impugnatorio, en conformidad a lo dispuesto en
                el artículo 149° del Reglamento de Organización y Funciones - ROF de la Municipalidad Provincial del Callao,
                aprobado mediante Ordenanza Municipal N° {{ $remito->getOrdenanzaMunicipalByFecha($remito->fecha) }}, así
                como también en atención a
                las funciones establecidas en el artículo 21° literal o) y artículo 24° literal l) del Manual de Operaciones
                del Órgano Desconcentrado del Sistema de Servicios de Tránsito, Transporte y Movilidad Urbana de la
                Municipalidad Provincial del Callao, aprobado por Decreto del Alcaldía N°
                {{ $remito->getDecretoAlcaldiaByFecha($remito->fecha) }}.
            </p>
        @endif


        @if (\Carbon\Carbon::parse($remito->reclamo_procesado->fecha)->format('Y-m-d') <= '2023-12-31')
            <p style="font-size:13px;text-align:justify">
                Cabe mencionar que la Área Legal de la Subgerencia de Procedimiento Sancionador, cuenta con una elevada
                carga de
                expedientes administrativos, los cuales están siendo derivados por la “bandeja de apelaciones”, mediante la
                incorporación de dicha bandeja podemos elevar de manera acelerada los recursos impugnatorios de los
                administrados.
            </p>
        @endif
        <p style="font-size:13px;text-align:justify">
            Finalmente, estando a las consultas en los sistemas respectivos y coordinaciones realizadas se precisa lo
            siguiente:
        </p>
        <p class="general" style="font-size:13px;text-align:justify">
            Estado de la Papeleta&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: PENDIENTE<br>
            Proceso Administrativo sancionador&nbsp;: VIGENTE
        </p>
        @component('reporte.apelacion.components.informe.nuevafirma', [
            'firma' => $remito->apelacion_firma->firma,
            'inicial' => $remito->empleado_emisor->inicial,
            'sigla_abg' => $remito->sigla_abg,
        ])
        @endcomponent
    </div>
@endsection
