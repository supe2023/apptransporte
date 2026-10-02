<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">    
    <title>Reporte</title>
    <link rel="shortcut icon" href="{{ asset('public/img/favicon.ico') }}" />
    <style>
        @page {
            margin: 100px 25px;
        }

        header {
            position: fixed;
            top: -80px;
            left: 0px;
            right: 0px;
            background-color: transparent;
            height: 70px;
        }
        footer {
            position: fixed;
            bottom: -60px;
            left: 0px;
            right: 0px;
            background-color: #ECEFF1;
            height: 50px;
        }
        p {
            font-family: Arial;
        }
        .cabecera {
            font-weight: bold;
            text-align: center;
        }
        .datos{
            text-align: center;
        }
    </style>
</head>

<body>

    <header>
        @component('reporte.tramite.components.header') @endcomponent
    </header>
    
    <main>
        <div style="width:100vh;">                      
            <span style="float:right; width:25%;font-size:0.6rem">
                <span style="float:right;">
                Generado el {{ \Carbon\Carbon::now()->format('d-m-Y h:m:s A') }}  
                </span>
            </span>
        </div>
        <div style="width:100vw;">            
            <br>
            <table style="width: 100%;"  border="1" cellspacing="0" cellpadding="0">            
                <tr>
                    <td colspan="3" style="font-weight: bold;text-align:center">SEGUIMIENTO DEL DOCUMENTO</td>                    
                </tr>
                <tr>
                    <td style="width: 33%" class="cabecera">EXPEDIENTE</td>
                    <td style="width: 33%" class="cabecera" colspan="2">{{  ($remito->expediente)?$remito->expediente->periodo.$remito->expediente->numero_expediente:'S/E' }}</td>                                       
                </tr>
                <tr>
                    <td style="width: 33%" class="cabecera">TIPO DE DOCUMENTO</td>
                    <td style="width: 33%" class="cabecera">NRO.DOCUMENTO</td>
                    <td style="width: 33%" class="cabecera">FECHA Y HORA</td>
                </tr>
                <tr>
                    <td style="width: 33%" class="datos">{{ $remito->tipo_documento->descripcion }}</td>
                    <td style="width: 33%" class="datos">{{ $remito->numero_doc_formateado }}</td>
                    <td style="width: 33%" class="datos">{{ $remito->fecha }}</td>
                </tr> 
                <tr>
                    <td class="cabecera" colspan="3">SOLICITANTE</td>    
                    {{-- GERENCIA / USUARIO INICIO                                                      --}}
                </tr>
                <tr>
                    <td colspan="3" class="datos">{{ ($remito->remitente)?$remito->remitente->full_name.' '.$remito->remitente->documento:$remito->dependencia->descripcion.' / '.$remito->empleado_emi_descripcion  }}</td>                                     
                </tr>
                <tr>
                    <td class="cabecera" colspan="3">ASUNTO</td>                                                         
                </tr>
                <tr>
                    <td colspan="3">{{ $remito->asunto  }}</td>                                     
                </tr>                                
            </table> 
            <br>
            <br>   
            <center>
                <span style="font-weight: bold">MOVIMIENTOS DEL DOCUMENTO</span>
            </center>
            <br>            
            <table style="width: 100%;"  border="1" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td style="width: 5%" class="cabecera">NRO</td>
                        <td style="width: 15%" class="cabecera">FECHA DE DERIVACIÓN</td>
                        <td style="width: 15%" class="cabecera">DOCUMENTO</td>
                        <td style="width: 25%" class="cabecera">ÁREA/USUARIO DESTINO/MOTIVO/ESTADO</td>                        
                        {{-- <td style="width: 15%" class="cabecera"></td> --}}
                    </tr>
                    @foreach ($remitos as $key => $item)
                    <tr>
                        <td class="datos">{{ $key+1 }}</td>
                        <td class="datos">{{ $item->fecha }}</td>
                        <td class="datos">{{ $item->tipo_documento->descripcion }} {{ $item->numero_doc_formateado }}</td>    
                        <td>
                            @foreach ($item->destinos as $destino)
                            <p>{{ $destino->dependencia->descripcion }} - {{ $destino->empleado_destino->nombre_completo }} - {{ ($destino->motivo)?$destino->motivo->descripcion:'S/M' }} - {{ $destino->estado->descripcion }}</p>
                            @endforeach
                        </td>                        
                        {{-- <td class="datos"></td>     --}}
                    </tr>                  
                    @endforeach
                </tbody>
            </table>

            <br>
            <br>
            <center>
                <span style="font-weight: bold">MOVIMIENTOS DE LA REFERENCIA TRÁMITE</span>
            </center>
            <br>            
            <table style="width: 100%;"  border="1" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td style="width: 5%" class="cabecera">NRO</td>
                        <td style="width: 15%" class="cabecera">FECHA DE DERIVACIÓN</td>
                        <td style="width: 15%" class="cabecera">DOCUMENTO</td>
                        <td style="width: 25%" class="cabecera">ÁREA/USUARIO DESTINO/MOTIVO/ESTADO</td>                        
                        {{-- <td style="width: 15%" class="cabecera"></td> --}}
                    </tr>
                    @foreach ($remito->referencias_adicionales as $key => $item)
                    <tr>
                        <td class="datos">{{ $key+1 }}</td>
                        <td class="datos">{{ $item->remito->fecha }}</td>
                        <td class="datos">{{ $item->remito->tipo_documento->descripcion }} {{ $item->remito->numero_doc_formateado }}</td>    
                        <td>
                            @foreach ($item->remito->destinos as $destino)
                            <p>{{ $destino->dependencia->descripcion }} - {{ $destino->empleado_destino->nombre_completo }} - {{ ($destino->motivo)?$destino->motivo->descripcion:'S/M' }} - {{ $destino->estado->descripcion }}</p>
                            @endforeach
                        </td>                        
                        {{-- <td class="datos"></td>     --}}
                    </tr>                  
                    @endforeach
                </tbody>
            </table>

            <br>
            <br>
            <center>
                <span style="font-weight: bold">MOVIMIENTOS DE LA REFERENCIA APELACIÓN</span>
            </center>
            <br>            
            <table style="width: 100%;"  border="1" cellspacing="0" cellpadding="0">
                <tbody>
                    <tr>
                        <td style="width: 5%" class="cabecera">NRO</td>
                        <td style="width: 15%" class="cabecera">FECHA DE DERIVACIÓN</td>
                        <td style="width: 15%" class="cabecera">DOCUMENTO</td>
                        <td style="width: 25%" class="cabecera">ÁREA/USUARIO DESTINO/MOTIVO/ESTADO</td>                        
                        {{-- <td style="width: 15%" class="cabecera"></td> --}}
                    </tr>
                    @foreach ($remito->referencias_apelaciones as $key => $item)
                    <tr>
                        <td class="datos">{{ $key+1 }}</td>
                        <td class="datos">{{ $item->apelacion->fecha }}</td>
                        <td class="datos">{{ $item->apelacion->tipo_documento->descripcion }} {{ $item->apelacion->numero_doc }}-{{ $item->apelacion->periodo }}-{{ $item->apelacion->sigla_doc }}</td>    
                        <td>
                            @foreach ($item->apelacion->destinos as $destino)
                            <p>{{ $destino->dependencia->descripcion }} - {{ $destino->empleado_destino->nombre_completo }} - {{ ($destino->motivo)?$destino->motivo->descripcion:'S/M' }} - {{ $destino->estado->descripcion }}</p>
                            @endforeach
                        </td>                        
                        {{-- <td class="datos"></td>     --}}
                    </tr>                  
                    @endforeach
                </tbody>
            </table>

        </div>
    </main>
</body>
</html>