N° {{ $remito->reclamo_procesado->nro_reclamo }} de fecha {{ $remito->getFechaFormateada($remito->reclamo_procesado->fecha) }}
    
    @if(count( $remito->expedientes))
   
            @foreach ( $remito->expedientes as $value)
            y el Expediente N° {{ $value->expediente->sistema_reclamo->NRO_DOC_RECLAMO }} de fecha
            {{$remito->getFechaFormateada(  $value->expediente->sistema_reclamo->FEC_DOC_RECLAMO  )}}
            @endforeach
            
        @else
       
        @endif 
        El Informe N° 3490-2022 -MPC-GGTU/GTT de fecha 14 de julio del 2022