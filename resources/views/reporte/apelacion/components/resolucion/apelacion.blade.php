@foreach ( $remito->getExpedientesCPK() as $value)
    
   @if($value->FILA=='2')   
   {{$value->NRO_DOC_RECLAMO }}
    @endif

 @endforeach


       
     
   
