@if($remito->numero_emision=="0000018694" || $remito->numero_emision=="00000018695" || $remito->numero_emision=="0000018697" || $remito->numero_emision=="0000018812" || $remito->numero_emision=="0000018813" || $remito->numero_emision=="0000018814" || $remito->numero_emision=="0000018815" || $remito->numero_emision=="0000018816" )
 {!!$remito->observacion_fecha_blanco!!}
@else
       {{($remito)?$remito->getFechaFormateada($remito->fecha):''}}
      
@endif