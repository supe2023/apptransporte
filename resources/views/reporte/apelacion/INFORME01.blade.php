@extends('reporte.apelacion.layouts.app-informe')
@component('reporte.apelacion.components.informe.header',['periodo'=>$remito->apelacion_periodo->descripcion,'fecha'=>$remito->fecha]) @endcomponent
@section('content')


    <?php
    $textInforme = 'conforme lo ordenado en el artículo segundo del Decreto de Alcaldía 001-2019-DA/MPC, publicado en el Diario El Peruano de fecha 08.02.2019';
    if(\Carbon\Carbon::parse($remito->fecha)->format('Y-m-d')>='2023-02-06'){
        $textInforme = 'conforme lo ordenado en el artículo 138 inciso yy) del Reglamento de Organización y Funciones - ROF de la Municipalidad Provincial del Callao, aprobado mediante Ordenanza Municipal N° 004-2023/MPC de fecha 30/01/2023';
    }
    ?>
    
    <div style="width:90%;padding-left:5%">

        <center style="padding-top: 10px;font-size:1rem;font-style:italic">
            <strong>{{ $remito->tipo_documento->descripcion }} N°
                {{ $remito->numero_doc }}-{{ $remito->periodo }}-{{ $remito->sigla_doc }}</strong>
        </center> 
        <br>
        <table style="width: 100%;font-style:italic">            
            <tr>
                <td style="width: 20%">A</td>
                <td style="width: 5%">:</td>
                <td style="width: 75%;padding: 10px;">
                    <span>{{ $remito->destino->empleado_destino->cargo }} {{ $remito->destino->empleado_destino->nombre_completo }}<br>{{ $remito->destino->dependencia->cargo }}
                        {{ ($remito->destino->empleado_des_id == '00009') ? '(e)' : '' }}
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
                        Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }} (Copia)<br> 
                        <strong>{{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }}</strong>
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
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">

            Tengo el agrado de dirigirme a Usted, en relación al asunto de la referencia, para elevar vía bandeja virtual el recurso de apelación; en virtud del artículo 220° del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo General, aprobado mediante D.S. N° 004-2019-JUS, contra la <strong>Resolución Gerencial de Sanción Nº {{ ($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N' }}</strong>, así como todos los actuados que dieron motivo a la expedición de la misma; anexando el Expediente Administrativo N° {{ $remito->reclamo_procesado->nro_reclamo }} (copia)
            @if(count( $remito->expedientes))
                @foreach ( $remito->expedientes as $value)
                    , {{ $value->expediente->sistema_reclamo->NRO_DOC_RECLAMO }} (copia)
                @endforeach
                .
            @else
            .
            @endif
        </p>
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">
            {{ $remito->observacion }}       
        </p>       
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">
            Asimismo, informo que el aludido recurso reúne los requisitos establecidos en los artículos 124° y 221° del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo General, aprobado mediante D.S. N° 004-2019-JUS de fecha 25.01.2019; motivo por el cual, elevo todos los antecedentes ante su despacho, instancia competente para resolver el presente recurso impugnatorio, {{ $textInforme }}.
        </p>
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">
            En complemento, de acuerdo a las coordinaciones correspondientes se precisa la siguiente información:
        </p>
        <p style="font-size:0.9rem;font-style:italic;text-align:justify">
            Estado de la Papeleta: PENDIENTE<br>
            Proceso Administrativo sancionador: VIGENTE
        </p>
        @component('reporte.apelacion.components.informe.firma',['firma'=>$remito->apelacion_firma->firma,'inicial'=>$remito->empleado_emisor->inicial]) @endcomponent
       
    </div>

@endsection