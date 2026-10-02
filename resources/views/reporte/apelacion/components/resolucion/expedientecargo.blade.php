
@if($remito->tipo=='09'  || $remito->tipo=='10'  || $remito->tipo=='17'  || $remito->tipo=='18' || $remito->tipo=='19' || $remito->tipo=='20' || $remito->tipo=='21' || $remito->tipo=='22'  || $remito->tipo=='41' || $remito->tipo=='42' || $remito->tipo=='00'  )

    Expedientes Administrativos N°{{ $remito->reclamo_procesado->nro_reclamo }}


    @if (count($remito->expedientes))
    @foreach ($remito->expedientes as $value)
        / N° {{ $value->expediente->sistema_reclamo->NRO_DOC_RECLAMO }}
    @endforeach
    @else

    @endif

@else
    Expediente Administrativo N°{{ $remito->reclamo_procesado->nro_reclamo }}
@endif
