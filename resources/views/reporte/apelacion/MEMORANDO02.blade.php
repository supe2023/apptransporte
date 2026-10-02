@extends('reporte.apelacion.layouts.app-memorandum')
@component('reporte.apelacion.components.memorandum.nuevoheader', [
    'periodo' => $remito->apelacion_periodo->descripcion,
    'fecha' => $remito->fecha,
])
@endcomponent

@section('content')
    <div style="width:80%;padding-left:10%">

        <center style="padding-top: 10px;font-size:1rem;">
            <strong><u>{{ $remito->tipo_documento->descripcion }} N° @if ($remito->numero_doc != null || $remito->numero_doc != '')
                        {{ $remito->numero_doc }}
                    @else
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    @endif-{{ $remito->periodo }}-{{ $remito->sigla_doc }}</u></strong>
        </center>
        <br>
        <table style="width: 100%;">
            <tr>
                <td style="width: 20%"><strong>A</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 10px;">
                    <span><strong>{{ $remito->destino->empleado_destino->cargo }}
                        {{ $remito->destino->empleado_destino->nombre_completo }}</strong><br>{{ $remito->destino->dependencia->cargo }}
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%"><strong>DE</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 10px;">
                    <span><strong>{{ $remito->empleado_emisor->cargo }}
                        {{ $remito->empleado_emisor->nombre_completo }}<br></strong>{{ $remito->dependencia->cargo }}
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%"><strong>ASUNTO</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        Devolución de recurso impugnatorio por papeleta de infracción cancelada
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%"><strong>REF</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 10px;">
                    <p>
                        a) Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }}<br>
                        b) Papeleta de Infracción N°{{ $papeleta->NRO_PAPELETA }}<br>
                        c) Informe N° {{ $remito->observacion }} -MPC-ODSSTTMU-GG-GFT-SGPS
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 20%"><strong>FECHA</strong></td>
                <td style="width: 5%"><strong>:</strong></td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        Callao, {{ $remito->getFechaFormateada($remito->fecha) }}
                    </span>
                </td>
            </tr>
        </table>
        <hr>
        <p style="font-size:13px;text-align:justify">
            Tengo el agrado de dirigirme a usted, para expresarle mis saludos cordiales y asimismo manifestarle con relación
            a los documentos de la referencia, sobre recurso impugnatorio planteado por <strong>{{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}</strong>, con relación a
            la <strong>Resolución Gerencial de Sanción N°{{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION . $remito->getSiglasByFecha($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' ' }}</strong></strong> de fecha <strong>{{ $sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion ? $remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION) : ' ' }}</strong>, referida a
            la Papeleta de Infracción de Tránsito <strong>N°{{ $papeleta->NRO_PAPELETA }}</strong> de fecha <strong>{{$remito->getFechaFormateada($papeleta->FEC_PAPELETA)}}</strong>.
        </p>

        <p style="font-size:13px;text-align:justify">
            Que, sobre el particular, de la revisión en el sistema informático de consulta de papeletas de tránsito de la
            comuna edil, se visualiza que la citada Papeleta de Infracción de Tránsito <strong>N°{{ $papeleta->NRO_PAPELETA }}</strong>, ha sido cancelada por el
            administrado con la suma total de S/ {{ ($pagos) ? $pagos['MONTO'] : '' }} ({{ ($pagos) ? $pagos['MONTO_LETRAS'] : '' }})  , mediante recibo de pago N° {{ ($pagos) ? $pagos['NRO_RECIBOS'] : '' }},
            de fecha {{ ($pagos) ? $pagos['FEC_RECIBOS'] : '' }}, según se puede observar del reporte adjuntado al presente; reconociendo así,
            la infracción contenida y la sanción impuesta por la comisión de dicha infracción, conforme a lo dispuesto en el
            artículo 336 del TUO del Reglamento Nacional de Tránsito; por lo que, en consecuencia CARECE DE OBJETO
            pronunciamiento de este Despacho al respecto.
        </p>

        <p style="font-size:13px;text-align:justify">
            En tal sentido, se remite los actuados y sus acumulados, para la continuación del procedimiento que corresponda.
        </p>

        <br>

        @component('reporte.apelacion.components.memorandum.nuevafirma', [
            'firma' => $remito->apelacion_firma->firma,
            'inicial' => $remito->empleado_emisor->inicial,
            'sigla_abg' => $remito->sigla_abg,
        ])
        @endcomponent


    </div>
@endsection
