@extends('reporte.apelacion.layouts.app-memorandum')
@component('reporte.apelacion.components.memorandum.header',['periodo'=>$remito->apelacion_periodo->descripcion]) @endcomponent
@section('content')
    
    <div style="width:80%;padding-left:10%">

        <center style="padding-top: 10px;font-size:1rem;font-style:italic">
            <strong><u>{{ $remito->tipo_documento->descripcion }} N° @if($remito->numero_doc!=null || $remito->numero_doc!=''){{ $remito->numero_doc }}@else &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@endif-{{ $remito->periodo }}-{{ $remito->sigla_doc }}</u></strong>
        </center> 
        <br>
        <table style="width: 100%;font-style:italic">            
            <tr>
                <td style="width: 20%">A</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>{{ $remito->destino->empleado_destino->cargo }} {{ $remito->destino->empleado_destino->nombre_completo }}<br>{{ $remito->destino->dependencia->cargo }}
                    </span>                
                </td>
            </tr>
            <tr>
                <td style="width: 20%">DE</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>{{ $remito->empleado_emisor->cargo }} {{ $remito->empleado_emisor->nombre_completo }}<br>{{ $remito->dependencia->cargo }}
                    </span>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">ASUNTO</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        {{ $remito->asunto }}
                    </span>                
                </td>
            </tr>
            <tr>
                <td style="width: 20%">REFERENCIA</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <p>
                        Resolución de Alcaldía N°404-2022-ALC/MPC<br>
                         Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }} (Copia)
    
                        @if(count( $expedientes))
                    
                            @foreach ( $expedientes as $value)
                            Expediente Administrativo N° {{ $value->expediente->sistema_reclamo->NRO_DOC_RECLAMO }} (Copia)
                            @endforeach

                        @endif 
                        Informe N° {{ $remito->observacion }} -MPC/GTT/GGTU (Copia)
                    </p>
                </td>
            </tr>
            <tr>
                <td style="width: 20%">FECHA</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>
                        Callao, {{ $remito->getFechaFormateada($remito->fecha) }}
                    </span>                
                </td>
            </tr>
        </table>       
        <hr>
        <p style="font-size:1rem;font-style:italic;text-align:justify">           
            Tengo el agrado de dirigirme a usted, para saludarlo cordialmente y asimismo, dando cumplimiento a lo dispuesto en la Resolución de Alcaldía N°404-2022-ALC/MPC; se remite a su Despacho, el expediente administrativo de la referencia y sus acumulados de fs. ({{ $remito->folios }}), mediante el cual {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}, interpone recurso de apelación contra la Resolución de Sanción N° {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N' }}, referido a la imposición  de sanciones por infracciones al Reglamento Nacional de Tránsito, en el cual el suscrito ha intervenido en primera instancia como gerente de la Gerencia de Transporte y Tránsito.
        </p> 
        
        <p style="font-size:1rem;font-style:italic;text-align:justify">
            Lo cual se remite para su conocimiento y atención correspondiente.
        </p>        
        <br>
        <br>
        @component('reporte.apelacion.components.memorandum.firma',['firma'=>$remito->apelacion_firma->firma,'inicial'=>$remito->empleado_emisor->inicial]) @endcomponent                
    </div>

@endsection