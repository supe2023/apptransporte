    
    @php
    $contador = count($propietarios);
    $x = 0;
    $y = ' y';
    @endphp
    
    @if($contador>1)
            @foreach ( $propietarios as $value)
            @php $x++; @endphp
            @if($x == $contador)
                @php $y = ''; @endphp
            @endif
             <strong>{{ $value->DIRECCION .' - '.$value->NOM_DISTRITO}}</strong>{{$y}}
                
            @endforeach
            
    @else
        <strong>{{ $propietarios[0]->DIRECCION .' - '.$propietarios[0]->NOM_DISTRITO }}</strong>
    @endif



    

 