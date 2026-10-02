<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cargo de Notificación {{ $nro_orden }}</title>
</head>
<style>
    * { box-sizing: border-box; }
    body { font-family: helvetica, sans-serif; font-size: 0.75rem; margin: 0; padding: 0; }

    .page-break { page-break-after: always; }

    .cargo-wrapper {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #000;
        margin-bottom: 5px;
    }

    .header-title {
        text-align: center;
        font-size: 0.9rem;
        font-weight: bold;
        border-bottom: 2px solid #000;
        padding-bottom: 4px;
        margin-bottom: 6px;
    }

    .section-title {
        font-weight: bold;
        font-size: 0.72rem;
        background: #ddd;
        padding: 2px 5px;
        margin: 6px 0 3px 0;
    }

    table.data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.72rem;
    }
    table.data-table td {
        padding: 2px 4px;
        vertical-align: top;
    }
    table.data-table td.label {
        font-weight: bold;
        width: 28%;
        white-space: nowrap;
    }

    .barcode-section {
        text-align: center;
        margin: 8px 0 4px 0;
    }
    .barcode-section img {
        height: 50px;
    }
    .barcode-text {
        font-size: 0.65rem;
        letter-spacing: 2px;
        margin-top: 2px;
    }

    .firma-section {
        margin-top: 20px;
    }
    .firma-section table {
        width: 100%;
    }
    .firma-section td {
        text-align: center;
        font-size: 0.7rem;
        vertical-align: bottom;
        padding-top: 20px;
    }
    .firma-line {
        border-top: 1px solid #000;
        width: 80%;
        margin: 0 auto;
        padding-top: 3px;
    }

    .info-orden {
        font-size: 0.7rem;
        text-align: right;
        color: #444;
        margin-bottom: 4px;
    }
</style>
<body>

@php
    $totalDocumentos = count($documentos);
    $i = 0;
@endphp

@foreach($documentos as $doc)
@php $i++; @endphp

<div class="cargo-wrapper">

    <div class="info-orden">
        Orden N° <strong>{{ $doc->NRO_ORDEN }}</strong> &nbsp;|&nbsp;
        Fecha: <strong>{{ $fecha }}</strong> &nbsp;|&nbsp;
        Doc. {{ $i }} de {{ $totalDocumentos }}
    </div>

    <div class="header-title">CARGO DE NOTIFICACIÓN</div>

    {{-- Código de Barras --}}
    @if(isset($barcodes[$doc->CODIGO_BARRA]))
    <div class="barcode-section">
        <img src="data:image/png;base64,{{ $barcodes[$doc->CODIGO_BARRA] }}" alt="{{ $doc->CODIGO_BARRA }}">
        <div class="barcode-text">{{ $doc->CODIGO_BARRA }}</div>
    </div>
    @endif

    {{-- Datos del Notificado --}}
    <div class="section-title">I. DATOS DEL NOTIFICADO</div>
    <table class="data-table">
        <tr>
            <td class="label">Apellidos y Nombres</td>
            <td>: {{ $doc->APE_NOM }}</td>
        </tr>
        <tr>
            <td class="label">N° Documento</td>
            <td>: {{ $doc->NRO_DOCUMENTO }}</td>
        </tr>
        <tr>
            <td class="label">Dirección</td>
            <td>: {{ $doc->DIRECCION }}</td>
        </tr>
        <tr>
            <td class="label">Distrito</td>
            <td>: {{ $doc->DISTRITO_TRANS }}</td>
        </tr>
    </table>

    {{-- Datos del Documento --}}
    <div class="section-title">II. DOCUMENTO A NOTIFICAR</div>
    <table class="data-table">
        <tr>
            <td class="label">N° Papeleta</td>
            <td>: {{ $doc->ID_PAPELETA }}</td>
        </tr>
        <tr>
            <td class="label">N° Correlato</td>
            <td>: {{ $doc->NRO_CORRELATO }}</td>
        </tr>
    </table>

    {{-- Firmas --}}
    <div class="firma-section">
        <table>
            <tr>
                <td style="width:50%;">
                    <div class="firma-line">Firma del Notificador</div>
                </td>
                <td style="width:50%;">
                    <div class="firma-line">Firma / Huella del Notificado</div>
                </td>
            </tr>
            <tr>
                <td style="text-align:center; font-size:0.65rem; padding-top:3px;">Fecha: _____ / _____ / _____</td>
                <td style="text-align:center; font-size:0.65rem; padding-top:3px;">Hora: _____ : _____</td>
            </tr>
        </table>
    </div>

</div>

@if($i < $totalDocumentos)
<div class="page-break"></div>
@endif

@endforeach

</body>
</html>
