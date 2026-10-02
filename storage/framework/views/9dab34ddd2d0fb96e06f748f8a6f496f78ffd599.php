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
        
        
        <table style="width: 100%">
            <tr>
                <td width="50%"></td>
                <td width="50%" style="font-weight: bold;font-size:0.8rem;font-style: italic;">
                    <span>
                        <span style="text-decoration:underline">SUMILLA:</span> SOLICITA FRACCIONAMIENTO DE
                        DEUDA EN COBRANZA COACTIVA<br>
                        EXPEDIENTE COACTIVO: <?php echo e($fraccionamiento->nro_expediente); ?>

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
            <strong><?php echo e($fraccionamiento->solicitante); ?></strong>
            identificado con DNI, Carné de extranjería y/o Pasaporte N° <strong><?php echo e($fraccionamiento->dni); ?></strong>,
            Domiciliado en <strong><?php echo e($fraccionamiento->direccion); ?></strong>, autorizando se me notifique al siguiente
            correo electrónico <strong><?php echo e($fraccionamiento->correo); ?></strong>, con teléfono celular N°
            <strong><?php echo e($fraccionamiento->celular); ?></strong>, a Usted con el debido
            respeto digo:
        </p>

        <p style="margin-top:10px;text-align:justify;font-style: italic;font-size:0.9rem;">Que, por intermedio del
            presente solicito se me otorgue <strong>FRACCIONAMIENTO</strong> de la deuda que mantengo con la
            Municipalidad Provincial del
            Callao derivada de la Papeleta de Infracción / Acta de Control N°
            <strong><?php echo e($fraccionamiento->papeleta); ?></strong>,
            de fecha <strong><?php echo e($fraccionamiento->fecha_papeleta_formateado); ?></strong>, Levantada durante la circulación del vehículo de
            placa de rodaje N° <strong><?php echo e($fraccionamiento->placa); ?></strong>, que asciende a la suma de S/. <strong><?php echo e(number_format($fraccionamiento->monto_papeleta,2)); ?></strong>, comprometiéndome a cumplir con los pagos según
            cronograma que se señala en el presente, y que en caso incumpla con el pago de una cuota en el plazo
            propuesto, continuará con la ejecución forzosa inmediatamente después de su vencimiento, como se detalla:
        </p>
        <p style="margin-top:10px;text-align:justify;font-style: italic;font-size:0.9rem;font-weight:bold">
            PAPELETA/ACTA DE CONTROL N° <?php echo e($fraccionamiento->papeleta); ?> DEUDA: S/. <?php echo e(number_format(($fraccionamiento->fraccionamiento_detalle()->sum('mon_total')),2)); ?> N° DE CUOTAS: <?php echo e($fraccionamiento->fraccionamiento_detalle()->count()); ?> 
        </p>

        <table width="100%" style="color:black;text-align:center;font-style: none" border="1" cellspacing="0"
            cellpadding="0" id="fraccionamiento">
            <tr style="font-weight:bold">
                <td style="width:2%;font-size:0.8rem">N°</td>
                <td style="width:10%;font-size:0.8rem">INSOLUTO</td>
                <td style="width:13%;font-size:0.8rem">INTERES DEL INSOLUTO</td>
                <td style="width:10%;font-size:0.8rem">FACTOR</td>
                <td style="width:10%;font-size:0.8rem">COSTAS</td>
                <td style="width:15%;font-size:0.8rem">GASTOS ADMINISTRATIVOS</td>
                <td style="width:10%;;font-size:0.8rem">GASTOS DE EMISION</td>            
                
            </tr>

            <?php $__currentLoopData = $fraccionamiento->fraccionamiento_detalle; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $datalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr style="font-size:0.8rem">
                <td><strong><?php echo e($datalle->nro_cuota); ?></strong></td>
                <td><?php echo e(number_format($datalle->amortizacion,2)); ?></td>
                <td><?php echo e(number_format($datalle->mon_interes,2)); ?></td>
                <td><?php echo e(number_format($datalle->mon_factor,2)); ?></td>
                <td><?php echo e(number_format($datalle->mon_costas,2)); ?></td>
                <td><?php echo e(number_format($datalle->mon_ga,2)); ?></td>
                <td><?php echo e(number_format($datalle->mon_ge,2)); ?></td>
                
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>

        <p style="font-style: italic;font-size:0.9rem;">
            TOTAL S/. <?php echo e(number_format(($fraccionamiento->fraccionamiento_detalle()->sum('mon_total')),2)); ?>

        </p>

        <p style="text-align:justify;font-style: italic;font-size:0.9rem;">Acompaño, copia simple del Documento Nacional de identidad, <?php if($fraccionamiento->tipo_persona->key=='003'): ?>Carta poder simple, <?php endif; ?> declaro conocer que la cancelación de cada
            cuota a la que me comprometo cancelar, deberá hacerse antes de su vencimiento en el Banco Scotiabank.
        </p>      
        <br>
        <p style="text-align:right;font-style: italic;font-size:0.9rem;">Callao, <?php echo e(date('d')); ?> de <?php echo e($mes); ?> del <?php echo e(date('Y')); ?></p>             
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
        
    </div>    

</body>

</html><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/fraccionamiento/fraccionamiento-dj-coactivo.blade.php ENDPATH**/ ?>