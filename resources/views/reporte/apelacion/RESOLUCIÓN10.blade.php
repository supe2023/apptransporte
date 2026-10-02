<html>

<head>
    <style>
    p {
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        font-size: 11pt;
        font-style: italic;
    }

    @page {
        margin: 0cm 0cm;
    }

    body {
        margin-top: 3.1cm;
        margin-left: 2.4cm;
        margin-right: 1.7cm;
        margin-bottom: 2cm;
    }

    header {
        position: fixed;
        top: 0cm;
        left: 0cm;
        right: 0cm;
        height: 1cm;
    }

    footer {
        position: fixed;
        bottom: 0cm;
        left: 2.4cm;
        right: 1.7cm;
        height: 2cm;
    }
 
    /* div{page-break-after: always;}div:last-child{page-break-after: never;}*/
    .vistoggtu {
        position: fixed;
        bottom: 450px;
        left: -11px;
        right: 0px;
        height: 91px;
    }

    .vistorghz {
        position: fixed;
        bottom: 100px;
        left: -11px;
        right: 0px;
        height: 101px;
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
    </style> @yield('styles')
</head>

<body> @component('reporte.apelacion.components.resolucion.footer') @endcomponent
    @component('reporte.apelacion.components.resolucion.header',['periodo'=>$remito->apelacion_periodo->descripcion])
    @endcomponent<main>
        <p style="margin: 0px"> @component('reporte.apelacion.components.resolucion.vistoggtu') @endcomponent
            @component('reporte.apelacion.components.resolucion.vistorghz') @endcomponent </p>
        <center>
            <p class="seccion"> <u> <strong>{{$remito->tipo_documento->descripcion}} N°
                        {{$remito->numero_doc}}-{{$remito->periodo}}-{{$remito->sigla_doc}}</strong> </u> </p>
        </center>
        <p style="float:right;"> Callao,{{$remito->getFechaFormateada($remito->fecha)}}</p><br>
        <p class="seccion"> EL GERENTE GENERAL DE TRANSPORTE URBANO DE LA MUNICIPALIDAD PROVINCIAL DEL CALLAO: </p><br>
        <p class="seccion"> <u>VISTO:</u> </p>
        <p class="parrafo">
            @component('reporte.apelacion.components.resolucion.vistoacumulado',['sistema_reclamo'=>$sistema_reclamo,'remito'=>$remito,'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta])
            @endcomponent </p>
        <p class="seccion"> <u>CONSIDERANDO:</u> </p>
        <p class="parrafo"> Que, de acuerdo a lo dispuesto en el Artículo Segundo del Decreto de Alcaldía N°
            01-2019-DA/MPC, de fecha 8 de febrero del 2019, la Gerencia General de Transporte Urbano resolverá en
            segunda instancia los recursos de apelación interpuestos contra las Resoluciones de la Gerencia de
            Transporte y Tránsito referidas a las sanciones administrativas señaladas en el artículo primero del acotado
            Decreto de Alcaldía, quedando con ello agotada la vía administrativa; </p>
        <p class="parrafo"> Que, según el artículo 194° de la Constitución Política del Perú las municipalidades
            provinciales y distritales son los órganos de gobierno local. Tienen autonomía política, económica y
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
            y 304 del T.U.O del Reglamento Nacional de Tránsito – Código de Tránsito aprobado por el Decreto Supremo N°
            016-2009-MTC y sus modificatorias; </p>
        <p class="parrafo"> Que, el numeral 3 del artículo 86° del T.U.O. de la Ley N° 27444 (citado anteriormente),
            señala que son deberes de las autoridades en los procedimientos: “Encauzar de oficio el procedimiento,
            cuando advierta cualquier error u omisión de los administrados, sin perjuicio de la actuación que les
            corresponda a ellos”; por lo que en el presente caso corresponde analizar el expediente del visto como
            recurso de apelación; </p>
        <p class="parrafo"> Que, el artículo 220 del T.U.O. de la Ley N° 27444, Ley del Procedimiento Administrativo
            General (Decreto Supremo N° 004-2019-JUS), establece que el recurso de apelación se interpondrá cuando la
            impugnación se sustente en diferente interpretación de las pruebas producidas o cuando se trate de
            cuestiones de puro derecho, debiendo dirigirse a la autoridad que expidió el acto que se impugna para que se
            eleve lo actuado al superior jerárquico; </p>
        <p class="parrafo"> Que, a mérito del artículo 160° del Decreto Supremo N° 004-2019-JUS que aprueba el Texto
            Único Ordenado de la Ley de Procedimiento Administrativo General - Ley N°27444 (TUO de la Ley 27444); la
            administración puede disponer mediante resolución irrecurrible de oficio o a iniciativa de parte la
            acumulación de los procedimientos en trámite que guarden conexión; y estando a que los expedientes
            @component('reporte.apelacion.components.resolucion.considerando',['sistema_reclamo'=>$sistema_reclamo,'remito'=>$remito])
            @endcomponent ; guardan relación entre sí respecto a la materia y al solicitante; se procede a su
            acumulación; </p>
        <p class="parrafo"> Que, evaluados los actuados, se puede advertir que el recurso de apelación planteado, ha
            sido interpuesto dentro del plazo previsto en el artículo 15° del Decreto Supremo N° 004-2020-MTC que
            aprueba el Reglamento del Procedimiento Administrativo Sancionador Especial de Tramitación Sumaria en
            materia de transporte y tránsito terrestre, y sus servicios complementarios, el mismo que dispone que el
            término para la interposición de los recursos es de quince (15) días hábiles desde su notificación; </p>
        <p class="parrafo"> Que, mediante, Resolución Gerencial de Sanción N°
            {{($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N'}}
            de fecha
            {{($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION):'S/F.'}},
            la Gerencia de Transporte y Tránsito resolvió sancionar administrativamente al administrado por la comisión
            de la infracción de Código {{$papeleta->COD_INFRACCION}}, conforme consta en la Papeleta de Infracción N°
            {{$papeleta->NRO_PAPELETA}} de fecha {{$remito->getFechaFormateada($papeleta->FEC_PAPELETA)}}, impuesta en
            la conducción del vehículo de placa de rodaje N° {{$papeleta->PLACA}}</p>
        <p class="parrafo"> Que, mediante Expediente Administrativo
            @component('reporte.apelacion.components.resolucion.considerando',['sistema_reclamo'=>$sistema_reclamo,'remito'=>$remito])
            @endcomponent
            de visto, el recurrente interpone Recurso de Apelación contra la Resolución Gerencial de Sanción
            N°{{($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$sistema_resolucion_papeleta->resolucion->nro_resolucion_formateado:'S/N'}}
            de fecha
            {{($sistema_resolucion_papeleta && $sistema_resolucion_papeleta->resolucion)?$remito->getFechaFormateada($sistema_resolucion_papeleta->resolucion->FEC_RESOLUCION):'S/F.'}};
        </p>
        <p class="parrafo"> Que, de los actuados, obra la Papeleta de Infracción materia del presente, en donde es de
            verse que, la infracción de tránsito cometida es de Código {{$papeleta->COD_INFRACCION}}, por
            “{{mb_strtolower($papeleta->sistema_infraccion_contenido,'UTF-8')}}”, por detectarse que el vehículo se
            encontraba circulando a la velocidad de
            {{($papeleta->sistema_papeleta_electronica)?$papeleta->sistema_papeleta_electronica->VEL_DETEC:''}}Km/h, por
            {{$papeleta->DIR_LUGAR_INFRACCION}}, cuando en esa zona de la avenida está permitido conducir a una
            velocidad máxima de
            {{($papeleta->sistema_papeleta_electronica)?$papeleta->sistema_papeleta_electronica->VEL_REGLA:''}}Km/h,
            conforme lo establece el inciso {{$remito->inciso}} del artículo 162° del Reglamento Nacional de Transito –
            Código de Tránsito, infracción detectada a través del Equipo de Fiscalización Electrónica conforme lo
            establece el literal a, del inciso 2 del artículo 327° del Decreto Supremo 025-2014-MTC, publicado el 1° de
            Enero del 2015: “para la imposición de la papeleta por infracción detectada la autoridad competente deberá:
            contar con medios electrónicos computarizados u otro tipo de mecanismos tecnológicos debidamente homologados
            y/o calibrados por la autoridad nacional competente, debiendo la citada certificación no ser mayor de un
            año”, en consecuencia queda acreditado que el conductor se encontraba conduciendo el vehículo de placa de
            rodaje {{$papeleta->PLACA}}, por encima de los límites de velocidad establecido en la norma antes glosada;
        </p>
        <p style="margin: 0px"> @component('reporte.apelacion.components.resolucion.vistoggtu') @endcomponent
            @component('reporte.apelacion.components.resolucion.vistorghz') @endcomponent </p>
        <p class="parrafo"> Que, el Equipo de Fiscalización utilizado para la detección de infracción, se encontraba
            dentro del plazo de certificación que señala el INDECOPI (plazo un año), siendo la fecha de infracción el
            {{$remito->getFechaFormateada($papeleta->FEC_PAPELETA)}}, y el equipo de Fiscalización utilizado tiene como
            fecha de certificación metrológica el
            {{($papeleta->sistema_papeleta_electronica)?$remito->getFechaFormateada($papeleta->sistema_papeleta_electronica->FEC_CERTIFICADO):''}};
            asimismo, la citada papeleta de infracción registra los datos del funcionario que detectó la comisión de la
            infracción (Lic. Edgar Arellanos Carrión, Resolución de Alcaldía N° 049-2021-ALC-MPC, incluida la firma
            digital del funcionario); </p>
        <p class="parrafo"> Que siendo así, en el presente caso se dio inicio al procedimiento sancionador con la
            notificación de la papeleta de infracción Nº {{$papeleta->NRO_PAPELETA}} al propietario del vehículo, en su
            domicilio, presumiéndose como responsable administrativo de la infracción detectada, acorde con las
            disposiciones prescritas en el inciso 24.4 del artículo 24° de la Ley General de Transporte y Tránsito
            Terrestre, Ley N° 27181 en concordancia con el segundo considerando del artículo 289° e inciso 329.2 del
            artículo 329° del T.U.O del Reglamento Nacional de Tránsito; siendo que, el numeral 34.1 del artículo 34° de
            la Ley N° 27181, establece que “La transferencia de propiedad y otros actos modificatorios referidos a
            vehículos automotores se formalizara mediante su inscripción en el Registro de Propiedad Vehicular”; </p>
        <p class="parrafo"> Que finalmente, según el citado TUO del Reglamento Nacional de Tránsito artículo 326°
            numeral 2) establece que, cuando se trate de infracciones detectadas mediante medios electrónicos,
            computarizados u otros mecanismos tecnológicos, las papeletas que se impongan por la comisión de
            infracciones de tránsito deben contener lo siguiente: 2.1). Los campos citados en los numerales 1.1, 1.4,
            1.6 y 1.8, además de la descripción del medio probatorio fílmico, fotográfico u otro similar obtenido, el
            mismo que deberá ser legible; por lo que la papeleta de infracción materia del presente, como prueba
            instrumental resulta válida para todos sus efectos; </p>
        <p class="parrafo"> Por lo tanto, la Resolución impugnada se sustenta y se encuentra debidamente motivada por
            las normas referidas anteriormente; </p>
        <p class="parrafo"> Estando a lo expuesto y de conformidad con TUO de la Ley del Procedimiento Administrativo
            General – Ley N° 27444, la Ley Orgánica de las Municipalidades – Ley N° 27972, Decreto Supremo N°
            004-2020-MTC y en uso de las atribuciones delegadas a la Gerencia General de Transporte Urbano mediante
            Decreto de Alcaldía N° 01-2019-DA/MPC de fecha 8 de febrero del 2019; </p>
        <p class="seccion"> <u>SE RESUELVE:</u> </p>
        <p class="parrafo">
            @component('reporte.apelacion.components.resolucion.articulo-primero',['sistema_reclamo'=>$sistema_reclamo,'remito'=>$remito,'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta])
            @endcomponent </p>
        <P class="parrafo"> <strong>ARTÍCULO SEGUNDO.-</strong> Dar por agotada la vía administrativa. </P>
        <P class="parrafo"> <strong>ARTÍCULO TERCERO.-</strong> Encargar a la Gerencia de Transporte y Tránsito el
            cumplimiento de la presente Resolución. </P>
        <P class="parrafo"> <strong>ARTÍCULO CUARTO.- NOTIFICAR </strong> la presente Resolución al administrado en el
            domicilio indicado en vistos de acuerdo a Ley, para su conocimiento y fines que estime pertinente; </P>
        <p style="margin: 0px"> @component('reporte.apelacion.components.resolucion.vistorghz_ult') @endcomponent </p>
        @component('reporte.apelacion.components.resolucion.firma',['firma'=>$remito->apelacion_firma->firma,'inicial'=>$remito->empleado_emisor->inicial])
        @endcomponent
    </main>
</body>

</html>