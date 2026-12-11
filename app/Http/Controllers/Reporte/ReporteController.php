<?php

namespace App\Http\Controllers\Reporte;

use App\ApelacionReclamoProcesado;
use App\ApelacionRemito;
use App\ApelacionRemitoExpedinte;
use App\ApelacionTipoDocumento;
use App\DepositoInternamiento;
use App\DepositoPapeleta;
use App\Detalle;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use PDF;
use Carbon\Carbon;
use App\Fraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoCuota;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamo;
use App\Models\SERVCTCCALLAO4\SistemaReclamoPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaResolucion;
use App\Models\SERVCTCCALLAO4\SistemaResolucionPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaPapeletaPropietario;
use App\Models\SERVCTCCALLAO4\SistemaPapeletaInfractor;
use App\Models\SERVCTCCALLAO4\SistemaNotificacionDocumentos;
use App\Models\SERVCTCCALLAO4\SistemaPapeletaPago;
use App\ResolucionPerdida;
use App\Traits\FraccionamientoTrait;
use App\Traits\RemitoTrait;
use App\Traits\FechaTrait;
use App\Traits\GlobalTrait;
use App\TramiteRemito;
use App\NulidadRemito;
use App\NulidadProceso;
use App\SeguridadUser;
use Illuminate\Support\Facades\Storage;

class ReporteController extends Controller
{
    private $meses = array("enero","febrero","marzo","abril","mayo","junio","julio","agosto","septiembre","octubre","noviembre","diciembre");

    use FraccionamientoTrait,RemitoTrait,GlobalTrait;

    //deposito

    public function boletaInternamiento($id){

        $deposito_internamiento = DepositoInternamiento::find($id);

        $inventario_parte_exterior = Detalle::where('maestro_id',1)->get();
        $inventario_parte_interior = Detalle::where('maestro_id',2)->get();
        $inventario_parte_motor = Detalle::where('maestro_id',3)->get();

        $pdf = new PDF;
        $pdf = PDF::loadView('reporte.boleta-internamiento', [
            'deposito_internamiento'=> $deposito_internamiento,
            'inventario_parte_exterior'=>$inventario_parte_exterior ,
            'inventario_parte_interior'=>$inventario_parte_interior ,
            'inventario_parte_motor'=>$inventario_parte_motor ,
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function actaEntrega($id){

        $deposito_internamiento = DepositoInternamiento::find($id);

        $pdf = new PDF;

        $vehiculo = DB::connection('sqlsrv_api')->select("
        select * from [SERVCTC-CALLAO4].SAITT.SISTEMA.PAPELETA where NRO_PAPELETA='$deposito_internamiento->papeleta';
        ");

        if(count($vehiculo)>0){
        $vehiculo = $vehiculo[0];
        }

        $pdf = PDF::loadView('reporte.acta-entrega',[
            'deposito_internamiento'=>$deposito_internamiento,
            'vehiculo'=>$vehiculo
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function ordenLiberacion($id){

        $orden_liberacion = DB::connection('sqlsrv_api')
        ->table('deposito_Papeleta')
        ->where('id_deposito', $id)->first();

        $vehiculoOK = null;
        $vehiculo = DB::connection('sqlsrv_api')->select('SET NOCOUNT ON ;EXEC SP_DEPOSITO_REPLIQUIDACION ?',array($id));

        if(count($vehiculo)>0){
            $vehiculoOK = $vehiculo[0];
        }

        $fecha = Carbon::parse($vehiculoOK->fechaliberado);

        $mesTexto = strtolower($this->meses[($fecha->format('n')) - 1]);

        $pdf = new PDF;

        $pdf = PDF::loadView('emails.ordenLiberacionPdf', [
            'orden_liberacion'=> $orden_liberacion,
            'vehiculo'=> $vehiculoOK,
            'mesTexto'=> $mesTexto,
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function fraccionamientoDj($id){

        $fraccionamiento = Fraccionamiento::find($id);

        $pdf = new PDF;
        $fecha = Carbon::now();
        $mes = strtolower($this->meses[($fecha->format('n')) - 1]);
        $pdf = PDF::loadView('reporte.fraccionamiento.fraccionamiento-dj',[
            'fraccionamiento'=>$fraccionamiento,
	        'mes'=>$mes
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function fraccionamientoDjCoactivo($id){

        $fraccionamiento = Fraccionamiento::find($id);
        $sistema_fraccionamiento = SistemaFraccionamiento::find($fraccionamiento->id_fraccionamiento);

        $pdf = new PDF;
        $fecha = Carbon::now();
        $mes = strtolower($this->meses[($fecha->format('n')) - 1]);
        $pdf = PDF::loadView('reporte.fraccionamiento.fraccionamiento-dj-coactivo',[
            'fraccionamiento'=>$fraccionamiento,
	        'mes'=>$mes,
            'sistema_fraccionamiento'=>$sistema_fraccionamiento
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function fraccionamientoResolucion($id){

        $pdf = $this->getPdfResolucion($id);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function fraccionamientoResolucionPerdida($id){


        $pdf = $this->getPdfResolucionPerdida($id);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();

    }

    public function remito($id){

        $remito = ApelacionRemito::find($id);

        $expedientes = ApelacionRemitoExpedinte::where('ID_RECLAMO_PAPELETA_INICIAL',$remito->id_reclamo_papeleta)->get();

        $sistema_resolucion_papeleta = SistemaResolucionPapeleta::IsActive()->where('ID_PAPELETA',$remito->reclamo_procesado->id_papeleta)->orderBy('FEC_REGISTRO', 'DESC')->first();

        $sistema_reclamo = SistemaReclamo::where('ID_RECLAMO',$remito->reclamo_procesado->id_reclamo)->orderBy('FEC_REGISTRO', 'DESC')->first();

        $papeleta = SistemaPapeleta::where('ID_PAPELETA',$remito->reclamo_procesado->id_papeleta)->first();

        $notificacion_resolucion = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->reclamo_procesado->id_papeleta],
            ['ESTADO','001']
        ])->whereIn('TIP_NOTIFICACION', ['050','001'])->orderBy('FEC_ENTREGA', 'DESC')->first();

        $notificacion_papeleta = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->reclamo_procesado->id_papeleta],
            ['TIP_NOTIFICACION','005'],
            ['ESTADO','001']
        ])->orderBy('FEC_ENTREGA', 'DESC')->first();

        $notificacion_papeleta_tipoa = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->reclamo_procesado->id_papeleta],
            ['TIP_NOTIFICACION','049'],
            ['ESTADO','001']
        ])->orderBy('FEC_ENTREGA', 'DESC')->first();

        $notificacion_resolucion_tipoa = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->reclamo_procesado->id_papeleta],
            ['ESTADO','001']
        ])->whereIn('TIP_NOTIFICACION', ['050','001'])->orderBy('FEC_ENTREGA', 'DESC')->first();

        $propietarios = SistemaPapeletaPropietario::select('*')
        ->leftJoin('SISTEMA.UBIGEO', function ($join) {
            $join->on('SISTEMA.UBIGEO.COD_DEPARTAMENTO', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_DPTO')
                    ->on('SISTEMA.UBIGEO.COD_PROVINCIA', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_PROV')
                    ->on('SISTEMA.UBIGEO.COD_DISTRITO', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_DIST');
        })->where([
            ['SISTEMA.PAPELETA_PROPIETARIO.ID_PAPELETA',$remito->reclamo_procesado->id_papeleta],
            ['SISTEMA.PAPELETA_PROPIETARIO.INT_ELIMINAR',1],
            /* ['SISTEMA.UBIGEO.INT_ELIMINAR',1] */
        ])->orderBy('ID_PAPELETA_PROPIETARIO','ASC')->get();

        $infractores = SistemaPapeletaInfractor::select('*')
        ->leftJoin('SISTEMA.UBIGEO', function ($join) {
            $join->on('SISTEMA.UBIGEO.COD_DEPARTAMENTO', '=', 'SISTEMA.PAPELETA_INFRACTOR.COD_DPTO')
                    ->on('SISTEMA.UBIGEO.COD_PROVINCIA', '=', 'SISTEMA.PAPELETA_INFRACTOR.COD_PROV')
                    ->on('SISTEMA.UBIGEO.COD_DISTRITO', '=', 'SISTEMA.PAPELETA_INFRACTOR.COD_DIST');
        })->where([
            ['SISTEMA.PAPELETA_INFRACTOR.ID_PAPELETA',$remito->reclamo_procesado->id_papeleta],
            ['SISTEMA.PAPELETA_INFRACTOR.INT_ELIMINAR',1],
            /* ['SISTEMA.UBIGEO.INT_ELIMINAR',1] */
        ])->orderBy('ID_PAPELETA_INFRACTOR','ASC')->get();

        $remito_informe = ApelacionRemito::whereRaw("id_reclamo_papeleta = ".$remito->id_reclamo_papeleta." and tipo_documento_id = '001' and dependencia_id IN ('00002','00007','00010','00013','00015') AND int_eliminar = '1'")->first();

        $formato = $remito->tipo_documento->formato;

        if($remito->tipo_documento_id!=ApelacionTipoDocumento::ID_OTROS){
            $formato.= $remito->tipo;
        }

        $fecha_entre_notif_papeleta = ($notificacion_papeleta) ? Carbon::parse($notificacion_papeleta->FEC_ENTREGA)->format('d/m/Y') : '';
        $fecha_entre_notif_resolucion = ($notificacion_resolucion) ? $this->getFechaDayMonthTextYear($notificacion_resolucion->FEC_ENTREGA) : '';
        $fecha_entre_notif_papeleta_tipo_a = ($notificacion_papeleta_tipoa) ? $this->getFechaDayMonthTextYear($notificacion_papeleta_tipoa->FEC_ENTREGA) : '';
        $fecha_entre_notif_resolucion_tipo_a = ($notificacion_resolucion_tipoa) ? $this->getFechaDayMonthTextYear($notificacion_resolucion_tipoa->FEC_ENTREGA) : '';

        $pagos = SistemaPapeletaPago::where('ID_PAPELETA',$remito->reclamo_procesado->id_papeleta)->get();
        if(count($pagos)>0){

            $pag = $papeleta->getPagosTotalesbyPapeleta($remito->reclamo_procesado->id_papeleta);

            $arreglopagos =
            [
                "MONTO"=> $pag[0]->MONTO,
                "MONTO_LETRAS"=> $this->numeroALetras($pag[0]->MONTO),
                "NRO_RECIBOS" => $pag[0]->NRO_RECIBOS,
                "FEC_RECIBOS" => $pag[0]->FEC_RECIBOS
            ];
        }else{
            $arreglopagos = [];
        }

        $usuario_encargado = 0;
        if(\Carbon\Carbon::parse($remito->fecha)->format('Y-m-d')>='2023-07-17'){
            $usuario_encargado = SeguridadUser::where('id',$remito->users->id_encargado)->first();
        }else{
            $usuario_encargado = new \stdClass();
            $usuario_encargado->nombres = "No Identificado";
            $usuario_encargado->apellidos = "No Identificado";
            $usuario_encargado->cargo = "No Identificado";
            $usuario_encargado->sigla = "ctc";
        }

        if ($remito->tipo === "00") {

            $rutaRelativa = $remito->ruta_res_fisico;
            $urlPublica = config('app.ruta_apelaciones_publica') . '/APELACIONES/'. str_replace('\\', '/', $rutaRelativa);
            return redirect()->away($urlPublica);
        }

        /* echo "<pre>";
        print_r($remito_informe);
        echo "</pre>";
        exit(); */

        $pdf = new PDF;
        $prop = count($propietarios);
        if(($prop == 0 || $propietarios[0]->COD_DIST == NULL) && ($remito->tipo_documento_id == '003' && $papeleta->SERIE_PAPELETA == 'P') ){

            $pdf = PDF::loadView('reporte.apelacion.ERROR',[
                'remito'=>$remito,
                'expedientes'=>$expedientes,
                'usuario_encargado' => $usuario_encargado,
                'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta,
                'notificacion_papeleta'=> ($notificacion_papeleta) ? '1' : '0',
                'notificacion_resolucion'=>($notificacion_resolucion) ? '1' : '0',
                'fec_noti_pap' => $fecha_entre_notif_papeleta,
                'fec_noti_res' => $fecha_entre_notif_resolucion,
                'fec_noti_pap_a' => $fecha_entre_notif_papeleta_tipo_a,
                'propietarios' => $propietarios,
                'infractores' => $infractores,
                'remito_informe' => $remito_informe,
                'sistema_reclamo'=>$sistema_reclamo,
                'papeleta'=>$papeleta,
                'pagos'=>$arreglopagos
            ]);

            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => FALSE,
                    'verify_peer_name' => FALSE,
                    'allow_self_signed'=> TRUE
                ],
            ]);

            $pdf->getDomPDF()->setHttpContext($context);

            return $pdf->stream();
        }

        $html = view('reporte.apelacion.'.$formato,[
            'remito'=>$remito,
            'expedientes'=>$expedientes,
            'usuario_encargado' => $usuario_encargado,
            'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta,
            'notificacion_papeleta'       => $notificacion_papeleta,
            'notificacion_papeleta_tipoa' => $notificacion_papeleta_tipoa,
            'notificacion_resolucion'=>$notificacion_resolucion,
            'fec_noti_pap' => $fecha_entre_notif_papeleta,
            'fec_noti_res' => $fecha_entre_notif_resolucion,
            'fec_noti_pap_a' => $fecha_entre_notif_papeleta_tipo_a,
            'fec_noti_res_a' => $fecha_entre_notif_resolucion_tipo_a,
            'propietarios' => $propietarios,
            'infractores'  => $infractores,
            'remito_informe' => $remito_informe,
            'sistema_reclamo'=>$sistema_reclamo,
            'papeleta'=>$papeleta,
            'pagos'=>$arreglopagos
        ])->render();

        // dompdf 0.8 trata el espacio en blanco que rodea a los <p> como contenido:
        // - después de </p>: es una línea vacía; si no entra al final de la hoja, manda el párrafo
        //   anterior COMPLETO a la página siguiente aunque cupiera.
        // - antes de <p> (p. ej. después del sello vistogft): impide que se junten los márgenes de los
        //   dos párrafos y queda un "enter" extra.
        // Quitar ese espacio no cambia el texto del documento.
        $html = preg_replace(['#</p>\s+#', '#\s+(?=<p[\s>])#'], ['</p>', ''], $html);

        $pdf = PDF::loadHTML($html);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function tramiteHojaRuta($id){

        $remito = TramiteRemito::find($id);

        $remito = TramiteRemito::where('numero_secuencia',$remito->numero_secuencia)->orderBy('numero_emision','ASC')->first();

        $remitos =  TramiteRemito::where('numero_secuencia',$remito->numero_secuencia)->orderBy('numero_emision','ASC')->get();

        $pdf = new PDF;

        $pdf = PDF::loadView('reporte.tramite.hoja-ruta',[
            'remito'=>$remito,
            'remitos'=>$remitos,
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function cargo($id){

        $remito = ApelacionRemito::find($id);

        $sistema_resolucion_papeleta = SistemaResolucionPapeleta::where('ID_PAPELETA',$remito->reclamo_procesado->id_papeleta)->orderBy('FEC_REGISTRO', 'DESC')->first();
        $expedientes = ApelacionRemitoExpedinte::where('ID_RECLAMO_PAPELETA_INICIAL',$remito->id_reclamo_papeleta)->get();

        $sistema_reclamo = SistemaReclamo::where('ID_RECLAMO',$remito->reclamo_procesado->id_reclamo)->first();

        $papeleta = SistemaPapeleta::where('ID_PAPELETA',$remito->reclamo_procesado->id_papeleta)->first();

        $formato = $remito->tipo_documento->descripcion;

        $pdf = new PDF;

        $pdf = PDF::loadView('reporte.apelacion.CARGO',[
            'remito'=>$remito,
            'expedientes'=>$expedientes,
            'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta,
            'sistema_reclamo'=>$sistema_reclamo,
            'papeleta'=>$papeleta
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function cargoNotificacion(Request $request, $nro_orden){

        $tipo_orden = $request->query('tipo_orden', 'individual');

        // Una sola llamada al SP que consolida todos los JOINs al servidor enlazado
        $spRows = DB::connection('sqlsrv_api')
            ->select('EXEC DBO.SP_OBTENER_DATOS_CARGOS_PDF ?', [$nro_orden]);

        if (count($spRows) === 0) {
            abort(404, 'No se encontraron documentos para la orden: ' . $nro_orden);
        }

        // Tanto individual como masivo usan el mismo generador por documento
        return $this->generarCargosIndividual($nro_orden, $spRows, $tipo_orden);
    }

    private function generarCargosIndividual($nro_orden, array $spRows, string $tipo_orden = 'individual'){

        // Cargar todos los remitos locales en una sola query con eager-load
        // para preservar accessors (getFechaAttribute, getNumeroDocAttribute)
        // y la relación reclamo_procesado (usada en el componente expedientecargo)
        $numerosEmision = collect($spRows)->pluck('numero_emision')->filter()->all();

        $remitos = ApelacionRemito::whereIn('numero_emision', $numerosEmision)
            ->with('reclamo_procesado')
            ->get()
            ->keyBy('numero_emision');

        $cargos = [];

        foreach ($spRows as $row) {
            $remito = $remitos->get($row->numero_emision);

            if (!$remito) {
                continue;
            }


            $administrado             = new \stdClass();
            $administrado->APE_NOM    = $row->APE_NOM;
            $administrado->DIRECCION  = $row->DIRECCION;
            $administrado->ubigeo     = $row->NOM_UBIGEO; // equivale al accessor ubigeo del modelo
            $administrado->NRO_DOCUMENTO    = $row->NRO_DOCUMENTO ?? '';

            $sistema_reclamo                            = new \stdClass();
            $sistema_reclamo->sistema_reclamo_administrado = $administrado;

            $papeleta              = new \stdClass();
            $papeleta->PLACA       = $row->PLACA;
            $papeleta->NRO_PAPELETA = $row->NRO_PAPELETA;

            $doc                  = new \stdClass();
            $doc->NRO_ORDEN       = $row->NRO_ORDEN;
            $doc->NRO_CORRELATO   = $row->NRO_CORRELATO;
            $doc->CODIGO_BARRA    = $row->CODIGO_BARRA;
            $doc->NRO_EXPEDIENTE  = $row->nro_reclamo  ?? '';
            $doc->NRO_RESOLUCION  = $row->NRO_RESOLUCION ?? '';

            $cargos[] = [
                'remito'                      => $remito,
                'sistema_reclamo'             => $sistema_reclamo,
                'papeleta'                    => $papeleta,
                'doc'                         => $doc,
            ];
        }

        if (empty($cargos)) {
            \Log::warning('cargoNotificacion - sin remitos válidos', [
                'nro_orden'        => $nro_orden,
                'sp_rows_count'    => count($spRows),
                'numeros_emision'  => $numerosEmision,
                'remitos_encontrados' => $remitos->keys()->all(),
            ]);
            abort(404, 'No se encontraron remitos válidos para la orden: ' . $nro_orden);
        }

        $vista = ($tipo_orden === 'masivo')
            ? 'reporte.apelacion.CARGO_NOTIFICACION_MASIVO'
            : 'reporte.apelacion.CARGO_NOTIFICACION_INDIVIDUAL';

        $pdf = PDF::loadView($vista, [
            'cargos'         => ($tipo_orden === 'masivo') ? array_slice($cargos, 0, 1) : $cargos,
            'todosLosCargos' => $cargos,
            'nro_orden'      => $nro_orden,
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer'      => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE,
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream('cargo-notificacion-' . $nro_orden . '.pdf');
    }


    public function informe($id){

        $remito = ApelacionRemito::find($id);

        $expedientes = ApelacionRemitoExpedinte::where('ID_RECLAMO_PAPELETA_INICIAL',$remito->id_reclamo_papeleta)->get();
        $sistema_resolucion_papeleta = SistemaResolucionPapeleta::IsActive()->where('ID_PAPELETA',$remito->reclamo_procesado->id_papeleta)->orderBy('FEC_REGISTRO', 'DESC')->first();
        $sistema_reclamo = SistemaReclamo::where('ID_RECLAMO',$remito->reclamo_procesado->id_reclamo)->first();
        $papeleta = SistemaPapeleta::where('ID_PAPELETA',$remito->reclamo_procesado->id_papeleta)->first();
        $remito_informe = ApelacionRemito::whereRaw("id_reclamo_papeleta = ".$remito->id_reclamo_papeleta." and tipo_documento_id IN ('001') and dependencia_id IN ('00002','00007','00010','00013','00015') AND int_eliminar = '1'")->first();

        $usuario_encargado = 0;
        if(\Carbon\Carbon::parse($remito->fecha)->format('Y-m-d')>='2023-07-17'){
            $usuario_encargado = SeguridadUser::where('id',$remito->users->id_encargado)->first();
        }else{
            $usuario_encargado = new \stdClass();
            $usuario_encargado->nombres = "Usuario no identificado";
            $usuario_encargado->apellidos = "No Identificado";
            $usuario_encargado->cargo = "No Identificado";
            $usuario_encargado->sigla = "ctc";
        }



        $tipodocumento = ($remito->tipo_documento_id == '006') ? '02': '01';

        /* echo "<pre>";
        print_r($remito);
        echo "</pre>";
        exit(); */

        $pdf = new PDF;

        $pdf = PDF::loadView('reporte.apelacion.INFORMEABOGADO'.$tipodocumento,[
            'remito'=>$remito,
            'expedientes'=>$expedientes,
            'usuario_encargado' => $usuario_encargado,
            'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta,
            'remito_informe' => $remito_informe,
            'sistema_reclamo'=>$sistema_reclamo,
            'papeleta'=>$papeleta
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function cargonulidad($id){

        $remito = NulidadRemito::find($id);

        $sistema_resolucion_papeleta = SistemaResolucionPapeleta::where('ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta)->first();

        $propietarios = SistemaPapeletaPropietario::select('*')
        ->join('SISTEMA.UBIGEO', function ($join) {
            $join->on('SISTEMA.UBIGEO.COD_DEPARTAMENTO', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_DPTO')
                    ->on('SISTEMA.UBIGEO.COD_PROVINCIA', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_PROV')
                    ->on('SISTEMA.UBIGEO.COD_DISTRITO', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_DIST');
        })->where([
            ['SISTEMA.PAPELETA_PROPIETARIO.ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['SISTEMA.PAPELETA_PROPIETARIO.INT_ELIMINAR',1],
            ['SISTEMA.UBIGEO.INT_ELIMINAR',1]
        ])->orderBy('ID_PAPELETA_PROPIETARIO','ASC')->get();

        $notificacion_papeleta = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['TIP_NOTIFICACION','005'],
            ['ESTADO','001']
        ])->first();

        $notificacion_papeleta_motivado = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['TIP_NOTIFICACION','005'],
            ['ESTADO','002']
        ])->first();

        $notificacion_resolucion = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['TIP_NOTIFICACION','001'],
            ['ESTADO','001']
        ])->first();

        $notificacion_resolucion_motivado = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['TIP_NOTIFICACION','001'],
            ['ESTADO','002']
        ])->first();

        $papeleta = SistemaPapeleta::where('ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta)->first();

        $formato = $remito->tipo_documento->descripcion;

        $pdf = new PDF;

        $pdf = PDF::loadView('reporte.nulidad.CARGO',[
            'remito'=>$remito,
            'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta,
            'propietarios'=>$propietarios,
            'notificacion_resolucion'=>$notificacion_resolucion,
            'notificacion_resolucion_mot'=>$notificacion_resolucion_motivado,
            'notificacion_papeleta'=>$notificacion_papeleta,
            'notificacion_papeleta_mot'=>$notificacion_papeleta_motivado,
            'papeleta'=>$papeleta
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function filesAcumulado($numero_emision){

        $remito = ApelacionRemito::find($numero_emision);

        $sistema_reclamo_papeleta = SistemaReclamoPapeleta::find($remito->id_reclamo_papeleta);

        // dd($sistema_reclamo_papeleta);

        $id_papeleta = $sistema_reclamo_papeleta->ID_PAPELETA;

        $pdf = \PDFMerger::init();

        $ruta_tmp = Storage::disk('temp1')->getDriver()->getAdapter()->getPathPrefix();

        $sistema_papeleta = SistemaPapeleta::find($id_papeleta);
        $sistema_papeleta->FEC_PAPELETA;
        $papeleta_periodo = Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('Y');
        $papeleta_mes = (int)Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('m');
        $papeleta_dia = (int)Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('d');

        $nro_doc_reclamo = $sistema_reclamo_papeleta->sistema_reclamo->NRO_DOC_RECLAMO;
        $nro_papeleta = $sistema_papeleta->NRO_PAPELETA;

        //papeleta

        $url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/PDF/'.$papeleta_periodo.'/'.$papeleta_mes.'/'.$papeleta_dia.'/'.$nro_papeleta.'.pdf';

        if($this->url_exists($url)){
            $name = $id_papeleta.'_1.pdf';
            Storage::disk('temp1')->put($name, file_get_contents($url));
            $ruta =  $ruta_tmp.'/'.$name;
            $pdf->addPathToPDF($ruta,'all','P');
        }

        //reclamo

        $url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo/'.$nro_doc_reclamo.'.pdf';

        if($this->url_exists($url)){
            $name = $id_papeleta.'_2.pdf';
            Storage::disk('temp1')->put($name,file_get_contents($url));
            $ruta =  $ruta_tmp.'/'.$name;
            $pdf->addPathToPDF($ruta,'all','P');
        }


        //informe final ifi

        $url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/INFORMES_INSTRUCCION/archivo_historico/'.$nro_papeleta.'_ifi.pdf';

        if($this->url_exists($url)){
            $name = $id_papeleta.'_3.pdf';
            Storage::disk('temp1')->put($name,file_get_contents($url));
            $ruta =  $ruta_tmp.'/'.$name;
            $pdf->addPathToPDF($ruta,'all','P');

        }

        //expediente reclamo respusta

        $url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo_respuesta/'.$nro_doc_reclamo.'-'.$nro_papeleta.'.pdf';

        if($this->url_exists($url)){
            $name = $id_papeleta.'_4.pdf';
            Storage::disk('temp1')->put($name,file_get_contents($url));
            $ruta =  $ruta_tmp.'/'.$name;
            $pdf->addPathToPDF($ruta,'all','P');
        }

        //resolucion de sancion

        $url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/RESOLUCIONES_OFICIO/archivo_historico/'.$nro_papeleta.'_res_sancion.pdf';

        if($this->url_exists($url)){
            $name = $id_papeleta.'_5.pdf';
            Storage::disk('temp1')->put($name,file_get_contents($url));
            $ruta =  $ruta_tmp.'/'.$name;
            $pdf->addPathToPDF($ruta,'all','P');
        }

        $i = 6;
        //
        $data = ApelacionRemitoExpedinte::where('id_reclamo_papeleta_inicial',$remito->id_reclamo_papeleta)->get();


        foreach($data as $key => $value){

            $sistema_reclamo_papeleta = SistemaReclamoPapeleta::find($value->id_reclamo_papeleta);

            $nro_doc_reclamo = $sistema_reclamo_papeleta->sistema_reclamo->NRO_DOC_RECLAMO;

            $url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo/'.$nro_doc_reclamo.'.pdf';

            if($this->url_exists($url)){
                $name = $id_papeleta.'_'.$i.'.pdf';
                Storage::disk('temp1')->put($name,file_get_contents($url));
                $ruta =  $ruta_tmp.'/'.$name;
                $pdf->addPathToPDF($ruta,'all','P');
            }
            $i++;
        }

        $pdf->merge();
        $pdf->inline();

    }

    public function filesAcumuladoNulidad($numero_emision){

        $remito = NulidadRemito::with('nulidad_proceso_papeleta')->find($numero_emision);

        $id_papeleta = $remito->nulidad_proceso_papeleta->id_papeleta;
        $contador_documentos = 0;
        // dd($sistema_reclamo_papeleta);

        //$id_papeleta = $sistema_reclamo_papeleta->ID_PAPELETA;

        $pdf = \PDFMerger::init();

        $ruta_tmp = Storage::disk('temp1')->getDriver()->getAdapter()->getPathPrefix();

        $sistema_papeleta = SistemaPapeleta::find($id_papeleta);
        $sistema_papeleta->FEC_PAPELETA;
        $papeleta_periodo = Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('Y');
        $papeleta_mes = (int)Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('m');
        $papeleta_dia = (int)Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('d');
        $nro_papeleta = $sistema_papeleta->NRO_PAPELETA;
        $sistema_reclamo_papeleta = SistemaReclamoPapeleta::find($remito->id_reclamo_papeleta);
        if($sistema_reclamo_papeleta){
            $nro_doc_reclamo = $sistema_reclamo_papeleta->sistema_reclamo->NRO_DOC_RECLAMO;

        }
        //papeleta

        $url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/PDF/'.$papeleta_periodo.'/'.$papeleta_mes.'/'.$papeleta_dia.'/'.$nro_papeleta.'.pdf';

        if($this->url_exists($url)){
            $name = $id_papeleta.'_1.pdf';
            Storage::disk('temp1')->put($name, file_get_contents($url));
            $ruta =  $ruta_tmp.'/'.$name;
            $pdf->addPathToPDF($ruta,'all','P');
            $contador_documentos+=$contador_documentos;
        }

        //reclamo

        if($sistema_reclamo_papeleta){
            $url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo/'.$nro_doc_reclamo.'.pdf';

            if($this->url_exists($url)){
                $name = $id_papeleta.'_2.pdf';
                Storage::disk('temp1')->put($name,file_get_contents($url));
                $ruta =  $ruta_tmp.'/'.$name;
                $pdf->addPathToPDF($ruta,'all','P');
                $contador_documentos+=$contador_documentos;
            }
        }


        //informe final ifi

        $url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/INFORMES_INSTRUCCION/archivo_historico/'.$nro_papeleta.'_ifi.pdf';

        if($this->url_exists($url)){
            $name = $id_papeleta.'_3.pdf';
            Storage::disk('temp1')->put($name,file_get_contents($url));
            $ruta =  $ruta_tmp.'/'.$name;
            $pdf->addPathToPDF($ruta,'all','P');
            $contador_documentos+=$contador_documentos;

        }

        //expediente reclamo respusta
        if($sistema_reclamo_papeleta){
            $url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo_respuesta/'.$nro_doc_reclamo.'-'.$nro_papeleta.'.pdf';

            if($this->url_exists($url)){
                $name = $id_papeleta.'_4.pdf';
                Storage::disk('temp1')->put($name,file_get_contents($url));
                $ruta =  $ruta_tmp.'/'.$name;
                $pdf->addPathToPDF($ruta,'all','P');
                $contador_documentos+=$contador_documentos;
            }
        }

        //resolucion de sancion

        $url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/RESOLUCIONES_OFICIO/archivo_historico/'.$nro_papeleta.'_res_sancion.pdf';

        if($this->url_exists($url)){
            $name = $id_papeleta.'_5.pdf';
            Storage::disk('temp1')->put($name,file_get_contents($url));
            $ruta =  $ruta_tmp.'/'.$name;
            $pdf->addPathToPDF($ruta,'all','P');
            $contador_documentos+=$contador_documentos;
        }

        $i = 6;
        //
        $data = ApelacionRemitoExpedinte::where('id_reclamo_papeleta_inicial',$remito->id_reclamo_papeleta)->get();

        if($data){


            foreach($data as $key => $value){

                $sistema_reclamo_papeleta = SistemaReclamoPapeleta::find($value->id_reclamo_papeleta);

                $nro_doc_reclamo = $sistema_reclamo_papeleta->sistema_reclamo->NRO_DOC_RECLAMO;

                $url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo/'.$nro_doc_reclamo.'.pdf';

                if($this->url_exists($url)){
                    $name = $id_papeleta.'_'.$i.'.pdf';
                    Storage::disk('temp1')->put($name,file_get_contents($url));
                    $ruta =  $ruta_tmp.'/'.$name;
                    $pdf->addPathToPDF($ruta,'all','P');
                    $contador_documentos+=$contador_documentos;
                }
                $i++;
            }
        }

        if($contador_documentos == 0){
            echo "<h4 style='font-family: comic sans ms;color: #AE2E12'>No existen documentos para unirlos en un archivo PDF.</h4>";
        }else{
            $pdf->merge();
            $pdf->inline();
        }



    }

    public function test($id){

        $ids = [469,468,467];

        $data = DepositoPapeleta::isActive()
        ->whereIn('id_deposito',$ids)
        ->orderBy('insoluto','ASC')
        ->get();

        $numeroCuotas = 0;

        foreach($data as $value){

            $numeroCuotasTmp = $value->fraccionamiento_categoria->cant_cuotas;
            if($numeroCuotasTmp>=$numeroCuotas){
                $numeroCuotas = $numeroCuotasTmp;
            }
        }

        return view('reporte.test',[
            'numeroCuotas'=> $numeroCuotas,
            'papeletas' => $data,
        ]);
        // $pdf = PDF::loadView('reporte.test',[
        //     'numeroCuotas'=> $numeroCuotas,
        //     'papeletas' => $data,
        // ]);

        // return $pdf->stream();
    }
    //nulidades
    public function remitonulidad($id){

        $remito = NulidadRemito::find($id);
        $papeleta = SistemaPapeleta::where('ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta)->first();
        //$propietarios = SistemaPapeletaPropietario::IsActive()->where('ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta)->orderBy('ID_PAPELETA_PROPIETARIO','ASC')->get();

        $propietarios = SistemaPapeletaPropietario::select('*')
        ->join('SISTEMA.UBIGEO', function ($join) {
            $join->on('SISTEMA.UBIGEO.COD_DEPARTAMENTO', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_DPTO')
                    ->on('SISTEMA.UBIGEO.COD_PROVINCIA', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_PROV')
                    ->on('SISTEMA.UBIGEO.COD_DISTRITO', '=', 'SISTEMA.PAPELETA_PROPIETARIO.COD_DIST');
        })->where([
            ['SISTEMA.PAPELETA_PROPIETARIO.ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['SISTEMA.PAPELETA_PROPIETARIO.INT_ELIMINAR',1],
            ['SISTEMA.UBIGEO.INT_ELIMINAR',1]
        ])->orderBy('ID_PAPELETA_PROPIETARIO','ASC')->get();

        $notificacion_papeleta = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['TIP_NOTIFICACION','005'],
            ['ESTADO','001']
        ])->first();

        $notificacion_papeleta_motivado = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['TIP_NOTIFICACION','005'],
            ['ESTADO','002']
        ])->first();

        $notificacion_resolucion = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['TIP_NOTIFICACION','001'],
            ['ESTADO','001']
        ])->first();

        $notificacion_resolucion_motivado = SistemaNotificacionDocumentos::where([
            ['ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta],
            ['TIP_NOTIFICACION','001'],
            ['ESTADO','002']
        ])->first();

        //echo json_encode($propietarios);

        $sistema_resolucion_papeleta = SistemaResolucionPapeleta::where('ID_PAPELETA',$remito->nulidad_proceso_papeleta->id_papeleta)->first();
        $informe = NulidadRemito::find($remito->numero_emision_inicial)->first();

        $formato = $remito->tipo_documento->formato;

        if($remito->tipo_documento_id!=ApelacionTipoDocumento::ID_OTROS){
            $formato.= $remito->tipo;
        }

        $fec_entrega_format = $papeleta->getSistemaPapeletaDiasHabiles(Carbon::parse($notificacion_resolucion->FEC_ENTREGA)->format('Y-m-d'));
        $fec_entrega_format2 = Carbon::parse($fec_entrega_format)->format('Y-m-d');

        $pdf = new PDF;

        $pdf = PDF::loadView('reporte.nulidad.'.$formato,[
            'remito'  => $remito,
            'papeleta' => $papeleta,
            'informe'  => $informe,
            'sistema_resolucion_papeleta'=>$sistema_resolucion_papeleta,
            'propietarios'=>$propietarios,
            'notificacion_resolucion'=>$notificacion_resolucion,
            'notificacion_resolucion_mot'=>$notificacion_resolucion_motivado,
            'notificacion_papeleta'=>$notificacion_papeleta,
            'notificacion_papeleta_mot'=>$notificacion_papeleta_motivado,
            'fec_noti_pap' => $this->getFechaDayMonthTextYear($notificacion_papeleta->FEC_ENTREGA),
            'fec_noti_res' => $this->getFechaDayMonthTextYear($notificacion_resolucion->FEC_ENTREGA),
            'fec_noti_consentido' => $this->getFechaDayMonthTextYear($fec_entrega_format2)
        ]);

        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed'=> TRUE
            ],
        ]);

        $pdf->getDomPDF()->setHttpContext($context);

        return $pdf->stream();
    }

    public function getFechaDayMonthTextYear($fecha){

        $fecha = Carbon::parse($fecha);

        $mes = ucfirst($this->meses[($fecha->format('n')) - 1]);

        $periodo = Carbon::parse($fecha)->format('Y');

        $dia = Carbon::parse($fecha)->format('d');

        return $dia.' de '.$mes.' del '.$periodo;
    }


}
