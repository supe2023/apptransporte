
@foreach ( $remito->getExpedientesCPK() as $value)

   @if($value->FILA=='1')   
   Que con fecha  
   {{$value->FECHA_LARGA }} 
   el administrado {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}
, presenta sus descargos a la citada papeleta de infracción dentro del plazo de cinco (05) días hábiles, mediante Expediente Administrativo N°
 {{$value->NRO_DOC_RECLAMO }};
   @endif

 @endforeach
    
    