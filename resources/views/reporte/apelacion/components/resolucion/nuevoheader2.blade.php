<header>
    @php
        $anio = \Carbon\Carbon::parse($remito->fecha)->format('Y');
    @endphp
    <div style="width:100%;">
        <table>
            <tr>
                <td colspan="3" style="text-align: center;padding-right: 7px;width: 10%;padding-top: 20px;">
                    <img width="200" height="70" src="{{ $rutaimg }}" alt="logo" />
                </td>
                <td style="padding-right:15% ;vertical-align: initial;padding-top: 20px; width: 100%;">

                    <table style="width: inherit;">
                        <tr>
                            <td style="text-align: left; padding-bottom: 2px; margin-right:25px; letter-spacing:-1.5px ;font-size: 14px; font-family:'helvetica'; font-weight:bolder;line-height:1.1;text-shadow: 1px  0px 3px black,
                            0px  3px 0px black,
                            -3px  0px 0px black,
                            0px -3px 0px black;">
                                ÓRGANO DESCONCENTRADO DEL SISTEMA DE SERVICIOS DE TRÁNSITO, TRANSPORTE Y MOVILIDAD URBANA</td>
                        </tr>
                        <tr>
                            <td style="text-align: left; margin-top: -12px; margin-right:35px ;letter-spacing:-0.5px ;font-size: 12px; font-family:'helvetica'; font-weight:'normal';line-height:1.1;">
                                GERENCIA DE FISCALIZACIÓN Y TRANSPORTE</td>
                        </tr>

                    </table>
                </td>
            </tr>
        </table>
        <br/>
        <table style="width: 100%;">

            @if ($anio == 2023)
                <tr>
                    <td
                        style="font-family: 'helvetica'; font-size: 13px; text-align: left; padding-left: 20%; font-size: 12px;line-height:80%;">
                        &quot;Decenio de la Igualdad de Oportunidades para mujeres y hombres &quot;</td>
                </tr>
            @endif
            @if ($anio == 2024)
                <tr style="font-family: 'helvetica';">
                    <td
                        style="font-family: 'helvetica'; font-size: 12px; text-align: center;padding-left: 20%;padding-right: 20%;padding-bottom: 10px;line-height:80%;">
                        {{ $periodo }}</td>
                </tr>
            @else
                <tr style="font-family: 'helvetica';">
                    <td
                        style="font-family: 'helvetica'; text-align: center; width: 100%;padding-right: 10%;  font-size: 12px;padding-bottom: 10px;line-height:80%;">
                        {{ $periodo }}</td>
                </tr>
            @endif

        </table>

        <table style="width: 100%;">
            <tr>
                <td
                    style="font-family: 'helvetica';font-weight: bolder; font-size: 13px; text-align: left; padding-left: 10%;  font-size: 16px; text-decoration: underline;">
                    RESOLUCIÓN GERENCIAL N°
                    {{ $remito->numero_doc }}-{{ $remito->getAniobyFecha($remito->fecha) . $remito->getSiglasByFechaGerencia($remito->fecha) }}
                </td>
            </tr>

        </table>
        <table style="width: 100%; margin-top:10px; ">
            <tr>
                <td
                    style="text-align: right; font-family: 'helvetica'; text-align: center; padding-left: 46%; font-size: 15px; font-weight:bold;">
                    Callao, {{ $remito->getFechaFormateada($remito->fecha) }}</td>
            </tr>
        </table>
    </div>


</header>
