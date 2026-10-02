@extends('appWeb')

@section('content')

<div class="container-fluid mt-3">

    <div class="card">
        <div class="card-body">

            <div class="row">
                <div class="col-12 d-flex justify-content-end mt-3">
                    {{ date('d').'/'.date('m').'/'.date('Y').' '.date('H').':'.date('i').':'.date('s')}}
                </div>
            </div>
            <center>
                <P style="font-weight: bold;color:red">GRACIAS SU SOLICITUD FUE ENVIADA SATISFACTORIAMENTE</P>
                <br>
                <p style="text-align: justify">
                    El Área Legal de la Gerencia de Transporte y Tránsito de la Municipalidad Provincial del Callao,
                    procederá a evaluar su solicitud, en el mas breve plazo posible, lo invitamos a revisar
                    continuamente la habilitación del fraccionamiento de la Papeleta de Infracción.
                </p>
        </div>
    </div>

</div>


@endsection