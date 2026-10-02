<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>

<style>
    p {
        font-family: Arial;
    }
</style>

<body>
    <div style="width:100%">
        <div>
            <p>                
                Estimado Sr. <strong>{{ $fraccionamiento->solicitante }}</strong>, el presente se le envía con el fin de recordarle que el próximo  <strong>{{ \Carbon\Carbon::parse($cuota->FEC_VENCIMIENTO)->format('d') }} de  {{ $mes }} del  {{ \Carbon\Carbon::parse($cuota->FEC_VENCIMIENTO)->format('Y') }}</strong> vence la cuota N°  <strong>{{ $cuota->NRO_CUOTA }}</strong> , por el monto de <strong>{{ number_format($cuota->MON_TOTAL,2) }}</strong>  soles, producto del fraccionamiento de la deuda contenida en la papeleta de infraccion N° <strong>{{ $fraccionamiento->papeleta }}</strong>, de fecha <strong>{{ $fraccionamiento->fecha_papeleta_formateado }}</strong>. Le rogamos realizar el pago antes de esa fecha para que evite inconvenientes y/o la pérdida de su fraccionamiento.
            </p>
            <p>
                Atentamente,
            </p>
            <p>
                <strong>Gerencia de Ejecución Coactiva de Transporte<br>
                Municipalidad Provincial del Callao</strong>
            </p>
        </div>

    </div>

</body>

</html>