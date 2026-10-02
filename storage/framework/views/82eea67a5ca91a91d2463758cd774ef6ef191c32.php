  
<?php $__env->startComponent('reporte.nulidad.components.informe.header',['periodo'=>$remito->apelacion_periodo->descripcion]); ?> <?php echo $__env->renderComponent(); ?>
<?php $__env->startSection('content'); ?> 

<div style="font-family:Arial Narrow; width:90%; padding-left:5%; font-size: 0.75rem;">
<center style="padding-top: 10px;font-size:1rem;font-style:italic">
        <strong><?php echo e($remito->tipo_documento->descripcion); ?> N°
            <?php echo e($remito->numero_doc); ?>-<?php echo e($remito->periodo); ?>-GGTU-GTT</strong>
           
    </center>
    <br>

    <table cellpadding="1" cellspacing="1" style="width:100%; ">
        <tbody>
            <tr>
                <td valign="top"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>A&nbsp;</strong></em></span></td>
                <td valign="top"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>:</strong></em></span></td>
                <td>  <span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>
                <?php echo e($remito->destino->empleado_destino->cargo); ?> <?php echo e($remito->destino->empleado_destino->nombre_completo); ?><br>
                <strong>
                <?php echo e($remito->destino->dependencia->cargo); ?>

                </strong>

                </span></td>
            </tr>
            <tr>
                <td valign="top"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>DE</strong></em></span></td>
                <td valign="top"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>:</strong></em></span></td>
                <td><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><?php echo e($remito->empleado_emisor->cargo); ?> <?php echo e($remito->empleado_emisor->nombre_completo); ?><br>
               <strong>
               <?php echo e($remito->dependencia->cargo); ?>

               </strong>
                
            
            </em></span></td>
            </tr>
            <tr>
                <td valign="top"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>SUMILLA</strong></em></span></td>
                <td valign="top"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>:</strong></em></span></td>
                <td><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>
                    Nulidad de Oficio de Resolución Gerencial N° <?php echo e($remito->getDatosPapeletaCPK('RS')); ?></em> </span></td>
            </tr>

            <tr>
                <td><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>FECHA</strong></em></span></td>
                <td><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>:</strong></em></span></td>
                <td><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>&nbsp;<strong>Callao, <?php echo e($remito->getFechaFormateada($remito->fecha)); ?></strong></em></span></td>
            </tr>
        </tbody>
    </table>


    <hr />
    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>
        Por medio del presente, tengo el agrado de dirigirme a usted para expresarle un cordial saludo 
        y emitir informe legal respecto de la declaraci&oacute;n de nulidad de oficio de la Resoluci&oacute;n
         Gerencial N°<?php echo e($remito->getDatosPapeletaCPK('RS')); ?> de fecha <?php echo e($remito->getDatosPapeletaCPK('FRS')); ?>.</em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>I.&nbsp; &nbsp;</strong><u><strong>BASE LEGAL:&nbsp;</strong></u></em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>-&nbsp;</strong>Ley N&ordm; 27181 del art&iacute;culo 17, del numeral 17.1, del literal l) de la Ley General de Transporte y Tr&aacute;nsito Terrestre.<br />
- Decreto Supremo N&deg; 016-2009-MTC y sus modificatorias (en adelante C&oacute;digo de Tr&aacute;nsito).<br />
- Texto &Uacute;nico Ordenado de la Ley del Procedimiento Administrativo General, Decreto Supremo N&ordm; 004-2019-JUS (en adelante T.U.O. de la LPAG):<br />
&nbsp; &nbsp; &nbsp;a)&nbsp;&nbsp; &nbsp;Numeral 5 del art&iacute;culo 3&ordm;&nbsp;<br />
&nbsp; &nbsp; &nbsp;b)&nbsp;&nbsp; &nbsp;Numeral 2 del art&iacute;culo 10&ordm;</em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>II.&nbsp; </strong><u><strong>ANTECEDENTES:</strong></u></em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>Que, la Entidad Edil en el marco de sus facultades de control, supervisi&oacute;n, fiscalizaci&oacute;n y gesti&oacute;n administrativa, emiti&oacute; 
        la Resoluci&oacute;n Gerencial
         N°<?php echo e($remito->getDatosPapeletaCPK('RS')); ?> de fecha <?php echo e($remito->getDatosPapeletaCPK('FRS')); ?>, mediante la cual sancion&oacute; a <strong>
             <?php echo e($remito-> getPropietariosCPK('PPRO')); ?></strong> y <strong><?php echo e($remito-> getPropietariosCPK('OPRO')); ?></strong> al pago de la multa equivalente al <?php echo e($remito->getDatosPapeletaCPK('PORC')); ?>

          de la UIT vigente a la fecha de cancelaci&oacute;n, por la infracci&oacute;n administrativa de c&oacute;digo 
         <?php echo e($remito->getDatosPapeletaCPK('INFRAC')); ?>

        , levantada con la Papeleta de Infracci&oacute;n N&deg; <?php echo e($remito->getDatosPapeletaAR('NRO')); ?>, en la conducci&oacute;n de veh&iacute;culo de placa rodaje 
        <?php echo e($remito->getDatosPapeletaAR('PL')); ?>

        .</em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>Que, de la revisi&oacute;n del expediente administrativo se ha observado que la Papeleta de Infracci&oacute;n N&deg; 
    <?php echo e($remito->getDatosPapeletaAR('NRO')); ?>

    
    , 
        el Informe Final de Instrucci&oacute;n N°<?php echo e($remito->getDatosPapeletaCPK('IFI')); ?> de fecha 
        <?php echo e($remito->getDatosPapeletaCPK('FIFI')); ?>

        y la Resoluci&oacute;n Gerencial N°<?php echo e($remito->getDatosPapeletaCPK('RS')); ?> de fecha <?php echo e($remito->getDatosPapeletaCPK('FRS')); ?> 
        fueron notificados en la direcci&oacute;n ubicada en <strong>
        <?php echo e($remito-> getPropietariosCPK('PDIR')); ?> &ndash; <?php echo e($remito-> getPropietariosCPK('PDIS')); ?></strong> que corresponde al domicilio de <strong>
        <?php echo e($remito-> getPropietariosCPK('PPRO')); ?>

    </strong>; sin embargo, la documentaci&oacute;n antes detallada no fue notificada v&aacute;lidamente en el domicilio de <strong><?php echo e($remito-> getPropietariosCPK('OPRO')); ?></strong> ubicado en <strong><?php echo e($remito-> getPropietariosCPK('ODIR')); ?></strong></strong>, tal como aparece en la consulta DNI del RENIEC.&nbsp;</em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>III.&nbsp; </strong><u><strong>AN&Aacute;LISIS:&nbsp;</strong></u></em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>Que, de la evaluaci&oacute;n del presente Procedimiento Administrativo Sancionador sumario, se advierte que al no haberse notificado v&aacute;lidamente la Papeleta de Infracci&oacute;n con N&deg; 
    <?php echo e($remito->getDatosPapeletaAR('NRO')); ?>,
         el Informe Final de Instrucci&oacute;n N°<?php echo e($remito->getDatosPapeletaCPK('IFI')); ?>

          de fecha <?php echo e($remito->getDatosPapeletaCPK('FIFI')); ?> &nbsp;y la Resoluci&oacute;n 
        Gerencial N°<?php echo e($remito->getDatosPapeletaCPK('RS')); ?> de fecha <?php echo e($remito->getDatosPapeletaCPK('FRS')); ?>, en el domicilio de <strong><?php echo e($remito-> getPropietariosCPK('OPRO')); ?></strong>, se estar&iacute;a incurriendo en un vicio de <strong>nulidad de acto administrativo</strong>, al vulnerarse lo dispuesto en el numeral 5 del art&iacute;culo 3&ordm; del T.U.O. de la LPAG, donde se se&ntilde;ala que constituye un requisitos de validez del acto administrativo, el cumplimiento del procedimiento regular previsto 
        para su generaci&oacute;n; es decir,
        <u><strong>la obligaci&oacute;n de la autoridad administrativa de notificar sus actos conforme al ordenamiento jur&iacute;dico</strong></u>
        
        de tal manera que se cautele las garant&iacute;a de los administrados para objetar dicho actos, respet&aacute;ndose el Debido Procedimiento; 
        asimismo, 
        el numeral 2 del art&iacute;culo 10&ordm; del T.U.O. de la LPAG establece, entre otros,
         que es un vicio del acto administrativo que causa su nulidad de pleno derecho, el defecto o la omisi&oacute;n
          de alguno de sus requisitos de validez.</em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>Que, el art&iacute;culo 289&deg; del C&oacute;digo de Tr&aacute;nsito, establece que &ldquo;Cuando no se llegue a identificar al conductor infractor, se presume la responsabilidad administrativa del propietario del veh&iacute;culo, 
     <u><strong>salvo que acredite de manera indubitable que lo hab&iacute;a enajenado, o no estaba bajo su tenencia o posesi&oacute;n</strong></u> 
        , denunciando en ese supuesto al comprador, tenedor o poseedor como responsable&rdquo;; asimismo, el ac&aacute;pite 24.4 de la Ley General de Transporte y Tr&aacute;nsito Terrestre, Ley N&ordm; 27181 se&ntilde;ala que &ldquo;Para efectos de la responsabilidad administrativa, cuando no se llegue a identificar al conductor del veh&iacute;culo infractor, se presume la responsabilidad del propietario del mismo y, en su caso, del prestador del servicio, 
salvo que acredite de manera indubitable que lo hab&iacute;a enajenado, o no estaba bajo su tenencia o posesi&oacute;n, denunciando en ese supuesto al comprador, tenedor o poseedor responsable&rdquo;.</em></span></p>

    

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>Asimismo, de acuerdo a lo dispuesto por el tercer p&aacute;rrafo del art&iacute;culo 324&ordm; y numeral 2, inciso c) del art&iacute;culo 327&ordm; del C&oacute;digo de Tr&aacute;nsito, y en acorde con las disposiciones contempladas en disposiciones contenidas en el T.U.O. de la LPAG; &ldquo;Para la imposici&oacute;n de la papeleta por infracci&oacute;n detectada a trav&eacute;s de medios electr&oacute;nicos, computarizados u otro tipo de mecanismos tecnol&oacute;gicos la autoridad competente debe, c) <strong>Notificar la papeleta de infracci&oacute;n derivada de la detecci&oacute;n de infracciones a trav&eacute;s de estos medios o mecanismos al responsable administrativo de la misma</strong>. Se presume al propietario del veh&iacute;culo como responsable de la comisi&oacute;n de la infracci&oacute;n (&hellip;).</em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>IV.&nbsp;&nbsp;<u>CONCLUSI&Oacute;N:</u></strong></em></span></p>
    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>
    Que, esta Gerencia de acuerdo a sus facultades observa que las notificaciones efectuadas 
    desde la Papeleta de Infracci&oacute;n con N°<?php echo e($remito->getDatosPapeletaAR('NRO')); ?>, Informe Final de
 Instrucci&oacute;n N°<?php echo e($remito->getDatosPapeletaCPK('IFI')); ?> y la Resoluci&oacute;n Gerencial N°<?php echo e($remito->getDatosPapeletaCPK('RS')); ?> de fecha
  <?php echo e($remito->getDatosPapeletaCPK('FRS')); ?>, no fueron notificados v&aacute;lidamente en el domicilio de <strong><?php echo e($remito-> getPropietariosCPK('OPRO')); ?>

 </strong> ubicado en <strong><?php echo e($remito-> getPropietariosCPK('ODIR')); ?></strong>; vulnerando el debido procedimiento y la garant&iacute;a del administrado para ofrecer sus descargos en el procedimiento administrativo sancionador.</em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em><strong>V.&nbsp;&nbsp; <u>RECOMENDACI&Oacute;N:</u></strong></em></span></p>

    <p style="text-align: justify;"><span style="font-family:Arial Narrow,Helvetica,sans-serif;"><em>Que esta Gerencia, dentro de las facultades que se le otorga la ley, al detectar los vicios de nulidad en el procedimiento administrativo sancionador iniciado en virtud de la Papeleta de Infracci&oacute;n N&deg;<?php echo e($remito->getDatosPapeletaAR('NRO')); ?>, recomienda se declare la nulidad de oficio la Resoluci&oacute;n 
        Gerencial 
        <?php echo e($remito->getDatosPapeletaCPK('RS')); ?> de fecha <?php echo e($remito->getDatosPapeletaCPK('FRS')); ?>; y, se retrotraiga el referido procedimiento administrativo hasta antes de la notificaci&oacute;n de la Papeleta de Infracci&oacute;n con N&deg; 
        <?php echo e($remito->getDatosPapeletaAR('NRO')); ?>

        a fin de que el mismo se desarrolle en cumplimiento del ordenamiento jur&iacute;dico.</em></span></p>

    <?php $__env->startComponent('reporte.nulidad.components.informe.firma',['firma'=>$remito->nulidad_firma->firma,'inicial'=>$remito->empleado_emisor->inicial]); ?> <?php echo $__env->renderComponent(); ?>
    
   
</div>

<?php $__env->stopSection(); ?>



<?php echo $__env->make('reporte.nulidad.layouts.app-informe-nulidad', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/nulidad/INFORME01.blade.php ENDPATH**/ ?>