@extends('appWeb')

@section('content')

<div class="container-fluit px-1">

    @component('components.status')

    @endcomponent

    @component('components.errors')

    @endcomponent

    <div class="row mt-3">

        <div class="col-12">

            <form action="{{ route('fraccionar-mi-papeleta-manual') }}" id="form" autocomplete="off"
                class="form-inline d-flex justify-content-center">


                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="buscarBy" value="papeleta" {{ (request()->input('buscarBy')=='papeleta')?'checked':'' }}>
                    <label class="form-check-label" for="inlineRadio1">PAPELETA</label>
                  </div>
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="buscarBy" value="placa" {{ (request()->input('buscarBy')=='placa')?'checked':'' }}>
                    <label class="form-check-label" for="inlineRadio2">PLACA</label>
                  </div>
                  <br>
                  <input type="text" class="form-control form-control-sm" name="numero" value="{{ request()->input('numero')}}">
    
                <button type="submit" class="btn btn-sm ml-1" style="background-color:#002940;color:white">Buscar</button>                
            </form>

            <br>

            @if(count($data)>0)
            <table class="table table-sm bordered table-dense">
                <thead>
                    <tr style="background-color:#002940;color:white;">
                        <th scope="col">ACCIONES</th>
                        <th scope="col">PAPELETA</th>
                        <th scope="col">FECHA PAP.</th>
                        <th scope="col">COD. INFRA.</th>
                        <th scope="col" style="text-align: center">PLACA</th>
                        <th scope="col">INFRACTOR</th>
                        <th scope="col">PROCESO</th>
                        <th scope="col">MOVIMIENTO</th>
                        <th scope="col">EXP. COACTIVO</th>
                        <th scope="col">MONTO</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($data as $key => $item)
                    <tr style="font-size: 0.9rem">
                        <td>
                            @if($item->MONTO_INSOLUTO>=176 && $item->NRO_EXPEDIENTE=='')<button class="btn btn-sm" style="background-color:#002940;color:white" onclick="show('{{$item->NRO_PAPELETA}}')">Fraccionar</button>@endif
                            @if($item->MONTO_INSOLUTO>=176 && $item->NRO_EXPEDIENTE!='')<button class="btn btn-danger btn-sm" onclick="showCoactivo('{{$item->NRO_PAPELETA}}')">Fraccionar</button>@endif              
                            @if($item->MONTO_INSOLUTO<176 && $item->NRO_EXPEDIENTE=='')<button class="btn btn-info btn-sm" onclick="showContacto('{{$item->NRO_PAPELETA}}')">Consulte aquí</button>@endif             
                        </td>                      
                        <td>{{ $item->NRO_PAPELETA }}</td>
                        <td>{{ $item->fec_papeleta_formateado }}</td>                        
                        <td>{{ $item->COD_INFRACCION }}</td>
                        <td>{{ $item->PLACA }}</td>
                        <td>{{ $item->INFRACTOR }}</td>
                        <td>{{ $item->DES_PROCESO }}</td>
                        <td>{{ $item->DES_MOVIMIENTO }}</td> 
                        <td>{{ $item->NRO_EXPEDIENTE }}</td>                        
                        <td style="text-align: right">{{ $item->MONTO_INSOLUTO }} </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div class="alert alert-primary mt-3" role="alert">
                No hay registros.
            </div>
            @endif

            <div class="modal fade" id="modal1" role="dialog" data-toggle="modal" data-backdrop="static" data-keyboard="false">
                <div class="modal-dialog modal-dialog-centered modal-xl">
                    <div class="modal-content">                        
                        <div class="modal-body p-1 m-0">
                            <iframe                           
                            src=""
                            frameborder="0" 
                            width="100%"                           
                            height="550px"  
                            id="pagina"                        
                            ></iframe>                             
                            <center><button type="button" class="btn" style="background-color:#002940;color:white"
                            onclick="closeModal(1)">Cerrar</button></center>
                        </div>                       
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@section('scripts')
<script>
      
    function show(id){  
        var APP_URL = {!! json_encode(url('/')) !!};
        var url = APP_URL+'/fraccionar-manual?id='+id;
        $('#pagina').attr('src', url)       
        $(`#modal1`).modal();                              
    }

    function showCoactivo(id){  
        var APP_URL = {!! json_encode(url('/')) !!};
        var url = APP_URL+'/fraccionar/coactivo-manual?id='+id;
        $('#pagina').attr('src', url)       
        $(`#modal1`).modal();                              
    }   

    function showContacto(id){  
        var APP_URL = {!! json_encode(url('/')) !!};
        var url = APP_URL+'/fraccionar/contacto?id='+id;
        $('#pagina').attr('src', url)       
        $(`#modal1`).modal();                              
    }

    function closeModal(id){                
        $('#pagina').attr('src', '')
        $(`#modal1`).modal('hide'); 
    }
    
</script>
@endsection
@endsection
