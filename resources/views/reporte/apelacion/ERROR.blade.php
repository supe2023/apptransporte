<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>

<style>
    body {
        border: 0px;
        padding: 0px;
    }

    p {
        font-family: Arial;
    }

    .text {
        font-size: 0.9rem;
    }
    
    header {
        position: fixed;
        top: 0.4cm;
        left: 2cm;
        right: 0cm;
        height: 3cm;
        font-family: 'Arial';
    }

    footer {
        position: fixed;
        bottom: 0cm;
        left: 2.5cm;
        right: 2.5cm;
        height: 2.2cm;
        width: 100%;
    }

    .cuadro{
        width: 100%;
        height: 700px;
        border: 2px solid #000;
        margin-top:20%;
        display: inline-block;
        position: absolute;
    }

    .titulo{
        padding-top: 10px;
        font-size: 24px;
        font-weight: 600;
        margin: 20px;
        
    }

    .datos{
        margin: 20px 20px;
        position: relative;
    }

    .v_titulo{
        font-size: 18px;
        font-weight: 600;
    }

    .variables{
        position: relative;
        padding: 1%;
    }

    .v_llave{
        color: #4F4D4B;
        font-size: 14px;
        font-weight: 700;
    }

    .v_dato{
        color: #7C7B7A;
        font-size: 14px;
        font-weight: 200;
        font-family: Italic;
    }

    

</style>

<body>

    @component('reporte.apelacion.components.resolucion.nuevofooter')
    @endcomponent
    @component('reporte.apelacion.components.resolucion.nuevoheader', [
        'periodo' => $remito->apelacion_periodo->descripcion,
        'remito' => $remito,
    ])
    @endcomponent

    <main>
        <div class="cuadro">
            <br/>
            <span class="titulo">Observaciones en plantilla</span>
            <div class="datos">
                <span class="v_titulo">Variables o datos:</span>

                <div class="variables">
                    <span class="v_llave">NUMERO EXPEDIENTE:</span>
                    <span class="v_dato">{{ $remito->reclamo_procesado->nro_reclamo }}</span>
                </div>

                <div class="variables">
                    <span class="v_llave">NOMBRE SOLICITANTE:</span>
                    <span class="v_dato"> {{ $sistema_reclamo->sistema_reclamo_administrado->APE_NOM }} </span>
                </div>

                <div class="variables">
                    <span class="v_llave">DOCUMENTO SOLICITANTE:</span>
                    <span class="v_dato"> {{ $sistema_reclamo->sistema_reclamo_administrado->NRO_DOCUMENTO }} </span>
                </div>

                <div class="variables">
                    <span class="v_llave">DIRECCION SOLICITANTE:</span>
                    <span class="v_dato"> {{ $sistema_reclamo->sistema_reclamo_administrado->DIRECCION }} </span>
                </div>

                <div class="variables">
                    <span class="v_llave">UBIGEO SOLICITANTE:</span>
                    <span class="v_dato"> {{ $sistema_reclamo->sistema_reclamo_administrado->ubigeo  }} </span>
                </div>

                <div class="variables">
                    <span class="v_llave">CANTIDAD PROPIETARIOS:</span>
                    <span class="v_dato"> {{ count($propietarios) }}</span>
                </div>

                @php
                    $prop = count($propietarios);
                @endphp


                @if($prop!=0)
                    @if($prop==1)

                        <div class="variables">
                            <span class="v_llave">NOMBRE PROPIETARIO 1:</span>
                            <span class="v_dato">{{ $propietarios[0]->APE_NOM }}</span>
                        </div>

                        <div class="variables">
                            <span class="v_llave">DIRECCION PROPIETARIO 1:</span>
                            <span class="v_dato">{{ $propietarios[0]->DIRECCION }}</span>
                        </div>

                        <div class="variables">
                            <span class="v_llave">UBIGEO PROPIETARIO 1:</span>
                            <span class="v_dato">{{ $propietarios[0]->NOM_DISTRITO.' - '.$propietarios[0]->NOM_PROVINCIA }}</span>
                        </div>

                        

                    @else
                        @foreach ($propietarios as $key => $value)

                            <div class="variables">
                                <span class="v_llave">NOMBRE PROPIETARIO {{ $key }}:</span>
                                <span class="v_dato">{{ $value->APE_NOM }}</span>
                            </div>

                            <div class="variables">
                                <span class="v_llave">DIRECCION PROPIETARIO {{ $key }}:</span>
                                <span class="v_dato">{{ $value->DIRECCION }}</span>
                            </div>

                            <div class="variables">
                                <span class="v_llave">UBIGEO PROPIETARIO {{ $key }}:</span>
                                <span class="v_dato">{{ $value->NOM_DISTRITO.' - '. $value->NOM_PROVINCIA }}</span>
                            </div>
                        @endforeach
                    @endif
                
                @else

                    <div class="variables">
                        <span class="v_llave">PROPIETARIOS:</span>
                        <span class="v_dato">No existen propietarios en el controlPK</span>
                    </div>

                @endif

                <div class="variables">
                    <span class="v_llave">CANTIDAD NOTIFICACIONES PAPELETA:</span>
                    <span class="v_dato">{{ $notificacion_papeleta }}</span>
                </div>

                <div class="variables">
                    <span class="v_llave">FECHA NOTIFICACION PAPELETA:</span>
                    <span class="v_dato">{{ $fec_noti_pap }}</span>
                </div>

                <div class="variables">
                    <span class="v_llave">CANTIDAD NOTIFICACIONES SANCION:</span>
                    <span class="v_dato"> {{ $notificacion_resolucion }} </span>
                </div>

                <div class="variables">
                    <span class="v_llave">FECHA NOTIFICACION SANCION:</span>
                    <span class="v_dato">{{ $fec_noti_res }}</span>
                </div>

            </div>
        </div>
    </main>

</body>

</html>