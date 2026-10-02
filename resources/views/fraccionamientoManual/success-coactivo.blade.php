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
                <P style="font-weight: bold;color:red">GRACIAS SU SOLICITUD FUE REGISTRADA SATISFACTORIAMENTE</P>
                <br>                              
        </div>
    </div>

</div>

@endsection