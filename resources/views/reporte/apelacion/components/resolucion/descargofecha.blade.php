@foreach ( $remito->getExpedientesCPK() as $value)
    
   @if($value->FILA=='1')   
   {{$value->FECHA_LARGA }}
    @endif

 @endforeach


       
     
   
