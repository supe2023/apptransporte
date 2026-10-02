@extends('appWeb')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header" style="background-color:#002940;color:white;">
            Contactenos
        </div>
        <div class="card-body">

            <div class="alert alert-info pt-1 pb-1" role="alert">
                Contacta con nosotros responderemos a tus dudas o consultas
            </div>

            @component('components.errors')@endcomponent

            <form method="POST" action="{{ route('fraccionamiento-contacto-enviar') }}">
                @csrf

                <div class="form-row">

                    <input type="hidden" class="form-control" name="id" value="{{ $id }}">                    

                    <div class="form-group col-md-3 mb-0">
                        <label>El solicitante es</label>
                        <select class="custom-select" name="tipo_persona_id" required>
                            <option value="">Seleccione</option>
                            @foreach ($tipo_personas as $value)
                            <option value="{{ $value->id }}"
                                {{ (old('tipo_persona_id')==$value->id)?'selected':''}}>
                                {{ $value->descripcion }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-3 mb-0">
                        <label>DNI</label>
                        <input value="{{ old('dni') }}" type="text" class="form-control" name="dni" required>
                    </div>

                    <div class="form-group col-md-6 mb-0">
                        <label>Apellidos y nombres</label>
                        <input value="{{ old('solicitante') }}" type="text" class="form-control"
                            name="solicitante" required>
                    </div>                    
                    <div class="form-group col-md-3 mb-0">
                        <label>Celular</label>
                        <input value="{{ old('celular') }}" type="text" class="form-control" name="celular"
                            required>
                    </div>   
                    <div class="form-group col-md-4 mb-0">
                        <label>Correo</label>
                        <input id="bloquear" value="{{ old('correo') }}" type="text" class="form-control" name="correo"
                            required>
                    </div>
                    <div class="form-group col-md-4 mb-2">
                        <label>Confirmar correo</label>
                        <input id="bloquear1" value="{{ old('correo_confirmation') }}" type="text" class="form-control" name="correo_confirmation"
                            required>
                    </div>                                                     
                </div>
                
                <div class="form-row">

                    <div class="form-group col-md-6 mb-0">
                        <label>Papeleta</label>
                        <input value="{{ $papeleta->NRO_PAPELETA }}" type="text" class="form-control"
                            name="papeleta" required>
                    </div>                    
                    <div class="form-group col-md-3 mb-0">
                        <label>Placa</label>
                        <input value="{{ $papeleta->PLACA }}" type="text" class="form-control" name="placa"
                            required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-12 mb-0">
                        <label>Asunto</label>
                        <input  value="{{ old('asunto') }}" type="text" class="form-control" name="asunto"
                            required>
                    </div> 
                </div>
                <div class="form-row">
                    <div class="form-group col-md-12 mb-0">
                        <label>Mensaje</label>
                        <textarea class="form-control" name="mensaje" rows="3"
                            required>{{ old('mensaje') }}</textarea>
                    </div> 
                </div>
                <div class="form-row" style="font-style:italic;font-weight:bold">
                    <div class="form-group form-check mb-2">
                        <input type="checkbox" class="form-check-input" id="exampleCheck1" required>
                        <label class="form-check-label" for="exampleCheck1">Autorizo expresamente a que se me contacte al siguiente correo electrónico y que se comuniquen a mi teléfono celular.</label>
                      </div>                      
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">                        
                        <button type="submit" class="btn"
                            style="background-color:#002940;color:white">Enviar </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@section('scripts')

<script>            
            
</script>
@endsection

@endsection