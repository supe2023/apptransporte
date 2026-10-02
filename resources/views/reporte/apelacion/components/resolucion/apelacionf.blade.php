@foreach ( $remito->getExpedientesCPK() as $value)
    
   @if($value->FILA=='2')   
   {{$value->NRO_DOC_RECLAMO }} de fecha {{$value->FECHA_LARGA }}
   @if($value->item!='1') y @endif
    @endif

 @endforeach


       
     
   
