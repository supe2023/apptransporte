<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <ul class="nav nav-tabs" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab"
                aria-controls="pills-home" aria-selected="true">Paso 1</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab"
                aria-controls="pills-profile" aria-selected="false">Paso 2</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="pills-contact-tab" data-toggle="pill" href="#pills-contact" role="tab"
                aria-controls="pills-contact" aria-selected="false">Paso 3</a>
        </li>
    </ul>
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="card">
                <div class="card-header" style="background-color:#002940;color:white;">
                    Simulador de fraccionamiento <strong>COACTIVO - EXP <?php echo e($fraccionamiento->nro_expediente); ?></strong>
                </div>
                <div class="card-body">
                    <div class="alert alert-info pt-1 pb-1" role="alert">
                        De estar conforme continue con el paso 2 click en el botón <strong> siguiente</strong>
                    </div>

                    <table border="1" style="width: 30%;font-size:0.7rem" cellspacing="0" cellpadding="0">
                        <tr style="background-color:#D1ECF1;color:black;font-weight:bold;text-align:center">
                            <td style="width:50%;">PAPELETA</td>                            
                            <td style="width:50%;text-align:center">MONTO</td>                            
                        </tr>
                      
                        <tr>
                            <td style="width:50%;text-align:center"><?php echo e($fraccionamiento->papeleta); ?></td>                            
                            <td style="width:50%;text-align:center"><?php echo e($fraccionamiento->monto_papeleta); ?></td> 
                        </tr>                        
                        <tr>
                            <td style="width:50%;"><strong>
                                    <center>TOTAL</center>
                                </strong></td>
                            <td style="width:50%;text-align:center">
                                <span><strong><?php echo e($fraccionamiento->monto_papeleta); ?></strong></span>
                            </td>                           
                        </tr>
                    </table>                    
                    <p style="margin-bottom: 2px"><strong>Sus cuotas de pago serian las siguientes</strong></p>                    
                    <table border="1" style="width: 80%;font-size:0.7rem"" cellspacing="0" cellpadding="0">
                        <tr style="background-color: #D1ECF1;color:black;">
                            <td style="width:10px;text-align:center"><strong>CUOTA</strong></td>                           
                            <td style="width:10px;text-align:center"><strong>INSOLUTO</strong></td>
                            <td style="width:10px;text-align:center"><strong>INTERÉS DEL INSOLUTO</strong></td>
                            <td style="width:10px;text-align:center"><strong>FACTOR</strong></td>
                            <td style="width:10px;text-align:center"><strong>COSTAS</strong></td>
                            <td style="width:10px;text-align:center"><strong>GASTOS ADMINISTRATIVOS</strong></td>
                            <td style="width:10px;text-align:center"><strong>GASTOS DE EMISIÓN</strong></td>                           
                            
                            <td style="width:10px;text-align:center"><strong>TOTAL</strong></td> 
                        </tr>
                        <?php $__currentLoopData = $fraccionamiento->fraccionamiento_detalle; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>                                               
                        <tr>
                            <td style="width:10px;text-align:center"><?php echo e($detalle->nro_cuota); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($detalle->amortizacion,2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($detalle->mon_interes,2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($detalle->mon_factor,2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($detalle->mon_costas,2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($detalle->mon_ga,2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($detalle->mon_ge,2)); ?></td>
                            
                            <td style="width:10px;text-align:center"><?php echo e(number_format($detalle->mon_total,2)); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td colspan="7" style="width:10px;text-align:center;background-color: #D1ECF1;color:black;"><strong>TOTAL</strong></td>
                            <td style="width:10px;text-align:center;background-color: #D1ECF1;color:black;"><strong><?php echo e(number_format(($fraccionamiento->fraccionamiento_detalle()->sum('mon_total')),2)); ?></strong></td>
                        </tr>                          
                    </table>                   
                    <br>
                    <a class="btn" style="background-color:#002940;color:white" onclick="next()">Siguiente</a>                    
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
            <div class="card">
                <div class="card-header" style="background-color:#002940;color:white;">
                    Generar solicitud de fraccionamiento <strong>COACTIVO - EXP <?php echo e($fraccionamiento->nro_expediente); ?></strong>
                </div>
                <div class="card-body">
                    <div class="alert alert-info pt-1 pb-1" role="alert">
                        Para generar la solicitud de fraccionamiento ingresa los datos solicitados y continue con el paso
                        3 click en el botón <strong> siguiente</strong>
                    </div>

                    <?php $__env->startComponent('components.errors'); ?><?php echo $__env->renderComponent(); ?>

                    <form method="POST" action="<?php echo e(route('fraccionar-coactivo.update',$fraccionamiento->id)); ?>">
                        <?php echo method_field('PUT'); ?>
                        <?php echo csrf_field(); ?>                        
                        <div class="form-row">

                            <div class="form-group col-md-3">
                                <label>El solicitante es</label>
                                <select class="custom-select" name="tipo_persona_id" required>
                                    <option value="">Seleccione</option>
                                    <?php $__currentLoopData = $tipo_personas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value->id); ?>"
                                        <?php echo e(($fraccionamiento->tipo_persona_id==$value->id)?'selected':''); ?>>
                                        <?php echo e($value->descripcion); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>DNI</label>
                                <input value="<?php echo e($fraccionamiento->dni); ?>" type="text" class="form-control" name="dni" required>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Apellidos y nombres</label>
                                <input value="<?php echo e($fraccionamiento->solicitante); ?>" type="text" class="form-control"
                                    name="solicitante" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Dirección</label>
                                <input value="<?php echo e($fraccionamiento->direccion); ?>" type="text" class="form-control" name="direccion"
                                    required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Correo</label>
                                <input value="<?php echo e($fraccionamiento->correo); ?>" type="text" class="form-control" name="correo"
                                    required>
                            </div>
                            <div class="form-group col-md-2">
                                <label>Celular</label>
                                <input value="<?php echo e($fraccionamiento->celular); ?>" type="text" class="form-control" name="celular"
                                    required>
                            </div>

                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <a class="btn" style="background-color:#002940;color:white" onclick="back()">Atras</a>
                                <button type="submit" class="btn"
                                    style="background-color:#002940;color:white">Siguiente </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="tab-pane fade show active" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">

            <div class="card">
                <div class="card-header" style="background-color:#002940;color:white;">
                    Enviar solicitud de fraccionamiento <strong>COACTIVO - EXP <?php echo e($fraccionamiento->nro_expediente); ?></strong>
                </div>
                <div class="card-body">

                    <div class="alert alert-info" role="alert">                        
                        <p>Descarga la solicitud y procede a firmar, luego adjunta los archivos solicitados y click en
                            <strong>Enviar solicitud</strong><br>
                            <strong>Condición: <?php echo e($fraccionamiento->tipo_persona->descripcion); ?></strong>
                        </p>
                        <hr>
                        <p class="mb-0"> <a style="color:#002940;font-weight:bold" href="<?php echo e(route('reporte-fraccionamiento-dj-coactivo',['id'=>$fraccionamiento->id])); ?>"
                                target="_blank" class="card-link">DESCARGAR MODELO DE SOLICITUD AQUI (Vista previa)</a> </p>
                    </div>

                    <?php $__env->startComponent('components.errors'); ?><?php echo $__env->renderComponent(); ?>

                    <form method="POST" action="<?php echo e(route('fraccionamiento-enviar-solicitud-coactivo')); ?>"
                        enctype="multipart/form-data" id="form_enviar_solicitud" onsubmit="return do_something()">
                        <?php echo csrf_field(); ?>

                        <div class="form-row">
                            <input type="hidden" value="<?php echo e($fraccionamiento->id); ?>" name="id_fraccionamiento">
                            <div class="form-group col-md-6">
                                <label style="font-weight: bold">Solicitud firmada</label>
                                <input value="<?php echo e(old('solicitud')); ?>" type="file" class="form-control" name="solicitud"
                                    required accept=".pdf,image/*">
                            </div>
                            <div class="form-group col-md-6">
                                <label style="font-weight: bold">Copia DNI</label>
                                <input required value="<?php echo e(old('dni')); ?>" type="file" class="form-control" name="dni"
                                    accept=".pdf,image/*">
                            </div>
                        </div>
                        <div class="form-row">                                                   
                            <?php if($fraccionamiento->tipo_persona->key=='003'): ?>
                            <div class="form-group col-md-6">
                                <label style="font-weight: bold">Carta poder simple</label>
                                <input required value="<?php echo e(old('carta_poder')); ?>" type="file" class="form-control" name="carta_poder"
                                    accept=".pdf,image/*">
                            </div>
                            <?php endif; ?>
                        </div> 
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <a class="btn"  style="background-color:#002940;color:white" onclick="back()">Atras</a>
                                <button id="btn_enviar_solicitud" type="submit" class="btn" style="background-color:#002940;color:white">Enviar
                                    solicitud</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <script>        
        function next() {
            $('.nav-tabs .active').parent().next('li').find('a').trigger('click');
        }

        function back() {
            $('.nav-tabs .active').parent().prev('li').find('a').trigger('click');
        }
        function do_something(){
            document.getElementById("btn_enviar_solicitud").disabled = true;                                                 
        }
             
    </script>
    <?php $__env->stopSection(); ?>
<?php echo $__env->make('appWeb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\xampp\htdocs\apictc\resources\views/fraccionamiento/form-enviar-solicitud-coactivo.blade.php ENDPATH**/ ?>