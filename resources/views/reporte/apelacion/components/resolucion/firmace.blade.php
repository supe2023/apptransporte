<table width="100%">
    <tr>
        <td width="60%">            
            <p style="margin:0px;font-size:0.9rem;font-style:italic;font-weight:bold">REGISTRESE, NOTIFIQUESE Y CUMPLASE.</p>    
            <br>        
            <p style="margin:0px;font-size:0.6rem;font-style:italic">Distribución:</p>
            <p style="margin:0px;font-size:0.6rem;font-style:italic">Interesado</p>
            <p style="margin:0px;font-size:0.6rem;font-style:italic">Expediente</p>
            <p style="margin:0px;font-size:0.6rem;font-style:italic">Archivo</p>
            <p style="margin:0px;font-size:0.6rem;font-style:italic">            
                        @if($remito->numero_emision=="0000018694" || $remito->numero_emision=="00000018695" 
            || $remito->numero_emision=="0000018697" || $remito->numero_emision=="0000018812" ||
             $remito->numero_emision=="0000018813" || $remito->numero_emision=="0000018814"
              || $remito->numero_emision=="0000018815" || $remito->numero_emision=="0000018816" )
 
@else
     {{$inicial}}
      
@endif

              </p>
        </td>
        <td width="40%" style="padding-lef:20px; padding-top:2%">
            <center>
                <img style="width:210px;"
                    src="data:image/jpeg;base64,{{ $firma }}" />
            </center>
        </td>
    </tr>
</table>