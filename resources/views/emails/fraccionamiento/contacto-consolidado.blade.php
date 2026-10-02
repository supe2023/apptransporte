<div>
    <center>
        <table border="1" cellspacing="0" width="100%">
            <tbody>
                <tr>
                    <td colspan="9" style="font-weight: bold;background-color:red;color:white">
                        <center>
                            <span style="font-size: 1.2rem">CTC - CONTACTO CONSOLIDADO {{ date('d/m/Y') }}</span>
                        </center>
                    </td>
                </tr>

                <tr style="font-weight: bold;font-size: 0.9rem">
                    <td>FECHA HORA</td>
                    <td>PAPELETA</td>
                    <td>MENSAJE</td>                    
                </tr>
                @foreach ($data as $value)
                    <tr style="font-size: 0.8rem">                        
                        <td>{{ $value->fecha_hora }}</td>
                        <td>{{ $value->papeleta->NRO_PAPELETA }}</td>
                        <td>{{ $value->mensaje }}</td>                        
                    </tr>
                @endforeach               
            </tbody>
        </table>
    </center>
</div>