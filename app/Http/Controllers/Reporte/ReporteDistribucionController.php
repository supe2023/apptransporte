<?php

namespace App\Http\Controllers\Reporte;

use App\ApelacionDependencia;
use App\ApelacionRemito;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use PDF;
use Carbon\Carbon;
use App\ResolucionPerdida;
use App\Traits\FraccionamientoTrait;
use App\Traits\RemitoTrait;
use App\Traits\FechaTrait;
use App\Traits\GlobalTrait;
use App\TramiteRemito;
use App\NulidadRemito;
use App\NulidadProceso;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use setasign\Fpdi\Fpdi;

class ReporteDistribucionController extends Controller
{
    private $meses = array("enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre");

    use FraccionamientoTrait,RemitoTrait,GlobalTrait;


    public function index(Request $request){

        $rowsPerPage = ($request->per_page);




        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        $data = ApelacionRemito::IsActive()->with('empleado_emisor','tipo_documento','destino.dependencia','reclamo_procesado.sistemaReclamo.sistema_reclamo_administrado.ubi')
        ->where(function($q)use($request,$dependencia){

            $q->where('estado_id', 2);

            if($dependencia->id == '00010' || $dependencia->id == '00007' || $dependencia->id == '00002' || $dependencia->id == '00013' || $dependencia->id == '00015' ){
                $q = $q->whereIn('dependencia_id',['00002','00007','00010','00013','00015']);
            }else if($dependencia->id == '00001' || $dependencia->id == '00005' ||$dependencia->id == '00006' || $dependencia->id == '00008' || $dependencia->id == '00009' || $dependencia->id == '00011' || $dependencia->id == '00012' || $dependencia->id == '00014' || $dependencia->id == '00016'  ){
                $q = $q->whereIn('dependencia_id',['00001','00005','00006','00008','00009','00011','00012','00014','00016']);
            }else{
                $q = $q->where('dependencia_id',$dependencia->id);
            }


                $fechaIni = date('Ymd', strtotime($request->fec_inicial));
                $fechaFin = date('Ymd', strtotime($request->fec_final));


            if ($fechaIni && $fechaFin) {
                $q->whereRaw("CONVERT(CHAR(8), fecha, 112) BETWEEN ? AND ?", [$fechaIni, $fechaFin]);
            }

        })
        ->orderBy('fecha', 'ASC') // Ordenar por fecha en orden descendente
        ->paginate($rowsPerPage);

        return response()->json($data);
    }



    public function getDatosExcel(Request $request){

        $fechaIni = date('Ymd', strtotime($request->fec_inicial));
        $fechaFin = date('Ymd', strtotime($request->fec_final));

        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        if($dependencia->id == '00010' || $dependencia->id == '00007' || $dependencia->id == '00002' || $dependencia->id == '00013' || $dependencia->id == '00015'){
            $dependencias = '00002,00007,00010,00013,00015';
        }else if($dependencia->id == '00001' || $dependencia->id == '00005' || $dependencia->id == '00006' || $dependencia->id == '00008' || $dependencia->id == '00009' || $dependencia->id == '00011' || $dependencia->id == '00012' || $dependencia->id == '00014' || $dependencia->id == '00016'){
            $dependencias = '00001,00005,00006,00008,00009,00011,00012,00014,00016';
        }else{
            $dependencias = $dependencia->id;
        }

        $data = DB::connection('sqlsrv_api')->select("EXEC DBO.SP_DATOS_EXCELREPORTEDISTRIBUCION ?, ?, '{$dependencias}'", [$fechaIni, $fechaFin]);
        return response()->json($data);

    }

    public function crearOrdenNotificacion(Request $request){

        $tipoOrden = $request->tipo_orden;
        $xmlData   = $request->xml_data;

        $result = DB::connection('sqlsrv_api')->select(
            "EXEC DBO.SP_CREAR_ORDEN_NOTIFICACION ?, ?",
            [$tipoOrden, $xmlData]
        );

        return response()->json($result);

    }

    public function getOrdenesNotificacion(Request $request){

        $anio     = $request->query('anio', 2026);
        $nroOrden = $request->query('nro_orden', '');
        $page     = max(1, (int) $request->query('page', 1));
        $perPage  = max(1, (int) $request->query('per_page', 10));
        $offset   = ($page - 1) * $perPage;

        $params = [$anio];
        $whereNroOrden = '';
        if ($nroOrden !== '') {
            $whereNroOrden = "AND NO_T.NRO_ORDEN LIKE ?";
            $params[] = '%' . $nroOrden . '%';
        }

        $countResult = DB::connection('sqlsrv_api')->select("
            SELECT COUNT(*) AS total
            FROM [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_ORDEN] NO_T
            WHERE NO_T.INT_ELIMINAR = 1
              AND YEAR(NO_T.FEC_ORDEN) = ?
              AND NO_T.TIP_NOTIFICACION = '052'
              $whereNroOrden
        ", $params);

        $paramsData = array_merge($params, [$offset, $perPage]);

        $ordenes = DB::connection('sqlsrv_api')->select("
            SELECT
                NO_T.ID_NOTIFICACION_ORDEN,
                NO_T.NRO_ORDEN,
                CASE WHEN NO_T.TIP_ENVIO = '005' THEN 'Masivo' ELSE 'Individual' END AS TIPO_ENVIO,
                NO_T.CANT_DOCUMENTOS,
                CONVERT(VARCHAR(10), NO_T.FEC_ORDEN, 103) AS FEC_ORDEN
            FROM [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_ORDEN] NO_T
            WHERE NO_T.INT_ELIMINAR = 1
              AND YEAR(NO_T.FEC_ORDEN) = ?
              AND NO_T.TIP_NOTIFICACION = '052'
              $whereNroOrden
            ORDER BY NO_T.ID_NOTIFICACION_ORDEN DESC
            OFFSET ? ROWS FETCH NEXT ? ROWS ONLY
        ", $paramsData);

        return response()->json([
            'data'     => $ordenes,
            'total'    => $countResult[0]->total ?? 0,
            'page'     => $page,
            'per_page' => $perPage,
        ]);

    }

    /**
     * Devuelve los cargos escaneados asociados a una orden de notificación.
     */
    public function getCargosEscaneadosPorOrden(Request $request)
    {
        $nroOrden = $request->query('nro_orden', '');

        if (empty($nroOrden)) {
            return response()->json(['error' => 'El número de orden es requerido.'], 422);
        }

        $cargos = DB::connection('sqlsrv_api')->select("
            SELECT
                ND.ID_NOTIFICACION_DOCUMENTOS,
                ND.NRO_ORDEN,
                ND.NRO_CORRELATO,
                ND.IMAGEN,
                CONVERT(VARCHAR(10), ND.FEC_ENTREGA, 103) AS FEC_ENTREGA
            FROM [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_DOCUMENTOS] ND
            WHERE ND.INT_ELIMINAR = 1
              AND ND.TIP_NOTIFICACION = '052'
              AND ND.NRO_ORDEN = ?
              AND ND.IMAGEN IS NOT NULL
            ORDER BY ND.NRO_CORRELATO, ND.ID_NOTIFICACION_DOCUMENTOS
        ", [$nroOrden]);

        $baseUrl = 'https://docstransporte.municallao.gob.pe/CARGOSCANEADO/';

        $cargos = collect($cargos)->map(function ($cargo) use ($baseUrl) {
            $ruta = trim(str_replace('\\', '/', $cargo->IMAGEN));
            $ruta = ltrim($ruta, '/');
            $cargo->URL_ESCANEADO = $baseUrl . $ruta;
            $cargo->NOMBRE_ARCHIVO = basename($ruta);
            return $cargo;
        });

        return response()->json([
            'nro_orden' => $nroOrden,
            'cargos'    => $cargos->values(),
            'total'     => $cargos->count(),
        ]);
    }

    /**
     * Descarga todos los cargos escaneados de una orden combinados en un solo PDF.
     */
    public function descargarCargosEscaneadosPdf(Request $request)
    {
        $nroOrden = $request->query('nro_orden', '');
        $ids      = $request->query('ids', []);

        if (empty($nroOrden)) {
            return response()->json(['error' => 'El número de orden es requerido.'], 422);
        }

        $idsFilter = '';
        $params    = [$nroOrden];

        if (!empty($ids) && is_array($ids)) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $idsFilter    = "AND ND.ID_NOTIFICACION_DOCUMENTOS IN ($placeholders)";
            $params       = array_merge($params, $ids);
        }

        $cargos = DB::connection('sqlsrv_api')->select("
            SELECT
                ND.ID_NOTIFICACION_DOCUMENTOS,
                ND.NRO_ORDEN,
                ND.NRO_CORRELATO,
                ND.IMAGEN
            FROM [SERVCTC-CALLAO4].[SAITT].[SISTEMA].[NOTIFICACION_DOCUMENTOS] ND
            WHERE ND.INT_ELIMINAR = 1
              AND ND.TIP_NOTIFICACION = '052'
              AND ND.NRO_ORDEN = ?
              AND ND.IMAGEN IS NOT NULL
              $idsFilter
            ORDER BY ND.NRO_CORRELATO, ND.ID_NOTIFICACION_DOCUMENTOS
        ", $params);

        if (empty($cargos)) {
            return response()->json(['error' => 'No se encontraron cargos escaneados para la orden.'], 404);
        }

        $baseUrl = 'https://docstransporte.municallao.gob.pe/CARGOSCANEADO/';
        $pdf     = new Fpdi();
        $agregados = 0;
        $errores   = [];

        foreach ($cargos as $cargo) {
            $ruta = trim(str_replace('\\', '/', $cargo->IMAGEN));
            $ruta = ltrim($ruta, '/');
            $url  = $baseUrl . $ruta;

            $download = $this->descargarArchivo($url);

            if (!$download['ok']) {
                $errores[] = $cargo->NRO_ORDEN . '-' . $cargo->NRO_CORRELATO . ' (descarga: ' . $download['error'] . ')';
                continue;
            }

            $contenido = $download['contenido'];
            $mime      = $download['mime'];
            $ext       = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));

            // Intentar determinar tipo por contenido si el MIME no es claro
            if (strpos($contenido, '%PDF') === 0) {
                $mime = 'application/pdf';
            } elseif (strpos($contenido, "\xFF\xD8\xFF") === 0) {
                $mime = 'image/jpeg';
            } elseif (strpos($contenido, "\x89PNG") === 0) {
                $mime = 'image/png';
            }

            try {
                if ($mime === 'application/pdf' || $ext === 'pdf') {
                    $tmpPath = tempnam(sys_get_temp_dir(), 'cargo_pdf_') . '.pdf';
                    file_put_contents($tmpPath, $contenido);

                    $pageCount = $pdf->setSourceFile($tmpPath);
                    for ($i = 1; $i <= $pageCount; $i++) {
                        $tpl  = $pdf->importPage($i);
                        $size = $pdf->getTemplateSize($tpl);
                        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                        $pdf->useTemplate($tpl);
                    }
                    $agregados++;
                    @unlink($tmpPath);
                } elseif (in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/bmp']) || in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'])) {
                    $extImage = $this->extensionDesdeMime($mime) ?: $ext ?: 'jpg';
                    $tmpImage = tempnam(sys_get_temp_dir(), 'cargo_img_') . '.' . $extImage;
                    file_put_contents($tmpImage, $contenido);
                    $this->agregarImagenAPdf($pdf, $tmpImage, $mime);
                    $agregados++;
                    @unlink($tmpImage);
                } else {
                    $errores[] = $cargo->NRO_ORDEN . '-' . $cargo->NRO_CORRELATO . ' (tipo no soportado: ' . $mime . ' / ext: ' . $ext . ')';
                }
            } catch (\Exception $e) {
                $errores[] = $cargo->NRO_ORDEN . '-' . $cargo->NRO_CORRELATO . ' (' . $e->getMessage() . ')';
            }
        }

        if ($agregados === 0) {
            return response()->json([
                'error'   => 'No se pudieron procesar los cargos escaneados.',
                'detalle' => $errores,
            ], 422);
        }

        $output = $pdf->Output('S');

        return response($output, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="cargos-' . $nroOrden . '.pdf"',
        ]);
    }

    /**
     * Descarga un archivo remoto usando cURL.
     */
    private function descargarArchivo($url)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_HEADER, true);

        $response = curl_exec($ch);

        if ($response === false) {
            return ['ok' => false, 'error' => curl_error($ch)];
        }

        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $httpCode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headers    = substr($response, 0, $headerSize);
        $contenido  = substr($response, $headerSize);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300) {
            return ['ok' => false, 'error' => 'HTTP ' . $httpCode];
        }

        $mime = 'application/octet-stream';
        if (preg_match('/Content-Type:\s*([^\s;]+)/i', $headers, $m)) {
            $mime = trim($m[1]);
        }

        return [
            'ok'        => true,
            'contenido' => $contenido,
            'mime'      => $mime,
        ];
    }

    /**
     * Agrega una imagen como página en el PDF usando FPDF.
     */
    private function agregarImagenAPdf(Fpdi $pdf, $imagePath, $mime = null)
    {
        $info = getimagesize($imagePath);
        if ($info === false) {
            throw new \Exception('No se pudo leer la imagen.');
        }

        $width  = $info[0];
        $height = $info[1];

        // Tamaño A4 en mm
        $pageWidth  = 210;
        $pageHeight = 297;

        // Escalar manteniendo proporción
        $scale  = min($pageWidth / $width, $pageHeight / $height);
        $newW   = $width * $scale;
        $newH   = $height * $scale;
        $x      = ($pageWidth - $newW) / 2;
        $y      = ($pageHeight - $newH) / 2;

        $type = $this->tipoFpdfDesdeMime($mime);

        $pdf->AddPage('P', [$pageWidth, $pageHeight]);
        $pdf->Image($imagePath, $x, $y, $newW, $newH, $type);
    }

    /**
     * Devuelve la extensión de imagen a partir del MIME.
     */
    private function extensionDesdeMime($mime)
    {
        $map = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/bmp'  => 'bmp',
        ];
        return $map[$mime] ?? null;
    }

    /**
     * Devuelve el tipo esperado por FPDF.Image a partir del MIME.
     */
    private function tipoFpdfDesdeMime($mime)
    {
        $map = [
            'image/jpeg' => 'JPEG',
            'image/png'  => 'PNG',
            'image/gif'  => 'GIF',
            'image/bmp'  => 'BMP',
        ];
        return $map[$mime] ?? '';
    }

}
