<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>@yield('styles')<style>
/* body{border: 0px; padding: 0px;}*/
p {
    font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
    font-size: 11pt;
    font-style: italic;
}

@page {
    margin: 0cm 0cm;
}

body {
    margin-top: 3.5cm;
    margin-left: 2.5cm;
    margin-right: 2.5cm;
    margin-bottom: 2cm;
}

header {
    position: fixed;
    top: 0.4cm;
    left: 0cm;
    right: 0cm;
    height: 3cm;
}

footer {
    position: fixed;
    bottom: 0cm;
    left: 2.5cm;
    right: 2.5cm;
    height: 2.5cm;
    width: 100%;
}

/* div{page-break-after: always;}div:last-child{page-break-after: never;}*/
.vistoggtu {
    position: fixed;
    bottom: 440px;
    left: -11px;
    right: 0px;
    height: 95px;
}

.vistorghz {
    position: fixed;
    bottom: 120px;
    left: -11px;
    right: 0px;
    height: 105px;
}

/* main{width:82%; padding-left:10%;}*/
p.parrafo {
    text-align: justify;
}

p.seccion {
    font-weight: bold;
}

/* .pagenum:before{content: counter(page);}*/
.ajuste {
    margin-top: 0px;
    margin-bottom: 8.5px;
}

.vistorghz_ult {
    position: fixed;
    left: -11px;
    right: 0px;
    height: 100px;
    top: 650px;
}

.page_break {
    page-break-before: always;
} 
</style>

<body>@component('reporte.apelacion.components.resolucion.footer') @endcomponent
    @component('reporte.apelacion.components.resolucion.header',['periodo'=>$remito->apelacion_periodo->descripcion])
    @endcomponent<main>
        <p style="margin: 0px"> @component('reporte.apelacion.components.resolucion.vistoggtu') @endcomponent
            @component('reporte.apelacion.components.resolucion.vistorghz') @endcomponent </p>
        <center>
            <p class="seccion"> <u> <strong>{{$remito->tipo_documento->descripcion}} N°
                        {{$remito->numero_doc}}-{{$remito->periodo}}-{{$remito->sigla_doc}}</strong> </u> </p>
        </center>
        <p style="float:right;"> Callao, {{$remito->getFechaFormateada($remito->fecha)}}</p><br>
        <p class="seccion"> EL GERENTE GENERAL DE TRANSPORTE URBANO DE LA MUNICIPALIDAD PROVINCIAL DEL CALLAO: </p>
        <p class="seccion"> <u>VISTO:</u> </p>
        <p class="parrafo">
            @component('reporte.apelacion.components.resolucion.visto',['sistema_reclamo'=>$sistema_reclamo,'remito'=>$remito,'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta])
            @endcomponent </p>
        <p class="seccion"> <u>CONSIDERANDO:</u> </p>
        <p class="parrafo"> Que, de acuerdo a lo dispuesto en el Artículo Segundo del Decreto de Alcaldía N°
            01-2019-DA/MPC, de fecha 8 de febrero del 2019, la Gerencia General de Transporte Urbano resolverá en
            segunda instancia los recursos de apelación interpuestos contra las Resoluciones de la Gerencia de
            Transporte y Tránsito referidas a las sanciones administrativas señaladas en el artículo primero del acotado
            Decreto de Alcaldía, quedando con ello agotada la vía administrativa; </p>
        <p class="parrafo"> Que, según el artículo 194° de la Constitución Política del Perú las Municipalidades
            Provinciales y Distritales son los órganos de gobierno local. Tienen autonomía política, económica y
            administrativa en los asuntos de su competencia; </p>
        <p class="parrafo"> Que, de conformidad con el artículo II de la Ley Orgánica de Municipalidades - Ley N° 27972,
            los gobiernos locales gozan de autonomía política, económica y administrativa en los asuntos de su
            competencia. La autonomía que la Constitución Política del Perú establece para las municipalidades radica en
            la facultad de ejercer actos de gobierno, administrativos y de administración, con sujeción al ordenamiento
            jurídico; </p>
        <p class="parrafo"> Que, esta Corporación Edil, es la autoridad competente en materia de transporte y tránsito,
            teniendo dentro de sus atribuciones, competencia normativa, de gestión y fiscalización, y de esta última
            supervisar, detectar infracciones e imponer sanciones por incumplimiento de los dispositivos legales
            vinculados al transporte y tránsito terrestre, de conformidad con lo dispuesto en el literal l) del numeral
            17.1 del artículo 17° de la Ley General de Transporte y Tránsito Terrestre, Ley N° 27181, y los artículos 5°
            y 304 del Código de Tránsito; </p>
        <p class="parrafo"> Que, el numeral 3 del artículo 86° del T.U.O. de la Ley N° 27444 (citado anteriormente),
            señala que son deberes de las autoridades en los procedimientos: “Encauzar de oficio el procedimiento,
            cuando advierta cualquier error u omisión de los administrados, sin perjuicio de la actuación que les
            corresponda a ellos”; por lo que en el presente caso corresponde analizar el expediente del visto como
            recurso de apelación; </p>
        <p class="parrafo"> Que, el artículo 220 del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo General(Decreto Supremo N° 004-2019-JUS), establece que el recurso de apelación se interpondrá cuando la impugnación se sustente en diferente interpretación de las pruebas producidas o cuando se trate de cuestiones de puro derecho, debiendo dirigirse a la autoridad que expidió el acto que se impugna para que se eleve lo actuado al superior jerárquico; </p>
        <p style="margin: 0px"> @component('reporte.apelacion.components.resolucion.vistoggtu') @endcomponent
            @component('reporte.apelacion.components.resolucion.vistorghz') @endcomponent </p>
        <p class="parrafo"> Que, evaluados los actuados, se puede advertir que el recurso de apelación planteado, ha
            sido interpuesto dentro del plazo previsto en el artículo 15° del Decreto Supremo N° 004-2020-MTC que
            aprueba el Reglamento del Procedimiento Administrativo Sancionador Especial de Tramitación Sumaria en
            materia de transporte y tránsito terrestre, y sus servicios complementarios, el mismo que dispone que el
            término para la interposición de los recursos es de quince (15) días hábiles desde su notificación; </p>
        <p class="parrafo"> Que, mediante, Resolución Gerencial de Sanción N°
            {{($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N'}}
            de fecha
            {{($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION):'S/F.'}},
            la Gerencia de Transporte y Tránsito resolvió sancionar administrativamente al recurrente por la comisión de
            la infracción de Código {{$papeleta->COD_INFRACCION}}, conforme consta en la Papeleta de Infracción N°
            {{$papeleta->NRO_PAPELETA}} de fecha {{$remito->getFechaFormateada($papeleta->FEC_PAPELETA)}}, impuesta en
            la conducción del vehículo de placa de rodaje N° {{$papeleta->PLACA}}; </p>
        <p class="parrafo"> Que, mediante Expediente Administrativo N° {{$remito->reclamo_procesado->nro_reclamo}} de
            fecha {{$remito->getFechaFormateada($remito->reclamo_procesado->fecha)}} de visto, el recurrente interpone
            Recurso de Apelación contra la Resolución Gerencial de Sanción N°
            {{($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N'}}
            de fecha
            {{($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION):'S/F.'}};
        </p>
        <p class="parrafo"> Que, obra en los actuados la papeleta de infracción en cuestión, en donde es de verse que,
            la infracción es de Código {{$papeleta->COD_INFRACCION}}, por
            “{{mb_strtolower($papeleta->sistema_infraccion_contenido,'UTF-8')}}”, tipificada en el Cuadro de
            Tipificación, Sanciones y Medidas Preventivas Aplicables a las Infracciones de Tránsito Terrestre - Anexo I
            del Reglamento Nacional de Transito - Código de Tránsito; en consecuencia, queda acreditado que el vehículo
            de placa de rodaje {{$papeleta->PLACA}} se encontraba contraviniendo la norma antes glosada; </p>
        <p class="parrafo"> Que asimismo, la citada papeleta de infracción registra los datos de la autoridad que
            detectó la comisión de la infracción
            ({{($papeleta->sistema_autoridad)?$papeleta->sistema_autoridad->APE_NOM:''}}
            {{($papeleta->sistema_autoridad)?$papeleta->sistema_autoridad->CODIGO:$remito->autoridad}},
            incluida la firma de la autoridad); </p>
        <p class="parrafo"> Que de conformidad con lo dispuesto en el inciso 1 del artículo 24° de la Ley General de
            Transporte y Tránsito Terrestre N° 27181, concordante con lo prescrito en el primer párrafo del artículo
            289° del T.U.O del Reglamento Nacional de Transito-Código de Transito aprobado mediante D.S N° 016-2009-MTC,
            establecen que “el conductor de un vehículo es responsable administrativamente de las infracciones de
            tránsito y del transporte vinculadas a su propia conducta durante la circulación”; </p>
        <p class="parrafo"> Que, el Artículo 19° de la Ley General de Transporte y Tránsito Terrestre-Ley N° 27181,
            establece sobre la competencia de la Policía Nacional del Perú, que es la autoridad responsable de
            fiscalizar el cumplimiento el cumplimiento de las normas de tránsito por parte de los usuarios de la
            infraestructura vial y de los prestadores de transporte, a nivel nacional; asimismo brinda el apoyo de la
            fuerza pública a las autoridades competentes y a los concesionarios a cargo de la administración de
            infraestructura de transporte de uso público, cuando le sea requerido; </p>
        <p class="parrafo"> Que, en ejercicio de esta facultad conferida, y en pleno uso de sus funciones asignadas, el
            efectivo policial al verificar la comisión de la infracción mencionada mediante acciones de control en la
            vía pública, procedió a levantar la denuncia o Papeleta por comisión de la infracción de conformidad con lo
            establecido en el primer y segundo considerando del Artículo 324° del Reglamento Nacional de Transito; </p>
        <p class="parrafo"> Que el inciso 327.1 del Artículo 327° de la norma acotada precisa el procedimiento para el
            levantamiento de la Papeleta por la infracción detectada en acción de control en la vía pública, para tal
            caso el efectivo de la Policía Nacional del Perú interviniente debe ordenar al conductor que detenga el
            vehículo. Acto seguido, se debe acercar a la ventanilla del lado del conductor a fin de solicitarle la
            documentación referida en el artículo 91 del Reglamento mencionado, e Indicar al conductor el código y
            descripción de la(s) infracción(es) detectada(s); una vez concluida procede a devolver los documentos al
            conductor, conjuntamente con la copia de la papeleta, concluida la intervención. Asimismo, deja constancia
            del hecho en la papeleta, en caso la persona intervenida se niegue a firmar la misma. En ambos casos se
            entenderá debidamente notificada la papeleta de infracción al conductor; </p>
        <p class="parrafo"> Por lo tanto, la Resolución impugnada se sustenta y se encuentra debidamente motivada por
            las normas referidas anteriormente; </p>
        <p class="parrafo"> Estando a lo expuesto y de conformidad con TUO de la Ley del Procedimiento Administrativo
            General – Ley N° 27444, la Ley Orgánica de las Municipalidades – Ley N° 27972, Decreto Supremo N°
            004-2020-MTC y en uso de las atribuciones delegadas a la Gerencia General de Transporte Urbano mediante
            Decreto de Alcaldía N° 01-2019-DA/MPC de fecha 8 de febrero del 2019; </p>
        <p style="margin: 0px"> @component('reporte.apelacion.components.resolucion.vistorghz_ult') @endcomponent </p>
        <p class="seccion"> <u>SE RESUELVE:</u> </p>
        <p class="parrafo">
            @component('reporte.apelacion.components.resolucion.articulo-primero',['sistema_reclamo'=>$sistema_reclamo,'remito'=>$remito,'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta])
            @endcomponent </p>
        <P class="parrafo"> <strong>ARTÍCULO SEGUNDO.-</strong> Dar por agotada la vía administrativa. </P>
        <P class="parrafo"> <strong>ARTÍCULO TERCERO.-</strong> Encargar a la Gerencia de Transporte y Tránsito el
            cumplimiento de la presente Resolución. </P>
        <P class="parrafo"> <strong>ARTÍCULO CUARTO.- NOTIFICAR </strong> la presente Resolución al administrado en el
            domicilio indicado en vistos de acuerdo a Ley, para su conocimiento y fines que estime pertinente; </P>
        @component('reporte.apelacion.components.resolucion.firma',['firma'=>$remito->apelacion_firma->firma,'inicial'=>$remito->empleado_emisor->inicial])
        @endcomponent
    </main>
</body>

</html>