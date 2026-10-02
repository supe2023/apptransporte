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
                La Resolución de Fraccionamiento N° <strong>{{ $sistema_reclamo->sistema_reclamo_papeleta->NRO_DOC_RESPUESTA }}-MPC-GGTU/GTT</strong> de fecha <strong>{{ $sistema_reclamo->sistema_reclamo_papeleta->fec_doc_respuesta_formateado }}</strong>, que autorizó el fraccionamiento de pago de la deuda contenida en la papeleta de infracción N° <strong>{{ $sistema_papeleta->NRO_PAPELETA }}</strong>. de fecha <strong>{{ $sistema_papeleta->fec_papeleta_formateado }}</strong>; levantada durante la conducción del vehículo de placa de rodaje N° <strong>{{ $sistema_papeleta->PLACA }}</strong>,
            </p>
            <p>
                Que, observándose que a la fecha, a pesar del compromiso firmado por el referido obligado, se ha vencido el pago de la cuota N° <strong>{{ $sistema_fraccionamiento_cuota->NRO_CUOTA }}</strong>, sin que se haya hecho efectivo a la fecha,  consecuentemente las cuotas restantes deberán ser canceladas en su integridad, al haberse  producido la PERDIDA DEL FRACCIONAMIENTO.
            </p>
            <p>
                Para tales efectos se procede a realizar la notificación en forma electrónica, asimismo se procederá  a los diligenciamientos de acuerdo a Ley en la Gerencia de Ejecución Coactiva de Transporte.
            </p>
            <p>
                La invitamos a realizar el pago de la papeleta de infracción en cualquier agencia del Banco Scotiabank o cajero express Scotiabank, además puede cancelar la infracción con cualquier tarjeta de crédito o débito vía web en: <a href="pagopapeletascallao.pe" target="_blank">pagopapeletascallao.pe</a>, en ambos caso es necesario indicar el número de papeleta de infracción.
            </p>
            <p>
                Atentamente,
            </p>
            <p>
                <strong>Gerencia de Transporte y Tránsito<br>
                Municipalidad Provincial del Callao</strong>
            </p>
        </div>

    </div>

</body>

</html>