<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <ul class="nav nav-tabs" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-home" role="tab"
                aria-controls="pills-home" aria-selected="true">Paso 1</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-profile" role="tab"
                aria-controls="pills-profile" aria-selected="false">Paso 2</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Paso 3</a>
        </li>
    </ul>
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="card">
                <div class="card-header" style="background-color:#002940;color:white;">
                    Simulador de fraccionamiento <strong>COACTIVO - EXP <?php echo e($papeleta->NRO_EXPEDIENTE); ?></strong>
                </div>
                <div class="card-body">
                    <div class="alert alert-info pt-1 pb-1" role="alert">
                        De estar conforme continue con el paso 2 click en el botón <strong> siguiente</strong>
                    </div>
                    <p style="margin-bottom: 2px"><strong>Usted ha seleccionado la siguiente papeleta</strong></p>

                    <table border="1" style="width: 30%;font-size:0.7rem" cellspacing="0" cellpadding="0">
                        <tr style="background-color:#D1ECF1;color:black;font-weight:bold;text-align:center">
                            <td style="width:50%;">PAPELETA</td>                            
                            <td style="width:50%;text-align:center">MONTO</td>                            
                        </tr>                      
                        <tr>
                            <td style="width:50%;text-align:center"><?php echo e($papeleta->NRO_PAPELETA); ?></td>                            
                            <td style="width:50%;text-align:center"><?php echo e(number_format($papeleta->MONTO_INSOLUTO,2)); ?></td> 
                        </tr>  
                        <tr>
                            <td style="width:50%;"><strong>
                                    <center>TOTAL</center>
                                </strong></td>
                            <td style="width:50%;text-align:center">
                                <strong><?php echo e(number_format($papeleta->MONTO_INSOLUTO,2)); ?></strong></span>
                            </td>                           
                        </tr>
                    </table>                    
                    <p style="margin-bottom: 2px"><strong>Cambiar número de cuotas</strong></p>
                    <form action="<?php echo e(route('fraccionar-coactivo')); ?>" id="form">
                        <input type="hidden" class="form-control" name="id" value="<?php echo e($id); ?>">
                        <center>                            
                            <select class="custom-select" name="nro_cuota" required width="100px" onchange="event.preventDefault();
                            document.getElementById('form').submit();">
                                <option value="">Cuotas por defecto</option>
                                <?php $__currentLoopData = range(2, $numeroCuotas); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>"
                                    <?php echo e(($numeroCuotas_selected==$value)?'selected':''); ?>>
                                    <?php echo e($value); ?> cuotas</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </center>
                    </form>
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
                        <?php $total = 0; ?>
                        <?php $__currentLoopData = $fraccionamiento; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                        <?php $total+=$value['mon_total'];?>                                                     
                        <tr>                            
                            <td style="width:10px;text-align:center"><?php echo e($key+1); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($value['amortizacion'],2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($value['mon_interes'],2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($value['mon_factor'],2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($value['mon_costas'],2)); ?></td>  
                            <td style="width:10px;text-align:center"><?php echo e(number_format($value['mon_ga'],2)); ?></td>
                            <td style="width:10px;text-align:center"><?php echo e(number_format($value['mon_ge'],2)); ?></td>    
                            
                            <td style="width:10px;text-align:center"><?php echo e(number_format($value['mon_total'],2)); ?></td>                                                      
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td colspan="7" style="width:10px;text-align:center;background-color: #D1ECF1;color:black;"><strong>TOTAL</strong></td>
                            <td style="width:10px;text-align:center;background-color: #D1ECF1;color:black;"><strong><?php echo e(number_format($total,2)); ?></strong></td>
                        </tr>                                               
                    </table>                    
                    <p style="font-size:0.7rem;font-style: italic">
                        * Los intereses están sujetas a variación a la fecha de aprobación del fraccionamiento
                    </p>
                    <br>                            
                    <a class="btn" style="background-color:#002940;color:white" onclick="next()">Siguiente</a>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">

            <div class="card">
                <div class="card-header" style="background-color:#002940;color:white;">
                    Generar solicitud de fraccionamiento <strong>COACTIVO - EXP <?php echo e($papeleta->NRO_EXPEDIENTE); ?></strong>
                </div>
                <div class="card-body">

                    <div class="alert alert-info pt-1 pb-1" role="alert">
                        Para generar la solicitud de fraccionamiento ingresa los datos solicitados y continue con el paso
                        3 click en el botón <strong> siguiente</strong>
                    </div>

                    <?php $__env->startComponent('components.errors'); ?><?php echo $__env->renderComponent(); ?>

                    <form method="POST" action="<?php echo e(route('fraccionar-coactivo.store')); ?>">
                        <?php echo csrf_field(); ?>

                        <div class="form-row">

                            <input type="hidden" class="form-control" name="id" value="<?php echo e($id); ?>">
                            <input type="hidden" name="nro_cuota" value="<?php echo e($numeroCuotas_selected); ?>">

                            <div class="form-group col-md-3 mb-0">
                                <label>El solicitante es</label>
                                <select class="custom-select" name="tipo_persona_id" required>
                                    <option value="">Seleccione</option>
                                    <?php $__currentLoopData = $tipo_personas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($value->id); ?>"
                                        <?php echo e((old('tipo_persona_id')==$value->id)?'selected':''); ?>>
                                        <?php echo e($value->descripcion); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="form-group col-md-3 mb-0">
                                <label>DNI</label>
                                <input value="<?php echo e(old('dni')); ?>" type="text" class="form-control" name="dni" required>
                            </div>

                            <div class="form-group col-md-6 mb-0">
                                <label>Apellidos y nombres</label>
                                <input value="<?php echo e(old('solicitante')); ?>" type="text" class="form-control"
                                    name="solicitante" required>
                            </div>
                            <div class="form-group col-md-6 mb-0">
                                <label>Dirección</label>
                                <input value="<?php echo e(old('direccion')); ?>" type="text" class="form-control" name="direccion"
                                    required>
                            </div>
                            <div class="form-group col-md-2 mb-0">
                                <label>Celular</label>
                                <input value="<?php echo e(old('celular')); ?>" type="text" class="form-control" name="celular"
                                    required>
                            </div>                                                        
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-4 mb-0">
                                <label>Correo</label>
                                <input id="bloquear" value="<?php echo e(old('correo')); ?>" type="text" class="form-control" name="correo"
                                    required>
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label>Confirmar correo</label>
                                <input id="bloquear1" value="<?php echo e(old('correo_confirmation')); ?>" type="text" class="form-control" name="correo_confirmation"
                                    required>
                            </div>
                        </div>
                        <div class="form-row" style="font-style:italic;font-weight:bold">
                            <div class="form-group form-check mb-2">
                                <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
                                <label class="form-check-label" for="exampleCheck1">Autorizo expresamente a que se me notifique al siguiente correo electrónico y que se comuniquen a mi teléfono celular.</label>
                              </div>
                              <div class="form-group form-check">
                                <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
                                <label class="form-check-label" for="exampleCheck1">Declaro que la información presentada es verdadera y que tengo conociminto de las cuotas y monto a fraccionar.</label>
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
        <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">paso 3</div>
    </div>

    <div class="modal fade" id="modal" role="dialog" data-toggle="modal" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal">
            <div class="modal-content">               
                <div class="modal-body" style="text-align: center;background-color:red">
                   <p style="color: white;font-weight:bold;font-size:0.8rem">De acuerdo a la Resolucion Gerencial Municipal Nro  299-2021-MPC/GM, que aprueba la Directiva "Normas y procedimientos para fraccionar las deudas constituidas por multas administrativas y/o sanciones por infracciones a las disposiciones en materia de tránsito de la Municipalidad Provincial del Callao"
                   </p>
                   <table cellspacing="0" cellpading="0" border="1" style="font-size:0.7rem;font-weight: bold;">
                       <tr style="background-color:yellow">
                           <td  style="text-align: center;width:65%">PORCENTAJE UNIDAD IMPOSITVA TRIBUTARIA 2021</td>
                           <td  style="text-align: center;width:25%">MONTO</td>
                           <td  style="text-align: center;width:10%">CUOTAS MENSUALES HASTA</td>
                       </tr>
                       <tr style="background-color:#BABABA;font-size:0.6rem;">
                        <td>PAPELETAS CUYA SANCIÓN ES 4% UIT</td>
                        <td style="text-align: center">S/. 176</td>
                        <td  style="text-align: center">2</td>
                    </tr>
                    <tr style="background-color:#BABABA;font-size:0.6rem;">
                        <td>PAPELETAS CUYA SANCIÓN ES 5% UIT</td>
                        <td style="text-align: center">S/. 220</td>
                        <td  style="text-align: center">2</td>
                    </tr>
                    <tr style="background-color:#BABABA;font-size:0.6rem;">
                        <td>PAPELETAS CUYA SANCIÓN ES 8% UIT</td>
                        <td style="text-align: center">S/. 352</td>
                        <td  style="text-align: center">3</td>
                    </tr>                   
                       <tr style="background-color:#BABABA;font-size:0.6rem;">
                           <td>PAPELETAS CUYA SANCIÓN ES 12% UIT</td>
                           <td style="text-align: center">S/. 528</td>
                           <td  style="text-align: center">4</td>
                       </tr>
                       <tr style="background-color:#BABABA;font-size:0.6rem;">
                        <td>PAPELETAS CUYA SANCIÓN ES 18% UIT</td>
                        <td  style="text-align: center">S/. 792</td>
                        <td  style="text-align: center">5</td>
                    </tr>
                    <tr style="background-color:#BABABA;font-size:0.6rem;">
                        <td>PAPELETAS CUYA SANCIÓN ES 24% UIT</td>
                        <td  style="text-align: center">S/. 1,056</td>
                        <td  style="text-align: center">6</td>
                    </tr>
                    <tr style="background-color:#BABABA;font-size:0.6rem;">
                        <td>PAPELETAS CUYA SANCIÓN ES 50% UIT</td>
                        <td  style="text-align: center">S/. 2,200</td>
                        <td  style="text-align: center">9</td>
                    </tr>
                    <tr style="background-color:#BABABA;font-size:0.6rem;">
                        <td>PAPELETAS CUYA SANCIÓN ES 100% UIT</td>
                        <td  style="text-align: center">S/. 4,400</td>
                        <td  style="text-align: center">12</td>
                    </tr>
                    <tr style="background-color:#BABABA;font-size:0.6rem;">
                        <td>PAPELETAS CUYA SANCIÓN ES 150% UIT</td>
                        <td  style="text-align: center">S/. 6,600</td>
                        <td  style="text-align: center">12</td>
                    </tr>
                    
                   </table>
                   <div class="row">
                       <div class="col-12 d-flex justify-content-center mt-3">
                        <button type="button" class="btn btn-success"
                        onclick="closeAnuncio()"><strong>ACEPTAR</strong></button>
                       </div>                    
                    </div>
                </div>
                
            </div>
        </div>
    </div>

</div>
<?php $__env->startSection('scripts'); ?>

<script>        

    setTimeout(function(){ showAnuncio() }, 500);

    function showAnuncio(){        
        $(`#modal`).modal();                            
    } 
    function closeAnuncio(){        
        $(`#modal`).modal('hide');                 
    }

    function next() {
        $('.nav-tabs .active').parent().next('li').find('a').trigger('click');
    }

    function back() {
        $('.nav-tabs .active').parent().prev('li').find('a').trigger('click');
    }

    window.onload = function() {
        var myInput = document.getElementById('bloquear');
        myInput.onpaste = function(e) {
            e.preventDefault();            
        }
        
        myInput.oncopy = function(e) {
            e.preventDefault();            
        }

        var myInput1 = document.getElementById('bloquear1');

        myInput1.onpaste = function(e) {
            e.preventDefault();            
        }
        
        myInput1.oncopy = function(e) {
            e.preventDefault();            
        }
    }
            
</script>
<?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('appWeb', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\apictc\resources\views/fraccionamiento/form-generar-solicitud-coactivo.blade.php ENDPATH**/ ?>