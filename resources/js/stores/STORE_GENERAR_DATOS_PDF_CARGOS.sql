-- ============================================================
-- SP_OBTENER_DATOS_CARGOS_PDF
-- Devuelve todos los datos necesarios para generar los cargos
-- de notificacion en PDF, dado un NRO_ORDEN.
-- 
-- Tablas locales (sqlsrv_api):
--   dbo.apelacion_remito              (AR)
--   dbo.apelacion_reclamo_procesado   (ARP)
-- 
-- Tablas enlazadas ([SERVCTC-CALLAO4].[SAITT]):
--   SISTEMA.NOTIFICACION_DOCUMENTOS   (ND)
--   SISTEMA.PAPELETA                  (PAP)
--   SISTEMA.RECLAMO                   (REC)
--   SISTEMA.RECLAMO_ADMINISTRADO      (RA)
--   SISTEMA.UBIGEO                    (UBI)
-- ============================================================

 -- EXEC [DBO].[SP_OBTENER_DATOS_CARGOS_PDF] 'MPO536'

ALTER PROCEDURE [DBO].[SP_OBTENER_DATOS_CARGOS_PDF]
    @NRO_ORDEN VARCHAR(50)
AS
BEGIN
    SET NOCOUNT ON;

    BEGIN TRY

        SELECT
            /* ---- Identificadores de la orden ---- */
            ND.NRO_ORDEN,
            ND.NRO_CORRELATO,
            CONCAT(ND.NRO_ORDEN, '-', ND.NRO_CORRELATO)            AS CODIGO_BARRA,


            ISNULL(RA.APE_NOM,    ND.APE_NOM)                      AS APE_NOM,
            ISNULL(RA.DIRECCION,  ND.DIRECCION)                     AS DIRECCION,
            RA.NRO_DOCUMENTO                                       AS NRO_DOCUMENTO,
            ISNULL(
                UBI.NOM_DEPARTAMENTO + ' - '
                + UBI.NOM_PROVINCIA  + ' - '
                + UBI.NOM_DISTRITO,
                'S/D'
            )                                                       AS NOM_UBIGEO,

            AR.tipo_documento_id,
            CONVERT(VARCHAR(10), AR.fecha, 103)                     AS FECHA,
            AR.numero_doc,
            AR.periodo,
            AR.sigla_doc,
            AR.numero_emision,
            CONCAT(AR.numero_doc,'-',AR.periodo,'-',AR.sigla_doc) AS NRO_RESOLUCION,

            /* ---- Expediente administrativo ---- */
            ARP.nro_reclamo,

            /* ---- Papeleta ---- */
            ISNULL(PAP.PLACA,        '')                            AS PLACA,
            ISNULL(PAP.NRO_PAPELETA, '')                            AS NRO_PAPELETA

        FROM [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_DOCUMENTOS] ND
		INNER JOIN [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[PAPELETA] PAP ON PAP.ID_PAPELETA = ND.ID_PAPELETA AND PAP.INT_ELIMINAR = 1
        INNER JOIN dbo.apelacion_reclamo_procesado ARP ON ARP.id_papeleta = ND.id_papeleta
        INNER JOIN dbo.apelacion_remito AR ON AR.id_reclamo_papeleta = ARP.id_reclamo_papeleta AND AR.tipo_documento_id   IN ('003', '005') AND AR.estado_id = 2 AND AR.int_eliminar = 1
		INNER JOIN [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[RECLAMO_ADMINISTRADO] RA ON RA.ID_RECLAMO = ARP.id_reclamo AND RA.INT_ELIMINAR = 1
        LEFT JOIN [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[UBIGEO] UBI ON  UBI.COD_DEPARTAMENTO = RA.COD_DPTO AND UBI.COD_PROVINCIA = RA.COD_PROV AND UBI.COD_DISTRITO = RA.COD_DIST AND UBI.INT_ELIMINAR = 1
        WHERE ND.NRO_ORDEN    = @NRO_ORDEN AND ND.INT_ELIMINAR = 1 AND ND.TIP_NOTIFICACION = '052'
        ORDER BY ND.NRO_CORRELATO, ND.ID_NOTIFICACION_DOCUMENTOS;

    END TRY
    BEGIN CATCH
        DECLARE @ErrorMsg  NVARCHAR(4000) = ERROR_MESSAGE();
        DECLARE @ErrorLine INT            = ERROR_LINE();
        RAISERROR(
            'SP_OBTENER_DATOS_CARGOS_PDF - Linea %d: %s',
            16, 1, @ErrorLine, @ErrorMsg
        );
    END CATCH

END;
