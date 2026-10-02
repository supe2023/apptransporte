<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>

<style>
    footer {
        position: fixed; 
        bottom: -30px; 
        left: 0px; 
        right: 0px;
        height: 50px; 
    }
</style>

<body>
    <div style="width:90%;padding-left:5%;text-align:justify;">
        {{-- <table border="1" style="width: 100%" cellspacing="0">
            <tr style="font-weight: bold;font-size:0.9rem;">
                <td rowspan="3" width="90%">Directiva de Órgano N° &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-2021-GGTU</td>
                <td colspan="2" width="10%" style="text-align: center">
                    Norma de Aprobación
                </td>
            </tr>
            <tr style="font-weight: bold;font-size:0.9rem;">
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            <tr style="font-weight: bold;font-size:0.9rem;">
                <td style="width: 50%">N° de dispositivo</td>
                <td style="width: 50%">Fecha de aprobación</td>
            </tr>
        </table> --}}
        {{-- <center>
            <p style="font-weight:bold;font-style: italic;text-decoration:underline;margin-top:30px;margin-bottom:30px">
                Formato 4: Solicitud de fraccionamiento - GECT
            </p>
        </center>         --}}
        <table style="width: 100%">
            <tr>
                <td width="50%"></td>
                <td width="50%" style="font-weight: bold;font-size:0.8rem;font-style: italic;">
                    <span>
                        <span style="text-decoration:underline">SUMILLA:</span> SOLICITA FRACCIONAMIENTO DE
                        DEUDA EN COBRANZA COACTIVA<br>
                        EXPEDIENTE COACTIVO: {{  $fraccionamiento->nro_expediente }}
                    </span>
                </td>
            </tr>
        </table>
        <br>
        <p style="font-weight:bold;font-style: italic;font-size:0.8rem;">
            SEÑOR ALCALDE DE LA MUNICIPALIDAD PROVINCIAL DEL CALLAO:<br>
            ATT: GERENCIA DE EJECUCION COACTIVA DE TRANSPORTE:
        </p>
        <p style="margin-top:10px;text-align:justify;font-style: italic;font-size:0.9rem;">Yo,
            <strong>{{ $fraccionamiento->solicitante }}</strong>
            identificado con DNI, Carné de extranjería y/o Pasaporte N° <strong>{{ $fraccionamiento->dni }}</strong>,
            Domiciliado en <strong>{{ $fraccionamiento->direccion }}</strong>, autorizando se me notifique al siguiente
            correo electrónico <strong>{{ $fraccionamiento->correo }}</strong>, con teléfono celular N°
            <strong>{{ $fraccionamiento->celular }}</strong>, a Usted con el debido
            respeto digo:
        </p>

        <p style="margin-top:10px;text-align:justify;font-style: italic;font-size:0.9rem;">Que, por intermedio del
            presente solicito se me otorgue <strong>FRACCIONAMIENTO</strong> de la deuda que mantengo con la
            Municipalidad Provincial del
            Callao derivada de la Papeleta de Infracción / Acta de Control N°
            <strong>{{ $fraccionamiento->papeleta }}</strong>,
            de fecha <strong>{{ $fraccionamiento->fecha_papeleta }}</strong>, Levantada durante la circulación del vehículo de
            placa de rodaje N° <strong>{{ $fraccionamiento->placa }}</strong>, que asciende a la suma de S/
            <strong>{{ $fraccionamiento->monto_papeleta }}</strong>, comprometiéndome a cumplir con los pagos según
            cronograma que se señala en el presente, y que en caso incumpla con el pago de una cuota en el plazo
            propuesto, continuará con la ejecución forzosa inmediatamente después de su vencimiento, como se detalla:
        </p>
        <p style="margin-top:10px;text-align:justify;font-style: italic;font-size:0.9rem;font-weight:bold">
            PAPELETA/ACTA DE CONTROL N° {{ $fraccionamiento->palepeta }} DEUDA: S/ {{  number_format($fraccionamiento->monto_papeleta,2) }} N° DE CUOTAS: {{  $fraccionamiento->fraccionamiento_detalle()->count() }} 
        </p>

        <table width="100%" style="color:black;text-align:center;font-style: none" border="1" cellspacing="0"
            cellpadding="0" id="fraccionamiento">
            <tr style="font-weight:bold">
                <td style="width:2%;font-size:0.8rem">N°</td>
                <td style="width:10%;font-size:0.8rem">INSOLUTO</td>
                <td style="width:13%;font-size:0.8rem">INTERES DEL INSOLUTO</td>
                <td style="width:10%;font-size:0.8rem">FACTOR</td>
                <td style="width:15%;font-size:0.8rem">GASTOS ADMINISTRATIVOS</td>
                <td style="width:10%;;font-size:0.8rem">GASTOS DE EMISION</td>
                <td style="width:13%;;font-size:0.8rem">VENCIMIENTO</td>
            </tr>

            @foreach ($fraccionamiento->fraccionamiento_detalle as $datalle)
            <tr style="font-size:0.8rem">
                <td><strong>{{ $datalle->nro_cuota }}</strong></td>
                <td>{{ number_format($datalle->mon_insoluto,2) }}</td>
                <td>{{ number_format($datalle->mon_interes,2) }}</td>
                <td>{{ number_format($datalle->mon_factor,2) }}</td>
                <td>{{ number_format($datalle->mon_ga,2) }}</td>
                <td>{{ number_format($datalle->mon_ge,2) }}</td>
                <td>{{ $datalle->fec_vencimiento_formateado }}</td>
            </tr>
            @endforeach
        </table>

        <p style="font-style: italic;font-size:0.9rem;">
            TOTAL S/. {{ number_format(($fraccionamiento->fraccionamiento_detalle()->sum('mon_total')),2)  }}
        </p>

        <p style="text-align:justify;font-style: italic;font-size:0.9rem;">Acompaño, copia simple del Documento Nacional de identidad, declaro conocer que la cancelación de cada
            cuota a la que me comprometo cancelar, deberá hacerse antes de su vencimiento en el Banco Scotiabank.
        </p>      
        <br>
        <p style="text-align:right;font-style: italic;font-size:0.9rem;">Callao, {{ date('d')}} de {{ $mes }} del {{ date('Y')}}</p>             
        <table style="width:100%;padding-top:90px;font-size:0.9rem;" cellspacing="0">
            <tr>
                <td width="50%" style="text-align:right">
                    <p style="margin:0px;font-weight: bold;font-style: italic">FIRMA:................................</p>
                </td>
                <td width="50%" style="text-align:right">
                    <p style="margin:0px;font-weight: bold;font-style: italic">HUELLA DIGITAL</p>
                </td>
            </tr>
        </table>        
        {{-- <footer>            
            <table border="1" style=width:95%;padding-left:5%;" cellspacing="0">
                <tr style="font-weight: bold;font-size:0.9rem;">
                    <td width="50%">Municipalidad Provincial del Callao </td>                
                    <td rowspan="2" width="50%">Página</td>
                </tr>
                <tr style="font-weight: bold;font-size:0.9rem;">
                    <td width="50%">Órgano: Gerencia General de Transporte Urbano</td>                
                </tr>                      
            </table>            
        </footer>       --}}
    </div>    

</body>

</html>