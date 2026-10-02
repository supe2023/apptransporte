
<strong>ARTICULO PRIMERO.- Declarar INFUNDADO</strong>
@if($sistema_reclamo->sistema_reclamo_administrado->TIP_DOCUMENTO=='002')
        el Recurso de Apelación interpuesto por {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}, contra la Resolución Gerencial de Sanción N° {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N' }} de fecha {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION):'S/F.' }}, por las razones expuestas en la parte considerativa de la presente Resolución.
@endif

@if($sistema_reclamo->sistema_reclamo_administrado->TIP_DOCUMENTO!='002')
    el Recurso de Apelación interpuesto por {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}, representado por {{ $sistema_reclamo->APE_NOM_REPRESENTANTE }}, contra la Resolución Gerencial de Sanción N° {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N' }} de fecha {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION):'S/F.' }}, por las razones expuestas en la parte considerativa de la presente Resolución.
@endif