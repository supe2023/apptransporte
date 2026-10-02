@extends('appWeb')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header" style="background-color:#002940;color:white;">
            Información
        </div>
        <div class="card-body">

            <div class="alert alert-info pt-1 pb-1" role="alert">
                <p>La papeleta <strong>{{ $papeleta->NRO_PAPELETA }}</strong> seleccionada no puede ser fraccionada porque:</p>
                <p><strong> {{ $mensaje }} </strong></p>            
            </div>  
            @if($mensaje=='El monto de la papeleta debe ser mayor a S/ 176')
            <div class="alert pt-1 pb-1" role="alert" style="background-color:#00BEA4;color:white">
                <center><p style="font-size: 1.5rem"><strong>¡ SU PAPELETA TIENE DESCUENTO !</strong></p></center>
            </div>
            @endif
        </div>
    </div>
    @if($mensaje=='El monto de la papeleta debe ser mayor a S/ 176')
    <div class="card">
        <div class="card-header" style="background-color:#002940;color:white;">
            Contáctese
        </div>
        <div class="card-body">

            <div class="alert alert-info pt-1 pb-1" role="alert">
                <p><strong>(01)201-6411 / (01)201-6410 - Anexo 1211 / 1207</strong></p>            
            </div>              
        </div>
    </div>
    @endif

</div>
@section('scripts')

<script>            
            
</script>
@endsection

@endsection