<?php $__env->startSection('content'); ?>

<div class="container-fluid mt-3">

    <div class="card">
        <div class="card-body">

            <div class="row">
                <div class="col-12 d-flex justify-content-end mt-3">
                    <?php echo e(date('d').'/'.date('m').'/'.date('Y').' '.date('H').':'.date('i').':'.date('s')); ?>

                </div>
            </div>
            <center>
                <P style="font-weight: bold;color:red">GRACIAS SU SOLICITUD FUE ENVIADA SATISFACTORIAMENTE</P>
                <br>
                <p style="text-align: justify">
                    La mesa de partes virtual de la Municipalidad Provincial del Callao, procederá a evaluar su
                    solicitud, derivando a la gerencia correspondiente, la Resolución de Fraccionamiento será enviada a
                    su correo electrónico, teniendo un plazo de 48 horas de recibida la presente para que realice el
                    pago de la primera cuota en el Banco Scotiabank, agentes autorizados o en la pagina web:
                    www.pagopapeletascallao.pe, caso contrario se procederá a emitir la Resolución de Perdida de
                    Fraccionamiento, continuando su procedimiento de acuerdo a Ley.
                </p>

                <p style="text-align: center">
                    <a id="btn_atras" class="btn" style="background-color:#002940;color:white" href="https://pagopapeletascallao.pe/consulta-pagos">Regresar</a>
                </p>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('appWeb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\apictc\resources\views/fraccionamiento/success-coactivo.blade.php ENDPATH**/ ?>