

ALTER PROCEDURE [dbo].[SP_CREAR_ORDEN_NOTIFICACION]
    /* 
		EXEC SP_CREAR_ORDEN_NOTIFICACION 'masivo', 
		'<items><item><orden>1</orden><expediente>2024-0120502</expediente><tipo>RESOLUCION DE APELACION</tipo><papeleta>05463072P</papeleta><placa>AKK732  </placa><dirigido>SOLICITANTE</dirigido><nombre>CANCINO BARBOZA ANA YULIANA</nombre><direccion>JR FANNING 166 URB. CHUCUITO</direccion><distrito>CALLAO</distrito><numero>01546-2026-MPC-ODSSTTMU-GG-GFT</numero></item><item><orden>2</orden><expediente>2024-0120502</expediente><tipo>RESOLUCION DE APELACION</tipo><papeleta>05464492P</papeleta><placa>AKK732  </placa><dirigido>SOLICITANTE</dirigido><nombre>CANCINO BARBOZA ANA YULIANA</nombre><direccion>JR FANNING 166 URB. CHUCUITO</direccion><distrito>CALLAO</distrito><numero>01547-2026-MPC-ODSSTTMU-GG-GFT</numero></item><item><orden>3</orden><expediente>2023-01-0000082815</expediente><tipo>RESOLUCION DE APELACION</tipo><papeleta>05244443P</papeleta><placa>BKN151  </placa><dirigido>SOLICITANTE</dirigido><nombre>INGA TOMANGUILLA FREDY</nombre><direccion>JR. LA VERACIDAD N\u00b0 7818 URB. PRO</direccion><distrito>LOS OLIVOS</distrito><numero>01553-2026-MPC-ODSSTTMU-GG-GFT</numero></item></items>'
    
	*/
	@TIPO_ORDEN  VARCHAR(20),   -- 'individual' | 'masivo'
    @XML_DATA    XML
AS
SET NOCOUNT ON
BEGIN
    BEGIN TRY

            -- =============================================
            -- 1. Parsear XML a tabla temporal
            -- =============================================
            SELECT
                T.c.value('orden[1]',      'INT')          AS ORDEN,
                T.c.value('expediente[1]', 'VARCHAR(50)')  AS EXPEDIENTE,
                T.c.value('papeleta[1]',   'VARCHAR(50)')  AS PAPELETA,
                T.c.value('placa[1]',      'VARCHAR(20)')  AS PLACA,
                T.c.value('nombre[1]',     'VARCHAR(300)') AS NOMBRE,
                T.c.value('direccion[1]',  'VARCHAR(400)') AS DIRECCION,
                T.c.value('distrito[1]',   'VARCHAR(100)') AS DISTRITO,
                T.c.value('numero[1]',     'VARCHAR(100)') AS NRO_ORDEN_REF  -- referencia original, no se usa como NRO_ORDEN final
            INTO #XML_ITEMS
            FROM @XML_DATA.nodes('/items/item') AS T(c);


            -- =============================================
            -- 2. Enriquecer con datos del servidor vinculado
            -- =============================================
            SELECT
                X.ORDEN,
                X.EXPEDIENTE,
                X.NRO_ORDEN_REF,
                X.PAPELETA,
                X.NOMBRE,
                X.DIRECCION,
                X.DISTRITO,
                RCP.ID_PAPELETA,
				RCP.PLACA,
				RCP.ID_RECLAMO_PAPELETA,
                RA.NRO_DOCUMENTO,
                RA.COD_DPTO,
                RA.COD_PROV,
                RA.COD_DIST
            INTO #ITEMS_ENRIQUECIDOS
            FROM #XML_ITEMS X
            INNER JOIN [dbo].[apelacion_reclamo_procesado] RCP ON RCP.nro_reclamo = X.EXPEDIENTE AND RCP.int_eliminar = 1 AND RCP.papeleta = X.PAPELETA
			INNER JOIN [dbo].[apelacion_remito] RR ON RR.id_reclamo_papeleta = RCP.id_reclamo_papeleta AND RR.int_eliminar = 1 AND RR.tipo_documento_id IN ('003','005') and RR.estado_id = 2
            LEFT JOIN [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[RECLAMO_ADMINISTRADO] RA ON RA.ID_RECLAMO = RCP.ID_RECLAMO AND RA.INT_ELIMINAR = 1



            -- =============================================
            -- 2.5 Generar UN ÚNICO NRO_ORDEN desde la función
            -- =============================================

            -- Pre-crear tabla antes del INSERT dinámico
            CREATE TABLE #ORDENES_FN (NRO_ORDEN_GEN VARCHAR(50));

            -- Obtener 1 NRO_ORDEN desde la función del servidor vinculado via OPENQUERY
            DECLARE @SQL_FN NVARCHAR(MAX) =
                'INSERT INTO #ORDENES_FN (NRO_ORDEN_GEN) ' +
                'SELECT NRO_ORDEN FROM OPENQUERY([SERVCTC-CALLAO4], ' +
                '''SELECT NRO_ORDEN FROM SAITT.SISTEMA.FUN_GES_GENERAR_NROS_ORDEN(1)'')';
            EXEC sp_executesql @SQL_FN;

            DECLARE @NRO_ORDEN VARCHAR(50) = (SELECT TOP 1 NRO_ORDEN_GEN FROM #ORDENES_FN);

            -- Tabla final: todos los items comparten el mismo NRO_ORDEN
            SELECT
                IE.ORDEN,
                -- Masivo:     todos comparten '000001'
                -- Individual: secuencial global → '000001', '000002', ...
                CASE
                    WHEN @TIPO_ORDEN = 'masivo'
                        THEN '000001'
                    ELSE RIGHT('000000' + CAST(
                            ROW_NUMBER() OVER (ORDER BY IE.ORDEN) AS VARCHAR(6)
                         ), 6)
                END                     AS NRO_CORRELATO,
                IE.NOMBRE,
                IE.DIRECCION,
                IE.DISTRITO,
                IE.ID_PAPELETA,
				IE.PLACA,
				IE.PAPELETA,
				IE.ID_RECLAMO_PAPELETA,
                IE.NRO_DOCUMENTO,
                IE.COD_DPTO,
                IE.COD_PROV,
                IE.COD_DIST,
                @NRO_ORDEN              AS NRO_ORDEN
            INTO #ITEMS_FINAL
            FROM #ITEMS_ENRIQUECIDOS IE;

            -- =============================================
            -- 3. Determinar TIP_ENVIO
            -- =============================================
            DECLARE @TIP_ENVIO CHAR(3) = CASE
                WHEN @TIPO_ORDEN = 'individual' THEN '001'
                ELSE '005'
            END;

            -- =============================================
            -- 4. Insertar cabecera NOTIFICACION_ORDEN
            -- =============================================
            INSERT INTO [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_ORDEN] (
                ID_ENTIDAD, TIP_ENVIO, TIP_NOTIFICACION, NRO_ORDEN,
                FEC_ORDEN, FEC_INICIO, FEC_VENCIMIENTO, FEC_NOTIFICACION,
                CANT_DOCUMENTOS, RUTA_ARCHIVO_INGRESO,
                ID_REGISTRO, FEC_REGISTRO, INT_ELIMINAR, USUARIO_TRANS
            )
            SELECT
                307                                                         AS ID_ENTIDAD,
                @TIP_ENVIO                                                  AS TIP_ENVIO,
                '052'                                                       AS TIP_NOTIFICACION,
                X.NRO_ORDEN                                                 AS NRO_ORDEN,
                CONVERT(CHAR(10), GETDATE(), 120)                           AS FEC_ORDEN,
                CONVERT(CHAR(10), GETDATE(), 120)                           AS FEC_INICIO,
                CAST(DATEADD(MONTH, 1, GETDATE()) AS DATE)                  AS FEC_VENCIMIENTO,
                CONVERT(CHAR(10), GETDATE(), 120)                           AS FEC_NOTIFICACION,
                COUNT(DISTINCT X.NRO_CORRELATO)                             AS CANT_DOCUMENTOS,
                ''                                                          AS RUTA_ARCHIVO_INGRESO,
                1                                                           AS ID_REGISTRO,
                GETDATE()                                                   AS FEC_REGISTRO,
                1                                                           AS INT_ELIMINAR,
                'PROCESO APELACIONES ' + CONVERT(CHAR(10), GETDATE(), 103)  AS USUARIO_TRANS
            FROM #ITEMS_FINAL X
            GROUP BY X.NRO_ORDEN;

            ---- =============================================
            ---- 5. Recuperar IDs generados de NOTIFICACION_ORDEN
            ---- =============================================
            SELECT
                NOR.ID_NOTIFICACION_ORDEN,
                NOR.NRO_ORDEN,
                NOR.ID_REGISTRO
            INTO #ORDENES_GENERADAS
            FROM [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_ORDEN] NOR
            WHERE NOR.NRO_ORDEN IN (SELECT DISTINCT NRO_ORDEN FROM #ITEMS_FINAL)
              AND NOR.INT_ELIMINAR = 1
              AND CAST(NOR.FEC_REGISTRO AS DATE) = CAST(GETDATE() AS DATE)
              AND NOR.USUARIO_TRANS = 'PROCESO APELACIONES ' + CONVERT(CHAR(10), GETDATE(), 103);

            ---- =============================================
            ---- 6. Insertar detalle NOTIFICACION_DOCUMENTOS
            ---- =============================================
            INSERT INTO [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_DOCUMENTOS] (
                ID_NOTIFICACION_ORDEN, TIP_NOTIFICACION, DIRIGIDO,
                ID_PAPELETA, NRO_ORDEN, NRO_CORRELATO,
                APE_NOM, NRO_DOCUMENTO, DIRECCION,
                COD_PAIS, COD_DPTO, COD_PROV, COD_DIST, DISTRITO_TRANS,
                ID_REGISTRO, FEC_REGISTRO, INT_ELIMINAR, USUARIO_TRANS,
                REF_ID_CODIGO, REF_ORIGEN
            )
            SELECT
                OG.ID_NOTIFICACION_ORDEN,
                '052'                                                       AS TIP_NOTIFICACION,
                '003'                                                       AS DIRIGIDO,
                P.ID_PAPELETA,
                P.NRO_ORDEN,
                P.NRO_CORRELATO,
                P.NOMBRE                                                    AS APE_NOM,
                P.NRO_DOCUMENTO                                             AS NRO_DOCUMENTO,
                P.DIRECCION                                                 AS DIRECCION,
                '01'                                                        AS COD_PAIS,
                P.COD_DPTO,
                P.COD_PROV,
                P.COD_DIST,
                P.DISTRITO                                                  AS DISTRITO_TRANS,
                OG.ID_REGISTRO,
                GETDATE()                                                   AS FEC_REGISTRO,
                1                                                           AS INT_ELIMINAR,
                'PROCESO APELACIONES ' + CONVERT(CHAR(10), GETDATE(), 103)  AS USUARIO_TRANS,
                P.ID_RECLAMO_PAPELETA                                       AS REF_ID_CODIGO,
                '011'                                                       AS REF_ORIGEN
            FROM #ITEMS_FINAL P
            INNER JOIN #ORDENES_GENERADAS OG ON OG.NRO_ORDEN = P.NRO_ORDEN;

            ---- =============================================
            ---- 7. Retornar resumen
            ---- =============================================
            SELECT
                OG.ID_NOTIFICACION_ORDEN,
                OG.NRO_ORDEN,
                COUNT(P.NRO_CORRELATO) AS CANT_DOCUMENTOS
            FROM #ORDENES_GENERADAS OG
            INNER JOIN #ITEMS_FINAL P ON P.NRO_ORDEN = OG.NRO_ORDEN
            GROUP BY OG.ID_NOTIFICACION_ORDEN, OG.NRO_ORDEN;


            -- -- =============================================
            ---- 8. Insertar estado inicial por código de barra
            ----    (un estado por infractor único, no por papeleta)
            ---- =============================================
            ;WITH DOCUMENTOS_UNICOS AS (
                SELECT
                    ND.ID_NOTIFICACION_DOCUMENTOS,
                    ND.ID_NOTIFICACION_ORDEN,
                    CONCAT(ND.NRO_ORDEN, '-', ND.NRO_CORRELATO) AS CODIGO_BARRA,
                    ROW_NUMBER() OVER (
                        PARTITION BY ND.NRO_ORDEN, ND.NRO_CORRELATO
                        ORDER BY ND.ID_NOTIFICACION_DOCUMENTOS
                    ) AS RN
                FROM #ITEMS_FINAL P
                INNER JOIN #ORDENES_GENERADAS OG
                    ON OG.NRO_ORDEN = P.NRO_ORDEN
                INNER JOIN [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_DOCUMENTOS] ND
                    ON ND.ID_NOTIFICACION_ORDEN = OG.ID_NOTIFICACION_ORDEN
                    AND ND.ID_PAPELETA = P.ID_PAPELETA
                    AND ND.INT_ELIMINAR = 1
            )
            INSERT INTO [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_DOCUMENTOS_ESTADO] (
                ID_NOTIFICACION_DOCUMENTOS, ID_NOTIFICACION_ORDEN, CODIGO_BARRA,
                ITEM, ESTADO, ID_REGISTRO, FEC_REGISTRO, INT_ELIMINAR
            )
            SELECT
                DU.ID_NOTIFICACION_DOCUMENTOS,
                DU.ID_NOTIFICACION_ORDEN,
                DU.CODIGO_BARRA,
                1           AS ITEM,
                '001'       AS ESTADO,
                1           AS ID_REGISTRO,
                GETDATE()   AS FEC_REGISTRO,
                1           AS INT_ELIMINAR
            FROM DOCUMENTOS_UNICOS DU
            WHERE DU.RN = 1;

            IF OBJECT_ID('tempdb..#XML_ITEMS')          IS NOT NULL DROP TABLE #XML_ITEMS;
            IF OBJECT_ID('tempdb..#ITEMS_ENRIQUECIDOS')  IS NOT NULL DROP TABLE #ITEMS_ENRIQUECIDOS;
            IF OBJECT_ID('tempdb..#GRUPOS_XML')          IS NOT NULL DROP TABLE #GRUPOS_XML;
            IF OBJECT_ID('tempdb..#ORDENES_FN')          IS NOT NULL DROP TABLE #ORDENES_FN;
            IF OBJECT_ID('tempdb..#MAPA_ORDENES')        IS NOT NULL DROP TABLE #MAPA_ORDENES;
            IF OBJECT_ID('tempdb..#ITEMS_FINAL')         IS NOT NULL DROP TABLE #ITEMS_FINAL;
            IF OBJECT_ID('tempdb..#ORDENES_GENERADAS')   IS NOT NULL DROP TABLE #ORDENES_GENERADAS;

    END TRY
    BEGIN CATCH
        IF OBJECT_ID('tempdb..#XML_ITEMS')          IS NOT NULL DROP TABLE #XML_ITEMS;
        IF OBJECT_ID('tempdb..#ITEMS_ENRIQUECIDOS')  IS NOT NULL DROP TABLE #ITEMS_ENRIQUECIDOS;
        IF OBJECT_ID('tempdb..#GRUPOS_XML')          IS NOT NULL DROP TABLE #GRUPOS_XML;
        IF OBJECT_ID('tempdb..#ORDENES_FN')          IS NOT NULL DROP TABLE #ORDENES_FN;
        IF OBJECT_ID('tempdb..#MAPA_ORDENES')        IS NOT NULL DROP TABLE #MAPA_ORDENES;
        IF OBJECT_ID('tempdb..#ITEMS_FINAL')         IS NOT NULL DROP TABLE #ITEMS_FINAL;
        IF OBJECT_ID('tempdb..#ORDENES_GENERADAS')   IS NOT NULL DROP TABLE #ORDENES_GENERADAS;
        DECLARE @ERR NVARCHAR(500) = ERROR_MESSAGE();
        RAISERROR(@ERR, 16, 1);
    END CATCH
END