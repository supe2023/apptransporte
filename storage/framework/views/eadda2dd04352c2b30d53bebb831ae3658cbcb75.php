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
                Saludos, me presento ante ustedes, para solicitar el fraccionamiento de las papeleta
                <strong><?php echo e($fraccionamiento->papeleta); ?></strong>, para ello adjunto en formato PDF, la solicitud
                debidamente firma y con huella digital, además copia de DNI (opcional la carta poder).
            </p>
            <p>
                Por favor, sírvase registrar y generar mi número de expediente administrativo, para el respectivo
                seguimiento de
                Ley, asimismo, solicito que deseo ser notificado en forma virtual al correo electrónico declarado.
                muchas gracias.
            </p>
            <p>
                <strong><?php echo e($fraccionamiento->solicitante); ?></strong><br>
                <strong>DNI <?php echo e($fraccionamiento->dni); ?></strong>
            </p>
        </div>

    </div>

</body>

</html><?php /**PATH C:\xampp\htdocs\apictc\resources\views/emails/solicitudFraccionamiento.blade.php ENDPATH**/ ?>