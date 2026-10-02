<table width="100%">
    <tr>
        <td width="35%">            
            <p style="margin:0px;font-size:13px;margin-bottom:5%">Atentamente,</p>        
            <p style="margin:0px;font-size:0.6rem;"><?php echo e($inicial); ?> <?php if( $sigla_abg): ?> <span>/ <?php echo e($sigla_abg); ?> </span> <?php endif; ?></p>
            <p style="margin:0px;font-size:0.6rem;">Archivo</p>           
        </td>
        <td width="65%" >
                <img style="width:200px;"
                    src="data:image/jpeg;base64,<?php echo e($firma); ?>" />

        </td>
    </tr>
</table><?php /**PATH C:\xampp\htdocs\apictc\resources\views/reporte/apelacion/components/informe/nuevafirma.blade.php ENDPATH**/ ?>