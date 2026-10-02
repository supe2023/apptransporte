@extends('appWeb')

@section('content')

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
                    Simulador de fraccionamiento MANUAL <strong>COACTIVO - EXP {{ $fraccionamiento->nro_expediente }}</strong>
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
                            <td style="width:50%;text-align:center">{{ $fraccionamiento->papeleta }}</td>                            
                            <td style="width:50%;text-align:center">{{ $fraccionamiento->monto_papeleta }}</td> 
                        </tr>                        
                        <tr>
                            <td style="width:50%;"><strong>
                                    <center>TOTAL</center>
                                </strong></td>
                            <td style="width:50%;text-align:center">
                                <span><strong>{{  $fraccionamiento->monto_papeleta }}</strong></span>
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
                            {{-- <td style="width:10px;text-align:center"><strong>VENCIMIENTO</strong></td> --}}
                            <td style="width:10px;text-align:center"><strong>TOTAL</strong></td> 
                        </tr>
                        @foreach ($fraccionamiento->fraccionamiento_detalle as $detalle )                                               
                        <tr>
                            <td style="width:10px;text-align:center">{{ $detalle->nro_cuota }}</td>
                            <td style="width:10px;text-align:center">{{ number_format($detalle->amortizacion,2) }}</td>
                            <td style="width:10px;text-align:center">{{ number_format($detalle->mon_interes,2) }}</td>
                            <td style="width:10px;text-align:center">{{ number_format($detalle->mon_factor,2) }}</td>
                            <td style="width:10px;text-align:center">{{ number_format($detalle->mon_costas,2) }}</td>
                            <td style="width:10px;text-align:center">{{ number_format($detalle->mon_ga,2)  }}</td>
                            <td style="width:10px;text-align:center">{{ number_format($detalle->mon_ge,2) }}</td>
                            {{-- <td style="width:10px;text-align:center">{{ $detalle->fec_vencimiento_formateado }}</td> --}}
                            <td style="width:10px;text-align:center">{{ number_format($detalle->mon_total,2) }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="7" style="width:10px;text-align:center;background-color: #D1ECF1;color:black;"><strong>TOTAL</strong></td>
                            <td style="width:10px;text-align:center;background-color: #D1ECF1;color:black;"><strong>{{ number_format(($fraccionamiento->fraccionamiento_detalle()->sum('mon_total')),2) }}</strong></td>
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
                    Generar solicitud de fraccionamiento MANUAL <strong>COACTIVO - EXP {{ $fraccionamiento->nro_expediente }}</strong>
                </div>
                <div class="card-body">
                    <div class="alert alert-info pt-1 pb-1" role="alert">
                        Para generar la solicitud de fraccionamiento ingresa los datos solicitados y continue con el paso
                        3 click en el botón <strong> siguiente</strong>
                    </div>

                    @component('components.errors')@endcomponent

                    <form method="POST" action="{{ route('fraccionar-coactivo-manual.update',$fraccionamiento->id) }}">
                        @method('PUT')
                        @csrf                        
                        <div class="form-row">

                            <div class="form-group col-md-3">
                                <label>El solicitante es</label>
                                <select class="custom-select" name="tipo_persona_id" required>
                                    <option value="">Seleccione</option>
                                    @foreach ($tipo_personas as $value)
                                    <option value="{{ $value->id }}"
                                        {{ ($fraccionamiento->tipo_persona_id==$value->id)?'selected':''}}>
                                        {{ $value->descripcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-3">
                                <label>DNI</label>
                                <input value="{{ $fraccionamiento->dni }}" type="text" class="form-control" name="dni" required>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Apellidos y nombres</label>
                                <input value="{{ $fraccionamiento->solicitante }}" type="text" class="form-control"
                                    name="solicitante" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Dirección</label>
                                <input value="{{ $fraccionamiento->direccion }}" type="text" class="form-control" name="direccion"
                                    required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>Correo</label>
                                <input value="{{ $fraccionamiento->correo }}" type="text" class="form-control" name="correo"
                                    required>
                            </div>
                            <div class="form-group col-md-2">
                                <label>Celular</label>
                                <input value="{{ $fraccionamiento->celular }}" type="text" class="form-control" name="celular"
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
                    Enviar solicitud de fraccionamiento MANUAL <strong>COACTIVO - EXP {{ $fraccionamiento->nro_expediente }}</strong>
                </div>
                <div class="card-body">

                    <div class="alert alert-info" role="alert">                        
                        <p>Descarga la solicitud y procede a firmar, luego adjunta los archivos solicitados y click en
                            <strong>Enviar solicitud</strong><br>
                            <strong>Condición: {{ $fraccionamiento->tipo_persona->descripcion }}</strong>
                        </p>
                        <hr>
                        <p class="mb-0"> <a style="color:#002940;font-weight:bold" href="{{ route('reporte-fraccionamiento-dj-coactivo',['id'=>$fraccionamiento->id])}}"
                                target="_blank" class="card-link">DESCARGAR MODELO DE SOLICITUD AQUI (Vista previa)</a> </p>
                    </div>

                    @component('components.errors')@endcomponent

                    <form method="POST" action="{{ route('fraccionamiento-enviar-solicitud-coactivo-manual') }}"
                        enctype="multipart/form-data" id="form_enviar_solicitud" onsubmit="return do_something()">
                        @csrf

                        <div class="form-row">
                            <input type="hidden" value="{{ $fraccionamiento->id }}" name="id_fraccionamiento">
                            <div class="form-group col-md-6">
                                <label style="font-weight: bold">Solicitud firmada</label>
                                <input value="{{ old('solicitud') }}" type="file" class="form-control" name="solicitud"
                                    required accept=".pdf,image/*,.doc,.docx,application/msword">
                            </div>
                            <div class="form-group col-md-6">
                                <label style="font-weight: bold">Copia DNI</label>
                                <input required value="{{ old('dni') }}" type="file" class="form-control" name="dni"
                                    accept=".pdf,image/*,.doc,.docx,application/msword">
                            </div>
                        </div>
                        <div class="form-row">                                                   
                            @if($fraccionamiento->tipo_persona->key=='003')
                            <div class="form-group col-md-6">
                                <label style="font-weight: bold">Carta poder simple</label>
                                <input required value="{{ old('carta_poder') }}" type="file" class="form-control" name="carta_poder"
                                    accept=".pdf,image/*,.doc,.docx,application/msword">
                            </div>
                            @endif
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
    @endsection