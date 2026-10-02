@foreach ( $remito->getExpedientesCPK() as $value)
    
   @if($value->FILA=='1')   
   {{$value->NRO_DOC_RECLAMO }}
    @endif

 @endforeach


       
     
   
