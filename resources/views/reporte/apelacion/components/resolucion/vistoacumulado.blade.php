El Expediente Administrativo N°
@if($sistema_reclamo->sistema_reclamo_administrado->TIP_DOCUMENTO=='002')
    {{ $remito->reclamo_procesado->nro_reclamo }} de fecha {{ $remito->getFechaFormateada($remito->reclamo_procesado->fecha) }}
    
    @if(count( $remito->expedientes))
   
            @foreach ( $remito->expedientes as $value)
            y el Expediente N° {{ $value->expediente->sistema_reclamo->NRO_DOC_RECLAMO }} de fecha
            {{$remito->getFechaFormateada( $value->expediente->sistema_reclamo->FEC_DOC_RECLAMO  )}}
            @endforeach
            
        @else
       
        @endif
    
    , presentado por {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}  identificado con D.N.I. N° {{ $sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO }}, señalando domicilio en {{ $sistema_reclamo->sistema_reclamo_administrado->DIRECCION }} {{ $sistema_reclamo->sistema_reclamo_administrado->ubigeo }}; mediante el cual interpone Recurso de Apelación contra la Resolución Gerencial de Sanción N° {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION.'-MPC-GGTU/GTT':'S/N' }} de fecha {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION):'S/F.' }};
@endif

@if($sistema_reclamo->sistema_reclamo_administrado->TIP_DOCUMENTO!='002')
        {{ $remito->reclamo_procesado->nro_reclamo }} de fecha {{ $remito->getFechaFormateada($remito->reclamo_procesado->fecha) }}
        @if(count( $remito->expedientes))
   
   @foreach ( $remito->expedientes as $value)
   y el Expediente N° {{ $value->expediente->sistema_reclamo->NRO_DOC_RECLAMO }} de fecha
   {{$remito->getFechaFormateada( $value->expediente->sistema_reclamo->FEC_DOC_RECLAMO  )}}
   @endforeach
   
@else

@endif
        
        , presentado por {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}, con R.U.C. N° {{ $sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO }}, representado por {{ $sistema_reclamo->APE_NOM_REPRESENTANTE }} identificado con D.N.I. N° {{ $sistema_reclamo->NRO_DOC_REPRESENTANTE }}, señalando domicilio en {{ $sistema_reclamo->DIR_REPRESENTANTE }} {{ $sistema_reclamo->ubigeo_representante }} ; mediante el cual interpone Recurso de Apelación contra la Resolución Gerencial de Sanción N° {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->NRO_RESOLUCION.'-MPC-GGTU/GTT':'S/N' }} de fecha {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION):'S/F.' }};
@endif