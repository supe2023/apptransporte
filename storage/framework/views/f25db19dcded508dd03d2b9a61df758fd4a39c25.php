<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>

<style>

</style>

<body>           
        <div style="width:90%;padding-left:5%;text-align:justify;font-style: italic;font-size:0.8rem">
            <br>
            <br>
            <p style="float:right;font-weight:bold;font-style: italic">
                        SUMILLA: SOLICITA FRACCIONAMIENTO
            </p>
            <br>
            <br>
            <br>
            <p style="font-weight:bold;font-style: italic">SEÑOR ALCALDE DE LA MUNICIPALIDAD PROVINCIAL DEL CALLAO:</p>
            <p style="font-weight:bold;font-style: italic">ATT: GERENCIA DE TRANSPORTE Y TRÁNSITO:</p>
            <p style="margin-top:10px;text-align:justify">Yo, <strong><?php echo e($fraccionamiento->solicitante); ?></strong> identificado con DNI, Carné de extranjeria y/o Pasaporte N° <strong><?php echo e($fraccionamiento->dni); ?></strong>, domiciliado en <strong><?php echo e($fraccionamiento->direccion); ?></strong>, en mi calidad de <span style="text-transform: uppercase;font-weight:bold"><?php echo e($fraccionamiento->tipo_persona->descripcion); ?>,</span> me presento y solicito se me otorgue <strong>FRACCIONAMIENTO</strong> de la deuda que tengo con la Municipalidad Provincial del Callao derivada de la papeleta de infracción N° <strong><?php echo e($fraccionamiento->papeleta); ?></strong>, de fecha <strong><?php echo e($fraccionamiento->fecha_papeleta_formateado); ?></strong>, impuesta al vehículo de placa de rodaje N° <strong><?php echo e($fraccionamiento->placa); ?></strong> </p>
            
                        
            <table width="75%"  style="padding-left:25%;color:black;text-align:center;font-style: none" border="1" cellspacing="0" cellpadding="0" id="fraccionamiento">
                <tr style="font-weight:bold">
                    <td style="width:10px;font-size:0.8rem">PLACA</td>
                    <td style="width:10px;font-size:0.8rem">PAPELETA</td>                    
                    <td style="width:10px;font-size:0.8rem">MONTO</td>   
                    <td style="width:10px;font-size:0.8rem">CUOTAS</td>              
                </tr>
                <tr>
                    <td><?php echo e($fraccionamiento->placa); ?></td>
                    <td><?php echo e($fraccionamiento->papeleta); ?></td>                   
                    <td><?php echo e($fraccionamiento->monto_papeleta); ?></td>
                    <td><?php echo e($fraccionamiento->fraccionamiento_detalle->count()); ?></td>
                </tr>
                
            </table>                                   
            <p>He tomado conocimiento que, en caso incumpla con el pago de una cuota en el plazo establecido, se continuará con la ejecución forzosa inmediatamente después de su vencimiento.</p>
            <p>
                Asimismo, en caso de haber presentado un recurso administrativo, reconozco y <strong><span style="font-style: italic"> DESISTO</span></strong> de los recursos impugnatorios, en contra de la Resolución de Sanción de la infracción impuesta.
            </p>
            <p>
                Además, de otorgarme el Fraccionamiento de la deuda, solicito dar por atendido cualquier expediente administrativo presentado anteriormente con vinculación a la papeleta fraccionada, considerándose la presente, como el desistimiento del descargo o recurso administrativo pendiente de trámite ante la Municipalidad Provincial del Callao, con cargo de recepción presentado a la fecha de solicitud del fraccionamiento.
            </p>  
            <p>
                Adjunto, copia simple del Documento de Identidad Nacional y declaro conocer que debo realizar el pago de cada cuota en forma mensual a la que me comprometo, el cual deberá hacerse antes de su vencimiento.
            </p>
            <p>
                Autorizo y declaro expresamente que se me notifique en forma virtual al siguiente correo electrónico <strong><?php echo e($fraccionamiento->correo); ?></strong>, y/o cualquier comunicación al teléfono celular N° <strong><?php echo e($fraccionamiento->celular); ?></strong>
            </p>
            <br>
            <p style="text-align:right">Callao, <?php echo e(date('d')); ?>  de <?php echo e($mes); ?> del  <?php echo e(date('Y')); ?></p>
            <br>            
            <p style="margin:0px">Adjunto : Copia DNI   <?php if($fraccionamiento->tipo_persona->key=='003'): ?><br>Carta poder simple <?php endif; ?></p>                        

            <table style="width:100%;padding-top:100px;font-size: 1rem" cellspacing="0">
                <tr>
                    <td width="50%" style="text-align:right">                                                
                        <p style="margin:0px;">FIRMA................................</p>                                              
                    </td> 
                    <td width="50%" style="text-align:right">                            
                        <p style="margin:0px;">HUELLA DIGITAL</p>                                                       
                    </td>                   
                </tr>                                              
            </table>

        </div>    

</body>

</html><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/fraccionamiento/fraccionamiento-dj.blade.php ENDPATH**/ ?>