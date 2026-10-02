<?php $__env->startComponent('reporte.apelacion.components.memorandum.header',['periodo'=>$remito->apelacion_periodo->descripcion]); ?> <?php echo $__env->renderComponent(); ?>
<?php $__env->startSection('content'); ?>
    
    <div style="width:80%;padding-left:10%">

        <center style="padding-top: 10px;font-size:1rem;font-style:italic">
            <strong><u><?php echo e($remito->tipo_documento->descripcion); ?> N° <?php if($remito->numero_doc!=null || $remito->numero_doc!=''): ?><?php echo e($remito->numero_doc); ?><?php else: ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php endif; ?>-<?php echo e($remito->periodo); ?>-<?php echo e($remito->sigla_doc); ?></u></strong>
        </center> 
        <br>
        <table style="width: 100%;font-style:italic">            
            <tr>
                <td style="width: 20%">A</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span><?php echo e($remito->destino->empleado_destino->cargo); ?> <?php echo e($remito->destino->empleado_destino->nombre_completo); ?><br><?php echo e($remito->destino->dependencia->cargo); ?>

                    </span>                
                </td>
            </tr>
            <tr>
                <td style="width: 20%">DE</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span><?php echo e($remito->empleado_emisor->cargo); ?> <?php echo e($remito->empleado_emisor->nombre_completo); ?><br><?php echo e($remito->dependencia->cargo); ?>

                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">ASUNTO</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        <?php echo e($remito->asunto); ?>

                    </span>                
                </td>
            </tr>
            <tr>
                <td style="width: 20%">REFERENCIA</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <p>
                        Resolución de Alcaldía N°81-2021-ALC/MPC<br>

                        Expediente Administrativo N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?> (Copia)
    
                        <?php if(count( $expedientes)): ?>
                    
                            <?php $__currentLoopData = $expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            Expediente Administrativo N° <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?> (Copia)
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <?php endif; ?> 

                        Informe N° <?php echo e($remito->observacion); ?> -MPC/GTT/GGTU (Copia)
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">FECHA</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        Callao, <?php echo e($remito->getFechaFormateada($remito->fecha)); ?>

                    </span>                
                </td>
            </tr>
        </table>       
        <hr>
        <p style="font-size:1rem;font-style:italic;text-align:justify">           
            Tengo el agrado de dirigirme a usted, para saludarlo cordialmente y asimismo, dando cumplimiento a lo dispuesto en la Resolución de Alcaldía N°81-2021-MPC/ALC; se remite a su Despacho, el expediente administrativo de la referencia y sus acumulados de fs. (<?php echo e($remito->folios); ?>), mediante el cual <?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?>, interpone recurso de apelación contra la Resolución de Sanción N° <?php echo e(($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N'); ?>, referido a la imposición  de sanciones por infracciones al Reglamento Nacional de Tránsito, en el cual el suscrito ha intervenido en primera instancia como encargado de la Gerencia de Transporte y Tránsito.
        </p> 
        
        <p style="font-size:1rem;font-style:italic;text-align:justify">
            Lo cual se remite para su conocimiento y atención correspondiente.
        </p>        
        <br>
        <br>
        <?php $__env->startComponent('reporte.apelacion.components.memorandum.firma',['firma'=>$remito->apelacion_firma->firma,'inicial'=>$remito->empleado_emisor->inicial]); ?> <?php echo $__env->renderComponent(); ?>                
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('reporte.apelacion.layouts.app-memorandum', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/MEMORANDO.blade.php ENDPATH**/ ?>