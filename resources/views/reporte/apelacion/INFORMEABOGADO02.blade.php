@extends('reporte.apelacion.layouts.app-informeabogado')
@component('reporte.apelacion.components.informeabogado.nuevoheader', [
    'periodo' => $remito->apelacion_periodo->descripcion,
    'fecha' => $remito->fecha,
])
@endcomponent
@section('content')
    @php
        $anioActual = \Carbon\Carbon::now()->format('Y');
        $nuevoIndicadorInforme =
            \Carbon\Carbon::parse($remito_informe->fecha)->format('Y-m-d') >= '2025-04-01' ? 'A' : '';
    @endphp

    <div style="width:85%;padding-left:7%">
        <center style="padding-top: 10px;font-size:1rem; text-decoration: underline;">
            <strong> INFORME N°
                {{ substr('000000' . intval($remito->informe_abg), -6) }}-{{ $anioActual }}-{{ $remito->sigla_doc }}-{{ $usuario_encargado ? strtoupper($usuario_encargado->sigla) : $remito->sigla_abg }}</strong>
        </center>
        <br>
        <table style="width: 100%;">
            <tr>
                <td style="width: 20%">A</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>{{ $remito->destino->empleado_destino->cargo }}
                        {{ $remito->destino->empleado_destino->nombre_completo }}<br><strong>{{ $remito->destino->dependencia->cargo }}</strong>
                        {{ $remito->destino->empleado_des_id == '00009' ? '(e)' : '' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">DE</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>Abog. {{ $usuario_encargado->nombres }}
                        {{ $usuario_encargado->apellidos }}<br><strong>{{ $usuario_encargado->cargo }}</strong>

                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">ASUNTO</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        Devolución de recurso impugnatorio por papeleta de infracción Cancelada
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">REFERENCIA</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <p>
                        Informe <strong>N°
                            {{ $remito_informe->numero_doc . $nuevoIndicadorInforme }}-{{ $remito->getAniobyFecha($remito_informe->fecha) }}{{ $remito->getSiglasByFecha($remito_informe->fecha) }}</strong><br />
                        {{ $remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION) }}
                        <strong>N°
                            {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : 'S/N' }}</strong><br />
                        Papeleta de Infracción<strong> N° {{ $papeleta->NRO_PAPELETA }}</strong><br />
                        Expediente Administrativo<strong> N° {{ $remito->reclamo_procesado->nro_reclamo }}
                            (Copia)</strong><br>
                        @if (count($remito->expedientes))
                            @foreach ($remito->expedientes as $value)
                                Expediente Administrativo <strong>N°
                                    {{ $value->expediente->sistema_reclamo->NRO_DOC_RECLAMO }} (Copia)</strong> <br>
                            @endforeach
                        @else
                        @endif
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">FECHA</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        Callao, {{ $remito->getFechaFormateada($remito->fecha) }}
                    </span>
                </td>
            </tr>
        </table>
        <hr>

        <p style="font-size:0.9rem;text-align:justify !important;">
            Tengo el agrado de dirigirme a usted, para expresarle mis cordiales saludos y asimismo de acuerdo a lo
            solicitado por su Despacho, remitirle los actuados de la referencia y sus acumulados, adjuntando el proyecto
            de Carta respecto al procedimiento sancionador seguido a
            <strong>{{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}</strong>, contra la
            {{ $remito->getNombreResolucion($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION, $papeleta->COD_INFRACCION) }}
            N° <strong>
                {{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' ' }}</strong>,
            relacionada a la papeleta de infracción
            <strong>N° {{ $papeleta->NRO_PAPELETA }}</strong>, por los fundamentos expresados en la parte considerativa del
            citado proyecto de Carta.
        </p>

        <p style="font-size:0.9rem;text-align:justify">
            En tal virtud, remito el proyecto de Carta correspondiente para su consideración.
        </p>


        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <td width="10%" style="vertical-align: top; text-align: left;">
                    <p style="margin:0px;font-size:13px;margin-bottom:5%">Atentamente,</p>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <p style="margin:0px;font-size:0.6rem;">Archivo</p>
                    <p style="margin:0px;font-size:0.6rem;">
                        {{ $usuario_encargado ? strtoupper($usuario_encargado->sigla) : $remito->sigla_abg }}
                        @if ($remito->sigla_abg == 'rchz' || $remito->sigla_abg == 'nlmp')
                            &nbsp;
                        @else
                            <span style="margin:0px;font-size:0.6rem;">/{{ $remito->sigla_abg }}</span>
                        @endif
                    </p>
                </td>

                <td width="90%" style="text-align: center; vertical-align: middle; height: 100px;">
                    <div style="flex-direction: column; align-items: center; justify-content: center;">
                        <span>---------------------------------------------------</span><br />
                        <span> {{ $usuario_encargado->nombres }} {{ $usuario_encargado->apellidos }} <br />
                            {{ $usuario_encargado->cargo }}
                        </span>

                    </div>
                </td>
            </tr>
        </table>
    </div>
@endsection
