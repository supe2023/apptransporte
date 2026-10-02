<?php $__env->startComponent('reporte.apelacion.components.informe.header',['periodo'=>$remito->apelacion_periodo->descripcion,'fecha'=>$remito->fecha]); ?> <?php echo $__env->renderComponent(); ?>
<?php $__env->startSection('content'); ?>


    <?php
    $textInforme = 'conforme lo ordenado en el artículo segundo del Decreto de Alcaldía 001-2019-DA/MPC, publicado en el Diario El Peruano de fecha 08.02.2019';
    if(\Carbon\Carbon::parse($remito->fecha)->format('Y-m-d')>='2023-02-06'){
        $textInforme = 'conforme lo ordenado en el artículo 138 inciso yy) del Reglamento de Organización y Funciones - ROF de la Municipalidad Provincial del Callao, aprobado mediante Ordenanza Municipal N° 004-2023/MPC de fecha 30/01/2023';
    }
    ?>
    
    <div style="width:90%;padding-left:5%">

        <center style="padding-top: 10px;font-size:1rem;font-style:italic">
            <strong><?php echo e($remito->tipo_documento->descripcion); ?> N°
                <?php echo e($remito->numero_doc); ?>-<?php echo e($remito->periodo); ?>-<?php echo e($remito->sigla_doc); ?></strong>
        </center> 
        <br>
        <table style="width: 100%;font-style:italic">            
            <tr>
                <td style="width: 20%">A</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span><?php echo e($remito->destino->empleado_destino->cargo); ?> <?php echo e($remito->destino->empleado_destino->nombre_completo); ?><br><?php echo e($remito->destino->dependencia->cargo); ?>

                        <?php echo e(($remito->destino->empleado_des_id == '00009') ? '(e)' : ''); ?>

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
                        Expediente Administrativo N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?> (Copia)<br> 
                        <strong><?php echo e($sistema_reclamo->sistema_reclamo_administrado->APE_NOM); ?></strong>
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
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">

            Tengo el agrado de dirigirme a Usted, en relación al asunto de la referencia, para elevar vía bandeja virtual el recurso de apelación; en virtud del artículo 220° del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo General, aprobado mediante D.S. N° 004-2019-JUS, contra la <strong>Resolución Gerencial de Sanción Nº <?php echo e(($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N'); ?></strong>, así como todos los actuados que dieron motivo a la expedición de la misma; anexando el Expediente Administrativo N° <?php echo e($remito->reclamo_procesado->nro_reclamo); ?> (copia)
            <?php if(count( $remito->expedientes)): ?>
                <?php $__currentLoopData = $remito->expedientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    , <?php echo e($value->expediente->sistema_reclamo->NRO_DOC_RECLAMO); ?> (copia)
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                .
            <?php else: ?>
            .
            <?php endif; ?>
        </p>
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">
            <?php echo e($remito->observacion); ?>       
        </p>       
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">
            Asimismo, informo que el aludido recurso reúne los requisitos establecidos en los artículos 124° y 221° del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo General, aprobado mediante D.S. N° 004-2019-JUS de fecha 25.01.2019; motivo por el cual, elevo todos los antecedentes ante su despacho, instancia competente para resolver el presente recurso impugnatorio, <?php echo e($textInforme); ?>.
        </p>
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">
            En complemento, de acuerdo a las coordinaciones correspondientes se precisa la siguiente información:
        </p>
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">
            Estado de la Papeleta: PENDIENTE<br>
            Proceso Administrativo sancionador: VIGENTE
        </p>
        <?php $__env->startComponent('reporte.apelacion.components.informe.firma',['firma'=>$remito->apelacion_firma->firma,'inicial'=>$remito->empleado_emisor->inicial]); ?> <?php echo $__env->renderComponent(); ?>
       
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('reporte.apelacion.layouts.app-informe', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\apictc\resources\views/reporte/apelacion/INFORME01.blade.php ENDPATH**/ ?>