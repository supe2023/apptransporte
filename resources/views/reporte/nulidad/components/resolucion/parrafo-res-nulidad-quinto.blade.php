@php
$contador = count($propietarios);
$x = 0;
$y = ' y';
@endphp

@if($contador>1)
        @foreach ( $propietarios as $item => $value)
            @php $x++; @endphp
            @if($x == $contador)
                @php $y = ''; @endphp
            @endif

            @if($item >= '1')

                <strong>{{ $value->APE_NOM }}</strong> a su
                domicilio registrado en RENIEC, sito en
                <strong>{{ $value->DIRECCION . ' ' . $value->NOM_DISTRITO . ' - ' . $value->NOM_DEPARTAMENTO }}</strong> {{$y}}
            @endif
        @endforeach
        
@else
    <strong>{{ $propietarios[0]->APE_NOM }}</strong>
@endif





