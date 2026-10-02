<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>

<style>
    body {
        border: 0px;
        padding: 0px;
    }

    p {
        font-family: helvetica;
    }

    .text {
        font-size: 0.9rem;
    }
    footer {
        position: fixed;
        bottom: -10px;
        left: 0px;
        right: 0px;
        height: 50px;
        color: black;
        text-align: center;
        font-size:0.7rem;
    }
    span{
        font-family: helvetica;
    }
    td{
        font-family: helvetica;
    }

    .negrita{
        font-weight: bold;
    }

    .page-break {
        page-break-after: always;
    }
</style>

@php
    /* Extraer las dos imágenes base64 embebidas en CARGO.blade.php */
    $cargoFile = file_get_contents(resource_path('views/reporte/apelacion/CARGO.blade.php'));

    /* Logo institucional (PNG) */
    preg_match('/src="(data:image\/png;base64,[^"]+)"/', $cargoFile, $logoMatch);
    $logoSrc = $logoMatch[1] ?? '';

    /* Imagen de firma/sello (JPEG) */
    preg_match('/src="(data:image\/jpeg;base64,[^"]+)"/', $cargoFile, $firmaMatch);
    $firmaSrc = $firmaMatch[1] ?? '';

    unset($cargoFile);
@endphp

<body>

@foreach ($cargos as $cargo)
    @php
        $remito                   = $cargo['remito'];
        $sistema_reclamo          = $cargo['sistema_reclamo'];
        $papeleta                 = $cargo['papeleta'];
        $doc                      = $cargo['doc'];

        $barcodeGen = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $barcodeBase64 = !empty($doc->CODIGO_BARRA)
            ? base64_encode($barcodeGen->getBarcode($doc->CODIGO_BARRA, $barcodeGen::TYPE_CODE_128))
            : null;

        $fecha = \Carbon\Carbon::parse($remito->fecha)->format('Y-m-d');
        $nomGerencia = ($fecha < '2023-02-06')
            ? 'Gerencia General de Transporte Urbano'
            : 'Gerencia de Transporte y Movilidad Urbana';

        if ($remito->tipo_documento_id == '006' || $remito->tipo_documento_id == '008') {
            $nomDocumento = 'Carta';
        } elseif ($remito->tipo_documento_id == '007') {
            $nomDocumento = 'Memorando';
        } else {
            $nomDocumento = 'Resolución Gerencial';
        }
    @endphp

    <table border="0" cellpadding="0" cellspacing="0" style="width:100%; margin-top:-2%;">
        <tr>
            <td style="vertical-align:middle;">
                <table border="0" cellpadding="0" cellspacing="0" style="line-height:1;">
                    <tr>
                        <td rowspan="3" style="padding-right:4px;"><img style="height:50px;" src="{{ $logoSrc }}"></td>
                        <td style="padding-bottom:0px;"><span style="font-family:Helvetica,Arial,sans-serif; font-size:12px;">&nbsp; Municipalidad Provincial del Callao</span></td>
                    </tr>
                    <tr>
                        <td><span style="font-family:Helvetica,Arial,sans-serif; font-size:12px;">&nbsp; Gerencia de Fiscalización y Transporte</span></td>
                    </tr>
                </table>
            </td>
            @if($barcodeBase64)
            <td style="width:200px; text-align:center; vertical-align:top;">
                <img style="width:250px; height:40px;" src="data:image/png;base64,{{ $barcodeBase64 }}" alt="{{ $doc->CODIGO_BARRA }}">
                <br><span style="font-size:1rem; margin-top: 5px; font-family:helvetica; letter-spacing:1px; font-weight:bold;">{{ $doc->CODIGO_BARRA }}</span>
            </td>
            @endif
        </tr>
    </table>

    <div style="width:100%;">
        <span style="font-size: 1.0rem;font-weight:bold;"><u style="padding-left:8px;">CARGO DE NOTIFICACIÓN</u></span>
        <table style="width: 100%;font-size:0.7rem;margin-top:10px" cellspacing="0">
            <tr>
                <td class="negrita" style="width: 10%;padding-left:8px;">DESTINATARIO</td>
                <td class="negrita" style="width: 5%">:</td>
                <td class="negrita" style="width: 85%;">
                    <span>{{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="negrita" style="width: 10%;padding-left:8px;">DIRECCIÓN</td>
                <td class="negrita" style="width: 5%">:</td>
                <td class="negrita" style="width: 85%;">
                    <span>{{ $sistema_reclamo->sistema_reclamo_administrado->DIRECCION }}
                    </span>
                </td>
            </tr>
            <tr>
                <td class="negrita" style="width: 10%;padding-left:8px;">DISTRITO</td>
                <td class="negrita" style="width: 5%">:</td>
                <td class="negrita" style="width: 85%;">
                    <span>
                        {{ $sistema_reclamo->sistema_reclamo_administrado->ubigeo }}
                    </span>
                </td>
            </tr>
        </table>

        <span class="negrita" style="font-size: 0.759rem;padding-left:8px;">I. DOCUMENTO</span>
        <table style="width: 100%;font-size:0.7rem; padding-left:10px;" cellspacing="0" border="1">
            <tr>
                <td style="width: 100%;font-size:0.7rem; padding: 5px;">
                    {{ $nomDocumento }} N°{{ $remito->numero_doc }}-{{ $remito->periodo }}-{{ $remito->sigla_doc }}  de fecha {{ \Carbon\Carbon::parse($remito->fecha)->format('d/m/Y') }}.<br>
                    Ref: @component('reporte.apelacion.components.resolucion.expedientecargo',['sistema_reclamo'=>$sistema_reclamo,'remito'=>$remito]) @endcomponent <br>Placa N° {{ $papeleta->PLACA }}    Papeleta N° {{ $papeleta->NRO_PAPELETA }}
                </td>
            </tr>
        </table>
        {{-- <span style="font-size: 0.8rem">II. ENTREGADO A:</span> --}}
        <table style="width: 100%;" cellspacing="0">
            <tr>
                <td style="width: 100%;margin-top:10px;">
                    <img width="710" src="{{ $firmaSrc }}">
                </td>
            </tr>
        </table>

    </div>

    @if (!$loop->last)
        <div class="page-break"></div>
    @endif

@endforeach

</body>

</html>
