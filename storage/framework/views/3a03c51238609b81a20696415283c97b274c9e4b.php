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
                Estimado Sr. <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>, se procede a atender la solicitud presentada con Exp. Adm. <strong><?php echo e($sistema_reclamo->NRO_DOC_RECLAMO); ?></strong>
            </p>
            <p>
                Su solicitud ha sido aprobada, fraccionada en (<strong><?php echo e($sistema_fraccionamiento->sistema_fraccionamiento_cuota->count()); ?></strong>) cuotas, por favor realizar el pago de la cuota N° 01 : <strong><?php echo e(number_format($sistema_fraccionamiento->sistema_fraccionamiento_cuota()->first()->MON_TOTAL,2)); ?></strong> soles, en nuestras instalaciones  o vía internet en PAGOS EN LINEA EN : <a href="www.pagopapeletascallao.pe" target="_blank">www.pagopapeletascallao.pe</a>, dentro del plazo máximo de DOS (02) DÍAS HÁBILES de recibida la presente.(indicar y/o digitar el número de la papeleta).
            </p>
            <p>
                En el adjunto encontrará la Resolución de Fraccionamiento, el cual contiene en la parte inferior el cronograma de fechas de pago de las cuotas, entendiéndose que toma conocimiento de la notificación electrónica.
            </p>
            <p>
                Posterior a las 24 horas de recibida la presente y no haya realizado el pago de la primera cuota y/o pagada cualquier otra cuota pendiente de pago, su Resolución de Fraccionamiento quedará NULO, sin efecto de convenio, generándose en forma automática la Resolución de Perdida de Fraccionamiento, notificándose en forma virtual al correo electrónico, asimismo se procederá  a los diligenciamientos de acuerdo a Ley en la Ejecutoría Coactiva de Transporte.
            </p>
            <p>
                Se procede a realizar la notificación de la respuesta en forma electrónica a pedido del administrado.
            </p>
            <p>
                Atentamente,
            </p>
            <p>
                <strong>Gerencia de Fiscalización y Transporte<br>
                    Sub Gerencia de Procedimiento Sancionador<br>
                Municipalidad Provincial del Callao</strong>
            </p>
        </div>

    </div>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\apictc\resources\views/emails/fraccionamiento/resolucion-aprobado.blade.php ENDPATH**/ ?>