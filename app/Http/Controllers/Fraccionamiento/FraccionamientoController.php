<?php

namespace App\Http\Controllers\Fraccionamiento;

use App\Detalle;
use App\Fraccionamiento;
use App\Http\Controllers\Controller;
use App\Mail\EnviarSolicitudDesaprobada;
use App\Mail\fraccionamiento\EnviarResolucionAprobado;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoCuota;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaNumerosBloques;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamo;
use App\Models\SERVCTCCALLAO4\SistemaReclamoAdministrado;
use App\Models\SERVCTCCALLAO4\SistemaReclamoPapeleta;
use App\NumerosBloques;
use App\ResolucionPerdida;
use App\Traits\FraccionamientoTrait;
use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use PDF;
use Illuminate\Support\Facades\Storage;
use App\Traits\FechaTrait;
use App\Traits\GlobalTrait;
use PDFMerger;

class FraccionamientoController extends Controller
{
    use FraccionamientoTrait,FechaTrait,GlobalTrait;

    public function index(Request $request){

        $data = Fraccionamiento::with('estado','fraccionamiento_file')->isActive()->where(function($q)use($request){

            $q = $q->where('estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO);

            if($request->dni!=null){
                $q = $q->where('dni','like','%'.$request->dni.'%');
            }
            if($request->solicitante!=null){
                $q = $q->where('solicitante','like','%'.$request->solicitante.'%');
            }
            if($request->placa!=null){
                $q = $q->where('placa','like','%'.$request->placa.'%');
            }
            if($request->papeleta!=null){
                $q = $q->where('papeleta','like','%'.$request->papeleta.'%');
            }
            if($request->estado_id!=null){
                $q = $q->where('estado_id',$request->estado_id);
            }
            if($request->fecha_desde!=null && $request->fecha_hasta!=null){
                $q = $q->whereBetween(DB::raw('convert(varchar, fecha, 23)'),[$request->fecha_desde, $request->fecha_hasta]);
            }

            if($request->ind_coactivo!=null){
                if($request->ind_coactivo==1){
                    $q = $q->whereNotNull('nro_expediente');
                }else{
                    $q = $q->whereNull('nro_expediente');
                }
            }

            if($request->por_notificar){
                $q = $q->whereNotNull('id_reclamo');
                $q = $q->where('estado_id',Detalle::ID_FRACCIONAMIENTO_PARA_EVALULAR);
            }

            $user = Auth::user();

            if($user->role=='admin' || $user->role=='gerente' || $user->role=='usuario_fraccionamiento_transito'){
                $q = $q->whereNull('nro_expediente');
            }

            if($user->role=='usuario_fraccionamiento_coactivo'){
                $q = $q->whereNotNull('nro_expediente');
            }

            return $q;
        })
        ->orderBy('id','DESC')
        ->paginate(10);

        $resoluciones_ordinario = Fraccionamiento::where(function($q)use($request){

            $q = $q->whereNull('nro_expediente');

            $q = $q->whereIn('estado_id',[46,47]); //50

            if($request->fecha_desde!=null && $request->fecha_hasta!=null){
                $q = $q->whereBetween(DB::raw('convert(varchar, fecha, 23)'),[$request->fecha_desde, $request->fecha_hasta]);
            }
            if($request->estado_id!=null){
                $q = $q->where('estado_id',$request->estado_id);
            }
            return $q;
        })
        ->get()
        ->count();

        $resoluciones_coactivo = Fraccionamiento::where(function($q)use($request){

            $q = $q->whereNotNull('nro_expediente');

            $q = $q->whereIn('estado_id',[46,47]);

            if($request->fecha_desde!=null && $request->fecha_hasta!=null){
                $q = $q->whereBetween(DB::raw('convert(varchar, fecha, 23)'),[$request->fecha_desde, $request->fecha_hasta]);
            }
            if($request->estado_id!=null){
                $q = $q->where('estado_id',$request->estado_id);
            }
            return $q;
        })
        ->get()
        ->count();

        $solicitudes_ordinario = Fraccionamiento::where('estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO)
        ->where(function($q)use($request){

            $q = $q->whereNull('nro_expediente');

            if($request->fecha_desde!=null && $request->fecha_hasta!=null){
                $q = $q->whereBetween(DB::raw('convert(varchar, fecha, 23)'),[$request->fecha_desde, $request->fecha_hasta]);
            }
            if($request->estado_id!=null){
                $q = $q->where('estado_id',$request->estado_id);
            }
            return $q;
        })
        ->get()->count();

        $solicitudes_coactivo = Fraccionamiento::where('estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO)
        ->where(function($q)use($request){

            $q = $q->whereNotNull('nro_expediente');

            if($request->fecha_desde!=null && $request->fecha_hasta!=null){
                $q = $q->whereBetween(DB::raw('convert(varchar, fecha, 23)'),[$request->fecha_desde, $request->fecha_hasta]);
            }
            if($request->estado_id!=null){
                $q = $q->where('estado_id',$request->estado_id);
            }
            return $q;
        })
        ->get()->count();

        return response()->json([
            'data'=>$data,
            'solicitudes_ordinario'=>$solicitudes_ordinario,
            'solicitudes_coactivo'=>$solicitudes_coactivo,
            'resoluciones_ordinario'=>$resoluciones_ordinario,
            'resoluciones_coactivo'=>$resoluciones_coactivo
        ],200);
    }

    public function aprobar(Request $request){

        $this->validate($request,[
            //'periodo' => 'required|digits:4|integer|size:'.date('Y'),
            'periodo' => 'required|digits:4|integer',
            'fec_doc_reclamo'=>'date_format:d/m/Y',
            'nro_folios'=>'integer|min:1',
        ],[
            'periodo.digits'=>'El campo año debe tener :digits dígitos',
            'periodo.size'=>'El campo año no puede ser diferente al año actual :size',
            'fec_doc_reclamo.date'=>'El campo fecha de ser una fecha valida',
            'nro_folios.min'=>'El campo el numero de folios debe ser mayor o igual a :min',
            'fec_doc_reclamo.date_format'=>'El campo fecha debe tener el siguiente formato dia/mes/año',
        ]);

        $fraccionamiento = Fraccionamiento::find($request->id);

        if(!$this->validateRoleByUser($fraccionamiento)){
            $tipo = ($fraccionamiento->nro_expediente!=null)?'coactivo':'ordinario';
            $mensaje = 'No autorizado para generar resoluciones de fraccionamiento '.$tipo;
            return response()->json(['error'=>[$mensaje]],422);
        }

        try {

            DB::beginTransaction('sqlsrv_saitt');

            $NRO_DOC_RESPUESTA = $this->generarNumeroBloque($fraccionamiento);

            if($NRO_DOC_RESPUESTA==0){
                return response()->json(['error'=>['Ya no hay número de resolución disponible']],422);
            }

            $nro_doc_reclamo = $this->getNumeroExpediente($request);

            $sistema_reclamo = SistemaReclamo::where('NRO_DOC_RECLAMO',trim($nro_doc_reclamo))->first();
            //print_r($sistema_reclamo);

            if(is_null($sistema_reclamo)){

                //registro en sistema reclamo
                $sistema_reclamo = new SistemaReclamo();
                $sistema_reclamo->AREA_ATENCION = '001';
                $sistema_reclamo->TIP_DOC_RECLAMO = '002';
                $sistema_reclamo->NRO_DOC_RECLAMO = $nro_doc_reclamo;
                $sistema_reclamo->FEC_DOC_RECLAMO = Carbon::parse($this->getFecDocReclamo($request->fec_doc_reclamo))->format('Y-m-d');
                $sistema_reclamo->TELEFONO_SOLICITANTE = $fraccionamiento->celular;
                $sistema_reclamo->MAIL_SOLICITANTE = $fraccionamiento->correo;
                $sistema_reclamo->TIP_SOLICITANTE = $this->getTipoSolicitante($fraccionamiento->tipo_persona_id);
                $sistema_reclamo->TIP_SOLICITUD = '035';
                $sistema_reclamo->NRO_FOLIOS = $request->nro_folios;
                $sistema_reclamo->ID_REGISTRO = 1;
                $sistema_reclamo->FEC_REGISTRO = Carbon::now();
                $sistema_reclamo->INT_ELIMINAR = 1;
                $sistema_reclamo->save();

                //registro sistema reclamo papeleta
                $sistema_reclamo_papeleta = new SistemaReclamoPapeleta();
                $sistema_reclamo_papeleta->ID_RECLAMO = $sistema_reclamo->ID_RECLAMO;
                $sistema_reclamo_papeleta->ID_PAPELETA = $fraccionamiento->id_papeleta;
                $sistema_reclamo_papeleta->ESTADO = '003';
                $sistema_reclamo_papeleta->RESPUESTA = '013';
                $sistema_reclamo_papeleta->ID_USUARIO_RESPUESTA = '155';
                $sistema_reclamo_papeleta->TIP_DOC_RESPUESTA = '001';
                $sistema_reclamo_papeleta->NRO_DOC_RESPUESTA = substr( "000000". $NRO_DOC_RESPUESTA, -6).'-'.date('Y'); //resolución
                $sistema_reclamo_papeleta->NRO_VAL_RESPUESTA = $NRO_DOC_RESPUESTA;
                $sistema_reclamo_papeleta->FEC_DOC_RESPUESTA = Carbon::now()->format('Y-m-d');
                $sistema_reclamo_papeleta->ID_REGISTRO = 1;
                $sistema_reclamo_papeleta->FEC_REGISTRO = Carbon::now();
                $sistema_reclamo_papeleta->INT_ELIMINAR = 1;
                $sistema_reclamo_papeleta->save();

                //sistema reclamo admiistrado
                $sistema_reclamo_administrado = new SistemaReclamoAdministrado();
                $sistema_reclamo_administrado->ID_RECLAMO = $sistema_reclamo->ID_RECLAMO;
                $sistema_reclamo_administrado->TIP_DOCUMENTO = '002';
                $sistema_reclamo_administrado->NRO_DOCUMENTO = $fraccionamiento->dni;
                $sistema_reclamo_administrado->APE_NOM = $fraccionamiento->solicitante;
                $sistema_reclamo_administrado->DIRECCION = $fraccionamiento->direccion;
                $sistema_reclamo_administrado->COD_PAIS = '01';
                $sistema_reclamo_administrado->COD_DPTO = '24';
                $sistema_reclamo_administrado->COD_PROV = '01';
                $sistema_reclamo_administrado->COD_DIST = '02';
                $sistema_reclamo_administrado->ID_REGISTRO = 1;
                $sistema_reclamo_administrado->FEC_REGISTRO = Carbon::now();
                $sistema_reclamo_administrado->INT_ELIMINAR = 1;
                $sistema_reclamo_administrado->save();

            }else{

                $sistema_reclamo_papeleta = SistemaReclamoPapeleta::where('ID_RECLAMO',$sistema_reclamo->ID_RECLAMO)->first();
                $sistema_reclamo_papeleta->ESTADO = '003';
                $sistema_reclamo_papeleta->RESPUESTA = '013';
                $sistema_reclamo_papeleta->TIP_DOC_RESPUESTA = '001';
                $sistema_reclamo_papeleta->NRO_DOC_RESPUESTA = substr( "000000". $NRO_DOC_RESPUESTA, -6).'-'.date('Y'); //resolución
                $sistema_reclamo_papeleta->NRO_VAL_RESPUESTA = $NRO_DOC_RESPUESTA;
                $sistema_reclamo_papeleta->FEC_DOC_RESPUESTA = Carbon::now()->format('Y-m-d');
                $sistema_reclamo_papeleta->ID_MODIFICA = 1;
                $sistema_reclamo_papeleta->FEC_MODIFICA = Carbon::now();
                $sistema_reclamo_papeleta->save();
            }

            //calcular fraccionamiento
            $data = $this->calcularFraccionamiento($fraccionamiento->papeleta,$fraccionamiento->fraccionamiento_detalle()->count());

            $valor = SistemaFraccionamiento::max('NRO_VALOR')+1;
            $papeleta = $fraccionamiento->papeleta;
            $monto_total = $fraccionamiento->monto_papeleta;

            //registro el fraccionamiento
            $sistema_fraccionamiento = new SistemaFraccionamiento();
            $sistema_fraccionamiento->NRO_VALOR = $valor;
            $sistema_fraccionamiento->NRO_FRACCIONAMIENTO = '001-'.'000000'.$valor.'-'.date('Y');
            $sistema_fraccionamiento->FEC_FRACCIONAMIENTO = Carbon::now()->format('Y-m-d');
            $sistema_fraccionamiento->DIRECCION = $fraccionamiento->direccion;
            $sistema_fraccionamiento->DISTRITO_TRANS = NULL;
            $sistema_fraccionamiento->TIP_DOCUMENTO = '002';
            $sistema_fraccionamiento->NRO_DOCUMENTO = $fraccionamiento->dni;
            $sistema_fraccionamiento->TELEFONO_CASA = NULL;
            $sistema_fraccionamiento->TELEFONO_CELULAR = $fraccionamiento->celular;
            $sistema_fraccionamiento->CORREO =  $fraccionamiento->email;
            $sistema_fraccionamiento->NRO_CUOTA = $fraccionamiento->fraccionamiento_detalle()->count();
            $sistema_fraccionamiento->EST_PROCESO = '001';
            $sistema_fraccionamiento->EST_MOVIMIENTO = '001';
            $sistema_fraccionamiento->FEC_REGISTRO = Carbon::now();
            $sistema_fraccionamiento->INT_ELIMINAR = 1;
            $sistema_fraccionamiento->SITUACIONFRACCIO = 'SOLICITA';
            $sistema_fraccionamiento->ID_RECLAMO = $sistema_reclamo->ID_RECLAMO;
            $sistema_fraccionamiento->save();

            //registro el fraccionamiento papeleta
            $sistema_fraccionamiento_papeleta = new SistemaFraccionamientoPapeleta();
            $sistema_fraccionamiento_papeleta->ID_FRACCIONAMIENTO = $sistema_fraccionamiento->ID_FRACCIONAMIENTO;
            $sistema_fraccionamiento_papeleta->ID_PAPELETA = $fraccionamiento->id_papeleta;
            $sistema_fraccionamiento_papeleta->MON_INSOLUTO = $monto_total;
            $sistema_fraccionamiento_papeleta->FEC_REGISTRO = Carbon::now();
            $sistema_fraccionamiento_papeleta->INT_ELIMINAR = 1;
            $sistema_fraccionamiento_papeleta->save();

            //regstro fraccionamiento cuotas
            foreach($data as $key => $valor){

                $nro_cuota = $key+1;

                $sistema_fraccioanamiento_cuota = new SistemaFraccionamientoCuota();
                $sistema_fraccioanamiento_cuota->ID_FRACCIONAMIENTO = $sistema_fraccionamiento->ID_FRACCIONAMIENTO;
                $sistema_fraccioanamiento_cuota->CODIGO_CUOTA = $papeleta.'-'.substr('00'.$nro_cuota, -2, 2);
                $sistema_fraccioanamiento_cuota->NRO_CUOTA = $nro_cuota;
                $sistema_fraccioanamiento_cuota->MON_INSOLUTO = $valor['mon_insoluto'];
                $sistema_fraccioanamiento_cuota->MON_fACTOR = $valor['mon_factor'];
                $sistema_fraccioanamiento_cuota->MON_COSTAS = $valor['mon_costas'];
                $sistema_fraccioanamiento_cuota->MON_GA = $valor['mon_ga'];
                $sistema_fraccioanamiento_cuota->MON_GE = $valor['mon_ge'];
                $sistema_fraccioanamiento_cuota->MON_INTERES = $valor['mon_interes'];
                $sistema_fraccioanamiento_cuota->MON_TOTAL = $valor['mon_total'];
                $sistema_fraccioanamiento_cuota->FEC_VENCIMIENTO = Carbon::parse($valor['fec_vencimiento'])->format('Y-m-d');
                $sistema_fraccioanamiento_cuota->EST_PROCESO = '001';
                $sistema_fraccioanamiento_cuota->EST_MOVIMIENTO = '001';
                $sistema_fraccioanamiento_cuota->FEC_REGISTRO = Carbon::now();
                $sistema_fraccioanamiento_cuota->INT_ELIMINAR = 1;
                $sistema_fraccioanamiento_cuota->save();
            }

            DB::commit('sqlsrv_saitt');

        }catch(Exception $e){
            DB::rollBack('sqlsrv_saitt');
            return response()->json(['error'=>[$e->getMessage()]],422);
        }

        $fraccionamiento->id_fraccionamiento = $sistema_fraccionamiento->ID_FRACCIONAMIENTO;
        $fraccionamiento->id_reclamo = $sistema_reclamo->ID_RECLAMO;
        $fraccionamiento->save();

        $this->recalcularFechaVencimientoCuota($sistema_fraccionamiento,$fraccionamiento->ind_coactivo);

        $sistema_papeleta = SistemaPapeleta::find($fraccionamiento->id_papeleta);
        $sistema_papeleta->EST_MOVIMIENTO = '021';
        $sistema_papeleta->save();

        //descargar resolución
        //$this->guardarResolucion($fraccionamiento->id);

        $nombre_pdf = $this->getNombreFileResolucion($fraccionamiento->id);

        $sistema_reclamo->sistema_reclamo_papeleta->RUT_DOCUMENTO_RESPUESTA = "\\\\".date('Y')."\\\\".$nombre_pdf.'.pdf';
        $sistema_reclamo->sistema_reclamo_papeleta->save();

        return response()->json($sistema_reclamo,200);

    }

    public function desaprobarConExpediente(Request $request){

        $this->validate($request,[
            //'periodo' => 'required|digits:4|integer|size:'.date('Y'),
            'periodo' => 'required|digits:4|integer',
            'fec_doc_reclamo'=>'date_format:d/m/Y',
            'nro_folios'=>'integer|min:1',
        ],[
            'periodo.digits'=>'El campo año debe tener :digits dígitos',
            'periodo.size'=>'El campo año no puede ser diferente al año actual :size',
            'fec_doc_reclamo.date'=>'El campo fecha de ser una fecha valida',
            'nro_folios.min'=>'El campo el numero de folios debe ser mayor o igual a :min',
            'fec_doc_reclamo.date_format'=>'El campo fecha debe tener el siguiente formato dia/mes/año',
        ]);

        $fraccionamiento = Fraccionamiento::find($request->id);

        if(!$this->validateRoleByUser($fraccionamiento)){
            $tipo = ($fraccionamiento->nro_expediente!=null)?'coactivo':'ordinario';
            $mensaje = 'No autorizado para generar resoluciones de fraccionamiento '.$tipo;
            return response()->json(['error'=>[$mensaje]],422);
        }

        try{

            DB::beginTransaction('sqlsrv_saitt');

            $nro_doc_reclamo = $this->getNumeroExpediente($request);

            $sistema_reclamo = SistemaReclamo::where('NRO_DOC_RECLAMO',$nro_doc_reclamo)->first();

            if(!$sistema_reclamo){

                //registro en sistema papeleta
                $sistema_reclamo = new SistemaReclamo();
                $sistema_reclamo->AREA_ATENCION = '001';
                $sistema_reclamo->TIP_DOC_RECLAMO = '002';
                $sistema_reclamo->NRO_DOC_RECLAMO = $nro_doc_reclamo;
                $sistema_reclamo->FEC_DOC_RECLAMO = Carbon::parse($this->getFecDocReclamo($request->fec_doc_reclamo))->format('Y-m-d');
                $sistema_reclamo->TELEFONO_SOLICITANTE = $fraccionamiento->celular;
                $sistema_reclamo->MAIL_SOLICITANTE = $fraccionamiento->correo;
                $sistema_reclamo->TIP_SOLICITANTE = $this->getTipoSolicitante($fraccionamiento->tipo_persona_id);
                $sistema_reclamo->TIP_SOLICITUD = '035';
                $sistema_reclamo->NRO_FOLIOS = $request->nro_folios;
                $sistema_reclamo->ID_REGISTRO = 1;
                $sistema_reclamo->FEC_REGISTRO = Carbon::now();
                $sistema_reclamo->INT_ELIMINAR = 1;
                $sistema_reclamo->save();

                //registro sistema reclamo papeleta
                $sistema_reclamo_papeleta = new SistemaReclamoPapeleta();
                $sistema_reclamo_papeleta->ID_RECLAMO = $sistema_reclamo->ID_RECLAMO;
                $sistema_reclamo_papeleta->ID_PAPELETA = $fraccionamiento->id_papeleta;
                $sistema_reclamo_papeleta->ESTADO = '003';
                $sistema_reclamo_papeleta->RESPUESTA = '007';
                $sistema_reclamo_papeleta->ID_USUARIO_RESPUESTA = '155';
                $sistema_reclamo_papeleta->TIP_DOC_RESPUESTA = '002';
                $sistema_reclamo_papeleta->ID_REGISTRO = 1;
                $sistema_reclamo_papeleta->FEC_REGISTRO = Carbon::now()->format('Y-m-d');
                $sistema_reclamo_papeleta->INT_ELIMINAR = 1;
                $sistema_reclamo_papeleta->save();

                //sistema reclamo admiistrado
                $sistema_reclamo_administrado = new SistemaReclamoAdministrado();
                $sistema_reclamo_administrado->ID_RECLAMO = $sistema_reclamo->ID_RECLAMO;
                $sistema_reclamo_administrado->TIP_DOCUMENTO = '002';
                $sistema_reclamo_administrado->NRO_DOCUMENTO = $fraccionamiento->dni;
                $sistema_reclamo_administrado->APE_NOM = $fraccionamiento->solicitante;
                $sistema_reclamo_administrado->DIRECCION = $fraccionamiento->direccion;
                $sistema_reclamo_administrado->COD_PAIS = '01';
                $sistema_reclamo_administrado->COD_DPTO = '24';
                $sistema_reclamo_administrado->COD_PROV = '01';
                $sistema_reclamo_administrado->COD_DIST = '02';
                $sistema_reclamo_administrado->ID_REGISTRO = 1;
                $sistema_reclamo_administrado->FEC_REGISTRO = Carbon::now()->format('Y-m-d');
                $sistema_reclamo_administrado->INT_ELIMINAR = 1;
                $sistema_reclamo_administrado->save();

            }else{

                $sistema_reclamo_papeleta = SistemaReclamoPapeleta::where('ID_RECLAMO',$sistema_reclamo->ID_RECLAMO)->first();
                $sistema_reclamo_papeleta->ESTADO = '003';
                $sistema_reclamo_papeleta->RESPUESTA = '007';
                $sistema_reclamo_papeleta->TIP_DOC_RESPUESTA = '006';
                $sistema_reclamo_papeleta->ID_MODIFICA = 1;
                $sistema_reclamo_papeleta->FEC_MODIFICA = Carbon::now()->format('Y-m-d');
                $sistema_reclamo_papeleta->save();
            }

            DB::commit('sqlsrv_saitt');

        }catch(Exception $e){
            DB::rollBack('sqlsrv_saitt');
            return response()->json(['error'=>[$e->getMessage()]],422);
        }

        $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_DESAPROBADO;
        $fraccionamiento->observacion = $request->observacion;
        $fraccionamiento->fecha_observacion = Carbon::now()->format('Y-m-d H:i:s');
        $fraccionamiento->save();


        if (config('app.env') == 'prod'){
            $email = $fraccionamiento->correo;
            $emails = ['sistemassupe@municallao.gob.pe','sgps.odssttmu@municallao.gob.pe','gtmu07@municallao.gob.pe']; //correos
        }

        if (config('app.env') == 'local'){
            $email = $fraccionamiento->correo;
            $emails = ['sistemassupe@municallao.gob.pe'];
        }

        Mail::to($email)
        ->bcc($emails,config('app.name').' - SOLICITUD DESAPROBADA '.$fraccionamiento->papeleta)
        ->queue(new EnviarSolicitudDesaprobada($fraccionamiento));

        return response()->json($sistema_reclamo,200);
    }

    public function desaprobarSinExpediente(Request $request){

        $fraccionamiento = Fraccionamiento::find($request->id);

        if(!$this->validateRoleByUser($fraccionamiento)){
            $tipo = ($fraccionamiento->nro_expediente!=null)?'coactivo':'ordinario';
            $mensaje = 'No autorizado para generar resoluciones de fraccionamiento '.$tipo;
            return response()->json(['error'=>[$mensaje]],422);
        }

        $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_DESAPROBADO;
        $fraccionamiento->observacion = $request->observacion;
        $fraccionamiento->fecha_observacion = Carbon::now()->format('Y-m-d H:i:s');
        $fraccionamiento->save();

        $emails = [];

        if (config('app.env') == 'prod'){
            $email = $fraccionamiento->correo;

            if($fraccionamiento->nro_expediente){
                $emails = ['llggmze@hotmail.com','GECT@MUNICALLAO.GOB.PE'];
            }
        }

        if (config('app.env') == 'local'){
            $email = $fraccionamiento->correo;
            $emails = ['yavidamian@gmail.com'];
        }

        Mail::to($email)
        ->bcc($emails,config('app.name').' - SOLICITUD DESAPROBADA '.$fraccionamiento->papeleta)
        ->queue(new EnviarSolicitudDesaprobada($fraccionamiento));

        return response()->json('OK',200);
    }

    public function notificar(Request $request){
        $fraccionamiento = Fraccionamiento::find($request->id);

        if(!$this->validateRoleByUser($fraccionamiento)){
            $tipo = ($fraccionamiento->nro_expediente!=null)?'coactivo':'ordinario';
            $mensaje = 'No autorizado para generar resoluciones de fraccionamiento '.$tipo;
            return response()->json(['error'=>[$mensaje]],422);
        }

        $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_APROBADO;
        $fraccionamiento->save();

        $sistema_reclamo  = SistemaReclamo::find($fraccionamiento->id_reclamo);
        $sistema_reclamo_papeleta = $sistema_reclamo->sistema_reclamo_papeleta;
        $sistema_fraccionamiento = SistemaFraccionamiento::find($fraccionamiento->id_fraccionamiento);

        $emails = [];

        if (config('app.env') == 'prod'){
            $email = $fraccionamiento->correo;
            if($fraccionamiento->nro_expediente){
                $emails = ['sistemassupe@municallao.gob.pe','sgps.odssttmu@municallao.gob.pe','gtmu07@municallao.gob.pe'];
            }
        }

        if (config('app.env') == 'local'){
            $email = $fraccionamiento->correo;
            $emails = ['sistemassupe@municallao.gob.pe','sgps.odssttmu@municallao.gob.pe','gtmu07@municallao.gob.pe'];
        }
        \Log::channel('resoluciones')->debug('id'. $fraccionamiento->id);
        \Log::channel('resoluciones')->debug('id_fraccionamiento '. $fraccionamiento->id_fraccionamiento);
        \Log::channel('resoluciones')->debug('RESOLUCION '. $sistema_reclamo_papeleta->NRO_DOC_RESPUESTA);

        Mail::to($email)
        ->bcc($emails,config('app.name').' - RESOLUCIÓN GENERADA '.$sistema_reclamo_papeleta->NRO_DOC_RESPUESTA)
        ->queue(new EnviarResolucionAprobado($sistema_fraccionamiento,$sistema_reclamo));

        return response()->json($fraccionamiento,200);
    }

    public function getNumeroExpediente(Request $request)
    {
        $periodo = $request->periodo;
        // $tipo = '0' . $request->tipo;

        // $numero = '0000000000' . $request->numero;
        $numero = $request->numero;
        $nro_concatenado ;
        // Verificar si $numero contiene un guion
        if (strpos($numero, '-') !== false) {
        // Dividir $numero en dos arrays
            $arrays = explode('-', $numero);
            $nro1 = '00'.$arrays[0];
            $nro2 = '0000000000'.$arrays[1];
            $valorTipo1 = substr($nro1, -2); // Obtener los últimos 2 caracteres
            $valorTipo2 = substr($nro2, -10); // Obtener los últimos 10 caracteres
            $nro_concatenado = $valorTipo1.'-'. $valorTipo2;
        } else {
            // $nro = '00000000'.$numero;
            // $nro_concatenado = substr($nro, -8); // Obtener los últimos 10 caracteres
            $nro_concatenado=$numero;
        }

        // $numero_expediente_adm = $periodo.'-'.substr($tipo, -2, 2).'-'.substr($numero, -10, 10);
        $numero_expediente_adm = $periodo.'-'.$nro_concatenado;
        return $numero_expediente_adm;
    }

    public function getTipoSolicitante($tipo_persona_id){
        if($tipo_persona_id==Detalle::ID_PROPIETARIO){
            return '010';
        }

        if($tipo_persona_id==Detalle::ID_INFRACTOR){
            return '002';
        }

        if($tipo_persona_id==Detalle::ID_TERCERO_LEGITIMADO){
            return '012';
        }
    }

    public function generarNumeroBloque($fraccionamiento)
    {

        if($fraccionamiento->nro_expediente){

            $numero = 0;

            $numero_bloque = NumerosBloques::where([
                ['tip_documento','002'],
                ['estado','001'],
                ['int_eliminar',1]
            ])->first();

            if($numero_bloque){

                if($numero_bloque->numero_inicio+$numero_bloque->num_tomados>$numero_bloque->num_final){
                    $numero_bloque->estado = '002';
                    $numero_bloque->fec_modifica = Carbon::now()->format('Y-m-d H:i:s');
                    $numero_bloque->save();
                }else{
                    $numero = $numero_bloque->num_tomados+1;
                    $numero_bloque->num_tomados = $numero;
                    $numero_bloque->fec_modifica = Carbon::now()->format('Y-m-d H:i:s');
                    $numero_bloque->save();
                }
            }

            return $numero;

        }else{

            $numero = 0;

            $numero_bloque = SistemaNumerosBloques::where([
                ['TIP_DOCUMENTO','004'],
                ['ESTADO','001'],
                ['INT_ELIMINAR',1]
            ])->first();

            if($numero_bloque){

                if($numero_bloque->NUM_INICIO+$numero_bloque->NUM_TOMADOS>$numero_bloque->NUM_FINAL){
                    $numero_bloque->ESTADO = '002';
                    $numero_bloque->FEC_MODIFICA = Carbon::now();
                    $numero_bloque->save();
                }else{
                    $numero = $numero_bloque->NUM_TOMADOS+1;
                    $numero_bloque->NUM_TOMADOS = $numero;
                    $numero_bloque->FEC_MODIFICA = Carbon::now();
                    $numero_bloque->save();
                }
            }

            return $numero;
        }

    }

    public function recalcularFechaVencimientoCuota($sistema_fraccionamiento,$ind_coactivo){

        $fecha_resolucion = Carbon::now();
        $hoy = Carbon::now()->dayOfWeek;

        if($ind_coactivo==1){
            switch($hoy){
                case 5;
                    $pri_fec_ven_cuota =  $fecha_resolucion->addDays(12)->format('Y-m-d');
                break;
                case 6;
                    $pri_fec_ven_cuota =  $fecha_resolucion->addDays(11)->format('Y-m-d');
                break;
                default:
                    $pri_fec_ven_cuota =  $fecha_resolucion->addDays(10)->format('Y-m-d');
            }

        }else{
            switch($hoy){
                case 4:
                    $pri_fec_ven_cuota =  $fecha_resolucion->addDays(5)->format('Y-m-d');
                break;
                case 5;
                    $pri_fec_ven_cuota =  $fecha_resolucion->addDays(5)->format('Y-m-d');
                break;
                default:
                    $pri_fec_ven_cuota =  $fecha_resolucion->addDays(3)->format('Y-m-d');
            }
        }

        $dia_cuota = Carbon::parse($pri_fec_ven_cuota)->format('d');

        foreach($sistema_fraccionamiento->sistema_fraccionamiento_cuota as $key => $value){
            if($key==0){
                $value->FEC_VENCIMIENTO = $pri_fec_ven_cuota;
                $value->save();
            }else{
                $fecha = $sistema_fraccionamiento->sistema_fraccionamiento_cuota[$key-1]->FEC_VENCIMIENTO;
                $sig_fec_ven_cuota = Carbon::parse($fecha)->addMonth();
                $sig_fec_ven_cuota = Carbon::parse($sig_fec_ven_cuota)->format('Y-m').'-'.$dia_cuota;
                $value->FEC_VENCIMIENTO = $sig_fec_ven_cuota;
                $value->save();
            }
        }
    }

    public function validateRoleByUser($fraccionamiento){

        $user = Auth::user();

        $status = true;

        if($user->role=='admin' && $fraccionamiento->nro_expediente!=null || $user->role=='gerente' && $fraccionamiento->nro_expediente!=null || $user->role=='usuario_fraccionamiento_transito' && $fraccionamiento->nro_expediente!=null){
            $status = false;
        }

        if($user->role=='usuario_fraccionamiento_coactivo' && $fraccionamiento->nro_expediente==null){
            $status = false;
        }

        return $status;
    }

    public function getFecDocReclamo($fec_doc_reclamo){
        $fecha = explode('/',$fec_doc_reclamo);
        return $fec_doc_reclamo = (string)$fecha[2].'-'.(string)$fecha[1].'-'.(string)$fecha[0];
    }


    public function test(Request $request){

        $V_APE_NOM = 'test';
        $V_DIRECCION = 'test';
        $V_COD_PAIS = '01';
        $V_COD_DPTO = '24';
        $V_COD_PROV = '01';
        $V_COD_DIST = '01';
        $V_TIP_DOCUMENTO = '001';
        $V_NRO_DOCUMENTO = '00000000';
        $V_TELEFONO_CELULAR = '123456789';
        $V_CORREO = 'test@gmail.com';
        $V_NRO_FOLIOS = 2;
        $V_NRO_CUOTA = 1;
        $V_ID_PAPELETA = '5143581';
        $V_DOCUMENTO = '001|2021\\\\SOLICITUDES\\\\'.'soli'.'@002|2021\\\\SOLICITUDES\\\\'.'soli';
        $V_ID_SESION = 15;
        $V_ID_CODIGO = 0;
        $V_ID_MENSAJE = '';

        /*$data = DB::connection('sqlsrv_saitt')->statement('SET NOCOUNT ON ;EXEC [SISTEMA].[UP_GES_FRACCIONAMIENTO_ONLINE_INSERTAR] ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?',array($V_APE_NOM,$V_DIRECCION,$V_COD_PAIS,$V_COD_DPTO, $V_COD_PROV,$V_COD_DIST,$V_TIP_DOCUMENTO,$V_NRO_DOCUMENTO,$V_TELEFONO_CELULAR,$V_CORREO,$V_NRO_FOLIOS,$V_NRO_CUOTA,$V_ID_PAPELETA,$V_DOCUMENTO,$V_ID_SESION,$V_ID_CODIGO,$V_ID_MENSAJE));

        dd($V_ID_CODIGO);*/

        $result = DB::connection('sqlsrv_saitt')->select("declare @VO_ID_CODIGO int, @VO_ID_MENSAJE varchar(250)
                EXEC [SISTEMA].[UP_GES_FRACCIONAMIENTO_ONLINE_INSERTAR] '$V_APE_NOM', '$V_DIRECCION','$V_COD_PAIS','$V_COD_DPTO','$V_COD_PROV','$V_COD_DIST','$V_TIP_DOCUMENTO','$V_NRO_DOCUMENTO','$V_TELEFONO_CELULAR','$V_CORREO','$V_NRO_FOLIOS','$V_NRO_CUOTA','$V_ID_PAPELETA','$V_DOCUMENTO','$V_ID_SESION',@VO_ID_CODIGO output, @VO_ID_MENSAJE output
                select @VO_ID_CODIGO as ID, @VO_ID_MENSAJE as MENSAJE
        ");

        $result = DB::connection('sqlsrv_saitt')->select("declare @VO_ID_CODIGO int, @VO_ID_MENSAJE varchar(250)
                EXEC [SISTEMA].[UP_GES_FRACCIONAMIENTO_ONLINE_INSERTAR] '$V_APE_NOM', '$V_DIRECCION','$V_COD_PAIS','$V_COD_DPTO','$V_COD_PROV','$V_COD_DIST','$V_TIP_DOCUMENTO','$V_NRO_DOCUMENTO','$V_TELEFONO_CELULAR','$V_CORREO','$V_NRO_FOLIOS','$V_NRO_CUOTA','$V_ID_PAPELETA','$V_DOCUMENTO','$V_ID_SESION',@VO_ID_CODIGO output, @VO_ID_MENSAJE output
                select @VO_ID_CODIGO as ID, @VO_ID_MENSAJE as MENSAJE
        ");

        $id_fraccionamiento = $result[0]->ID;

        $sistema_fraccionamiento = SistemaFraccionamiento::find($id_fraccionamiento);
        $sistema_fraccionamiento_papeleta = SistemaFraccionamientoPapeleta::where('ID_FRACCIONAMIENTO',$sistema_fraccionamiento->ID_FRACCIONAMIENTO)->first();
        $sistema_reclamo_papeleta  = SistemaReclamoPapeleta::find($sistema_fraccionamiento_papeleta->ID_RECLAMO_PAPELETA);

        $id_reclamo =  $sistema_reclamo_papeleta ->ID_RECLAMO;

        $fraccionamiento  = Fraccionamiento::find(198);
        $fraccionamiento->id_reclamo = $id_reclamo;
        $fraccionamiento->id_fraccionamiento = $id_fraccionamiento;
        $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_APROBADO;
        $fraccionamiento->save();

        dd($fraccionamiento);

    }
}
