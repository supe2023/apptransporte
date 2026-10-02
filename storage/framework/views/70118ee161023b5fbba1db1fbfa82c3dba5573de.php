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

    .titulo-tabla-centro {
        background-color: #1F477D;
        color: white;
        font-size: 1rem;
        font-weight: bold;
        text-align: center;
    } 
    .text-data-tabla {                
        font-size: 0.8rem;        
        text-align: center;
    } 
    .titulo-resumen-tabla-centro {
        background-color:#808080;
        color: white;
        font-size: 0.8rem;
        font-weight: bold;
        text-align: center;
    }   
</style>

<body>
    <div style="width:100%">            
        <div>
            <p>Estimado(a) <?php echo e($orden_liberacion->nombre); ?></p>            
            
            <p>Te confirmamos que la orden de liberación <strong>N°- <?php echo e($orden_liberacion->nro_ordenlibertad); ?> ha sido APROBADA </strong> </p>
            <p>
                Por favor acercarse a la siguiente dirección Av. Prolongación Izaguirre S/N (Esquina con Av. Mujica Callao, Frente al Terminal Pesquero), debe dejar copia de los siguientes documentos en la puerta de ingreso en el deposito vehicular cuando retire su vehiculo. COPIA DNI, PAGO PAPELETA, GRAVAMEN, ORDEN LIBERTAD, GUARDIANIA, SOAT, TARJETA DE PROPIEDAD,BOLETA DE INTERNAMIENTO y continuar con el trámite correspondiente.
            </p>           
            <p>Horario de atención de lunes a viernes, de 8 a.m. a 5 p.m.</p>
            <br>
            <p style="font-style: italic">Este email fue generado por un sistema automático. No responder, por favor. Si recibió este correo por error, por favor, proceda a eliminarlo.</p>
        </div>
        
    </div>

</body>

</html><?php /**PATH D:\xampp\htdocs\apictc\resources\views/emails/ordenLiberacion.blade.php ENDPATH**/ ?>