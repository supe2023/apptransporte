    
    @php
    $contador = count($propietarios);
    $x = 0;
    $y = 'y';
    @endphp
    
    @if($contador>1)
    referidos a 
            @foreach ( $propietarios as $value)
            @php $x++; @endphp
            @if($x == $contador)
                @php $y = ''; @endphp
            @endif
             <strong>{{ trim($value->APE_NOM)}}</strong>, con domicilio en {{ $value->DIRECCION." - ".$value->NOM_DISTRITO}} {{$y}}
                
            @endforeach
            
    @else
        referido a 
        <strong>{{ trim($propietarios[0]->APE_NOM)}}</strong>, con domicilio en {{ $propietarios[0]->DIRECCION." - ".$propietarios[0]->NOM_DISTRITO}}
    @endif



    

 