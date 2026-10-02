    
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
             {{ $value->APE_NOM}}{{$y}}
                
            @endforeach
            
    @else
        <strong>{{ $propietarios[0]->APE_NOM}}</strong>
    @endif



    

 