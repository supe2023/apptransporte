<table width="100%">
    <tr>
        <td width="35%">
            <p style="margin:0px;font-size:13px;margin-bottom:5%">Atentamente,</p>
            <p style="margin:0px;font-size:0.6rem;">{{ $inicial }} @if( $sigla_abg) <span>/ {{ $sigla_abg}} </span> @endif</p>
            <p style="margin:0px;font-size:0.6rem;">Archivo</p>
        </td>
        <td width="65%" >
                <img style="width:200px;height:120px;"
                    src="data:image/jpeg;base64,{{ $firma }}" />

        </td>
    </tr>
</table>