<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionCorrelativo;
use App\ApelacionDependencia;
use App\Http\Controllers\Controller;
use App\ApelacionDestino;
use App\ApelacionEmpleado;
use App\ApelacionEstado;
use App\ApelacionReferencia;
use App\ApelacionRemito;
use App\ApelacionTipoDocumento;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamoPapeleta;
use App\Traits\RemitoTrait;
use App\Traits\GlobalTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Carbon\Carbon;
use App\ApelacionRemitoExpedinte;
use App\Models\SERVCTCCALLAO4\SistemaReclamo;

class RemitoController extends Controller
{
    use RemitoTrait,GlobalTrait;

    public function index(Request $request){

        $rowsPerPage = ($request->per_page);

        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('apelacion_dependencia.*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        if (!$dependencia) {
            return response()->json(['error' => ['No se encontró una dependencia vigente para el usuario.']], 422);
        }

        $data = ApelacionRemito::IsActive()->with('empleado_emisor','tipo_documento','destino.dependencia','estado','reclamo_procesado')
        ->where(function($q)use($request,$dependencia){

            if($dependencia->id == '00010' || $dependencia->id == '00007' || $dependencia->id == '00002' || $dependencia->id == '00013' || $dependencia->id == '00015' ){
                $q = $q->whereIn('dependencia_id',['00002','00007','00010','00013','00015']);
            }else if($dependencia->id == '00001' || $dependencia->id == '00005' ||$dependencia->id == '00006' || $dependencia->id == '00008' || $dependencia->id == '00009' || $dependencia->id == '00011' || $dependencia->id == '00012' || $dependencia->id == '00014' || $dependencia->id == '00016'  ){
                $q = $q->whereIn('dependencia_id',['00001','00005','00006','00008','00009','00011','00012','00014','00016']);
            }else{
                $q = $q->where('dependencia_id',$dependencia->id);

            }

            if($request->estado_id!=null){

                $q = $q->where('estado_id',$request->estado_id);
            }


            if($request->nro_reclamo){

                $q->whereHas('reclamo_procesado',function($q)use($request){

                    $q->where('nro_reclamo','like','%'.$request->nro_reclamo.'%');
                });
            }

            if($request->papeleta){

                $q->whereHas('reclamo_procesado',function($q)use($request){

                    $q->where('papeleta','like','%'.$request->papeleta.'%');
                });
            }


            return $q;
        })
        ->orderBy('numero_emision','DESC')
        ->paginate($rowsPerPage);
        //print_r($data);exit();
        return response()->json($data);
    }

    public function store(Request $request){

        $user = Auth::user();

        $request->validate([
            'archivo' => 'nullable|mimes:pdf|max:5120',
        ]);


        $dependencia = ApelacionDependencia::select('apelacion_dependencia.*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        if (!$dependencia) {
            return response()->json(['error' => ['No se encontró una dependencia vigente para el usuario.']], 422);
        }

        $nroDocInforme = null;

        if($request->tipo_documento_id==ApelacionTipoDocumento::ID_INFORME){

            $dep = $dependencia->id;

            // Numeración automática para informes desde el SP de SERVCTCCALLAO4
            try {
                $nroDocInforme = $this->getNextNroDocFromSP();
            } catch (\Exception $e) {
                return response()->json(['error'=>[$e->getMessage()]],422);
            }

            $remito = ApelacionRemito::where([
                ['tipo_documento_id',$request->tipo_documento_id],
                ['dependencia_id',$dependencia->id],
                ['periodo',date('Y')]
            ])
            ->whereRaw('cast(numero_doc as int)='.(int)$nroDocInforme)
            ->first();

            if(($remito) && ($dep != '00003')){
                return response()->json(['error'=>['El número documento '.$nroDocInforme.' ya esta registrado']],422);
            }
        }


        $remitoTipo = $request->tipo;

        if($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION_FISICO || 
           $request->tipo_documento_id==ApelacionTipoDocumento::ID_MEMORANDO_FISICO || 
           $request->tipo_documento_id==ApelacionTipoDocumento::ID_CARTA_FISICO){
            $remitoTipo = '00';
        }

        $fecha_formateada = $this->getFormatDateBD($request->fecha);
        $fecha_descargo = $this->getFormatDateBD($request->fechadescargo);

        $model = new ApelacionRemito;
        $model->periodo = date('Y');
        $model->numero_emision = $this->getMaxNumeroEmision();
        $model->dependencia_id = $dependencia->id;
        $model->empleado_emi_id = $dependencia->empleado_id;
        $model->fecha = $fecha_formateada.' '.date('H:i:s');
        $model->asunto = $request->asunto;
        $model->estado_id = ApelacionEstado::ID_REMITO_ESTADO_PROYECTO;
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->empleado_res_id = $dependencia->empleado_id;
        $model->numero_doc = ($nroDocInforme !== null) ? $nroDocInforme : $this->getFormaNroDoc($request->numero_doc);
        $model->sigla_doc = $dependencia->sigla;
        $model->expediente_adm = $request->expediente_adm;
        $model->int_eliminar = 1;
        $model->id_reclamo_papeleta = $request->id_reclamo_papeleta;
        $model->observacion = $request->observacion;
        $model->tipo = $remitoTipo;
        $model->inciso = $request->inciso;
        $model->folios = $request->folios;
        $model->firma_id = $dependencia->firma_id ?? 1018;
        $model->autoridad = $request->autoridad;
        $model->fechadescargo = $fecha_descargo.' '.date('H:i:s');
        $model->id_usuario = $user->id;
        $model->resultado = $request->resultado;
        $model->argumento = $request->argumento;
        $model->encauzamiento = $request->encauzamiento;
        $model->acumulacion = $request->acumulacion;
        $model->informe_abg = $request->informe_abg;
        $model->exp_copia = $request->exp_copia;
        $model->sigla_abg = $user->sigla;
        $model->argumento_gerencia = $request->argumento_gerencia;


        if ($request->hasFile('archivo')) {
            $file = $request->file('archivo');

            $anio = date('Y');

            $basePath = config('app.ruta_apelaciones_privada');
            $rutaBase = $basePath . '\\' . $anio;

            if (!file_exists($rutaBase)) {
                mkdir($rutaBase, 0777, true);
            }

            $nombreArchivo = time() . '_' . $file->getClientOriginalName();
            $file->move($rutaBase, $nombreArchivo);

            // Guardar la ruta completa
            $model->ruta_res_fisico = $anio . '\\' . $nombreArchivo;
        }

        $model->save();


        $dependencia_id = ($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION || 
                            $request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION_FISICO || 
                            $request->tipo_documento_id==ApelacionTipoDocumento::ID_MEMORANDO_FISICO || 
                            $request->tipo_documento_id==ApelacionTipoDocumento::ID_CARTA_FISICO || 
                            $request->tipo_documento_id==ApelacionTipoDocumento::ID_CARTA) ? $dependencia->id : $request->dependencia_id; //si es resolución defaul GGTU

        //registro el destino
        $destino = new ApelacionDestino;
        $destino->periodo = date('Y');
        $destino->numero_emision = $model->numero_emision;
        $destino->dependencia_id = $dependencia_id;
        $destino->empleado_des_id = $this->getEmpleadoIdByDependencia($dependencia_id);
        $destino->estado_id = ApelacionEstado::ID_DESTINO_ESTADO_NO_LEIDO;
        $destino->int_eliminar = 1;
        $destino->save();

        if($request->numero_emision_ref){
            $refencia = new ApelacionReferencia();
            $refencia->periodo = date('Y');
            $refencia->numero_emision = $model->numero_emision;
            $refencia->periodo_ref = date('Y');
            $refencia->numero_emision_ref = $request->numero_emision_ref;
            $refencia->int_eliminar = 1;
            $refencia->save();
        }

        if($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION){
            $correlativo = new ApelacionCorrelativo();
            $correlativo->periodo = date('Y');
            $correlativo->tipo_documento_id = $request->tipo_documento_id;
            $correlativo->dependencia_id = $dependencia->id;
            $correlativo->sub_tipo_documento_id = $request->tipo;
            $correlativo->numero_doc = $this->getFormaNroDoc($request->numero_doc);
            $correlativo->fecha = $fecha_formateada;
            $correlativo->asunto = $request->asunto;
            $correlativo->int_eliminar = 1;
            $correlativo->save();
        }

        return response()->json($model);
    }

    private function getNextNroDocFromSP()
    {
        $result = DB::connection('sqlsrv_saitt')->select("
            DECLARE @V_COD_NUMERO INT;
            DECLARE @V_NRO_NUMERO INT;
            EXEC [SISTEMA].[UP_GES_NUMEROS_BLOQUES_GENERA] '042', @V_COD_NUMERO OUT, @V_NRO_NUMERO OUT;
            SELECT @V_COD_NUMERO AS CODIGO, @V_NRO_NUMERO AS NUMERO;
        ");

        $numero = $result[0]->NUMERO ?? null;

        if (!$numero) {
            throw new \Exception('No se pudo obtener el número de informe desde el SP de numeración.');
        }

        return $this->getFormaNroDoc($numero);
    }

    public function edit($id){

        $model = ApelacionRemito::with('destino','tipo_documento','reclamo_procesado')->find($id);

        return response()->json($model);
    }

    public function update(Request $request, $id){

        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('apelacion_dependencia.*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();
        $dep = $dependencia->id;

        $remito = ApelacionRemito::where([
            ['tipo_documento_id',$request->tipo_documento_id],
            ['dependencia_id',$request->dependencia_id],
            ['periodo',date('Y')],
            ['numero_emision','<>',$request->numero_emision],
            ['estado_id','<>',5],
        ])
        ->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)
        ->first();

        if(($remito) && ($dep != '00003')){
            return response()->json(['error'=>['El número documento '.$request->numero_doc.' ya esta registrado']],422);
        }

        if( ($dep != '00003') && ($request->numero_doc == '')){
            return response()->json(['error'=>['Tiene que colocar un número de documento']],422);
        }

        $fecha_formateada = $this->getFormatDateBD($request->fecha);
        $fecha_descargo = $this->getFormatDateBD($request->fechadescargo);

        $remitoTipo = $request->tipo;

        if($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION_FISICO || 
           $request->tipo_documento_id==ApelacionTipoDocumento::ID_MEMORANDO_FISICO || 
           $request->tipo_documento_id==ApelacionTipoDocumento::ID_CARTA_FISICO){
            $remitoTipo = '00';
        }

        $model = ApelacionRemito::find($id);
        $model->fecha = $fecha_formateada.' '.date('h:i:s');
        $model->asunto = $request->asunto;
        $model->estado_id = $request->estado_id;
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->numero_doc = $this->getFormaNroDoc($request->numero_doc);
        $model->observacion = $request->observacion;
        $model->tipo = $remitoTipo;
        $model->inciso = $request->inciso;
        $model->folios = $request->folios;
        $model->autoridad = $request->autoridad;
        $model->fechadescargo = $fecha_descargo.' '.date('h:i:s');
        $model->id_usuario = $user->id;
        $model->resultado = $request->resultado;
        $model->argumento = $request->argumento;
        $model->encauzamiento = $request->encauzamiento;
        $model->acumulacion = $request->acumulacion;
        $model->informe_abg = $request->informe_abg;
        $model->exp_copia = $request->exp_copia;
        $model->sigla_abg = $user->sigla;
        $model->argumento_gerencia = $request->argumento_gerencia;


        if ($request->hasFile('archivo')) {
            $file = $request->file('archivo');
            $anio = date('Y');
            $basePath = config('app.ruta_apelaciones_privada');
            $rutaBase = $basePath . '\\' . $anio;

            if (!file_exists($rutaBase)) {
                mkdir($rutaBase, 0777, true);
            }

            // Evitar sobrescribir archivos
            $nombreArchivo = time() . '_' . $file->getClientOriginalName();
            $file->move($rutaBase, $nombreArchivo);

            $model->ruta_res_fisico = $anio . '\\' . $nombreArchivo;
        }

        $model->save();

        $destino = ApelacionDestino::find($model->numero_emision);
        if ($destino) {
            $destino->dependencia_id = $request->dependencia_id;
            $destino->empleado_des_id = $this->getEmpleadoIdByDependencia($request->dependencia_id);
            $destino->save();
        }

        return response()->json($model);
    }

    public function emitir(Request $request){

        $fecha_formateada = $this->getFormatDateBD($request->fecha);
        $fecha_descargo = $this->getFormatDateBD($request->fechadescargo);

        $model = ApelacionRemito::find($request->numero_emision);
        $model->fecha = $fecha_formateada.' '.date('H:i:s');
        $model->fechadescargo = $fecha_descargo.' '.date('H:i:s');
        $model->estado_id = ApelacionEstado::ID_REMITO_ESTADO_RECIBIDO;
        $model->save();

        $destino  = $model->destino;
        $estado_anterior=$destino->estado_id ;
        $destino->estado_id = ($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION || 
                            $request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION_FISICO || 
                            $request->tipo_documento_id==ApelacionTipoDocumento::ID_MEMORANDO_FISICO || 
                            $request->tipo_documento_id==ApelacionTipoDocumento::ID_CARTA_FISICO || 
                            $request->tipo_documento_id==ApelacionTipoDocumento::ID_CARTA)?ApelacionEstado::ID_DESTINO_ESTADO_ARCHIVADO:ApelacionEstado::ID_DESTINO_ESTADO_RECIBIDO;
        $destino->save();

        $referencia = $model->referencia;
        /* print_r("Cristhian");
        print_r($request->dependencia_id);
        print_r($destino->estado_id);
        print_r($model->reclamo_procesado->id_reclamo_papeleta);
        exit(); */

        if($referencia){
            $destino = $referencia->remito_inicial->destino;
            $destino->estado_id = ApelacionEstado::ID_DESTINO_ESTADO_ATENDIDO;
            $destino->save();
        }

        $user = Auth::user();

        if($model->reclamo_procesado->id_reclamo_papeleta){


            if( ($request->dependencia_id=="00001" || $request->dependencia_id=="00005" || $request->dependencia_id=="00009" || $request->dependencia_id=="00011" || $request->dependencia_id=="00012" || $request->dependencia_id=="00014" || $request->dependencia_id=="00016")  ){
                if( $request->tipo_documento_id!=ApelacionTipoDocumento::ID_RESOLUCION || $request->tipo_documento_id!=ApelacionTipoDocumento::ID_CARTA  || $request->tipo_documento_id!=ApelacionTipoDocumento::ID_RESOLUCION_FISICO || $request->tipo_documento_id!=ApelacionTipoDocumento::ID_MEMORANDO_FISICO || $request->tipo_documento_id!=ApelacionTipoDocumento::ID_CARTA_FISICO){
                        $sistema_reclamo_papeleta = SistemaReclamoPapeleta::where([['ID_RECLAMO_PAPELETA',$model->reclamo_procesado->id_reclamo_papeleta]])->first();
                        $sistema_reclamo_papeleta->ESTADO = '003';
                        $sistema_reclamo_papeleta->RESPUESTA = '048';
                        $sistema_reclamo_papeleta->TIP_DOC_RESPUESTA = '003';
                        $sistema_reclamo_papeleta->ID_MODIFICA = $sistema_reclamo_papeleta->getSesion($user->documento);
                        $sistema_reclamo_papeleta->FEC_MODIFICA = Carbon::now()->format('Ymd H:i:s');
                        $sistema_reclamo_papeleta->FEC_ENVIO_VC= Carbon::now()->format('Ymd H:i:s');
                        $sistema_reclamo_papeleta->save();
                }

                if( $request->tipo_documento_id==ApelacionTipoDocumento::ID_CARTA){
                    $sistema_reclamo_papeleta = SistemaReclamoPapeleta::where([['ID_RECLAMO_PAPELETA',$model->reclamo_procesado->id_reclamo_papeleta]])->first();
                    $sistema_reclamo_papeleta->ESTADO = '003';
                    $sistema_reclamo_papeleta->RESPUESTA = '002';
                    $sistema_reclamo_papeleta->TIP_DOC_RESPUESTA = '008';
                    $sistema_reclamo_papeleta->ID_USUARIO_RESPUESTA = $sistema_reclamo_papeleta->getUsuarioId($user->documento);
                    $sistema_reclamo_papeleta->NRO_DOC_RESPUESTA = substr( "000000". $model->numero_doc, -6).'-'.date('Y'); //resolución
                    $sistema_reclamo_papeleta->NRO_VAL_RESPUESTA = substr( "000000". $model->numero_doc, -6);
                    $sistema_reclamo_papeleta->FEC_DOC_RESPUESTA = Carbon::parse($model->fecha)->format('Y-m-d');
                    $sistema_reclamo_papeleta->ID_MODIFICA = $sistema_reclamo_papeleta->getSesion($user->documento);
                    $sistema_reclamo_papeleta->FEC_MODIFICA = Carbon::now()->format('Ymd H:i:s');
                    $sistema_reclamo_papeleta->FEC_ENVIO_VC= Carbon::now()->format('Ymd H:i:s');
                    $sistema_reclamo_papeleta->save();
                }
            }




        }

        return response()->json($model);
    }

    public function destroy($id){

        $model = ApelacionRemito::find($id);
        $model->int_eliminar = 0;
        $model->save();
        $model->delete();
    }

    public function referencia(Request $request){

        $referencias = [];

        $data = ApelacionRemito::isActive()->with('referencias.remito_inicial.tipo_documento','referencias.children')->find($request->numero_emision);

        $referencias = $data->referencias;

        return response()->json($referencias);
    }

    public function seguimiento(Request $request){

        $seguimientos = [];

        $data = ApelacionRemito::isActive()->with('seguimientos.remito_inicial.tipo_documento','seguimientos.children2')->find($request->numero_emision);

        $seguimientos = $data->seguimientos;

        return response()->json($seguimientos);
    }

    public function referenciaAll(Request $request){

        $referencias = [];

        $data = ApelacionRemito::isActive()->with('referencias.remito_inicial.tipo_documento','referencias.children')->find($request->numero_emision);

        $referencia = new \stdClass;
        $referencia->children = $data->referencias;
        $referencia->remito_inicial = ApelacionRemito::isActive()->with('tipo_documento')->find($request->numero_emision);
        $referencias = [$referencia];

        return response()->json($referencias);
    }

    public function seguimientoAll(Request $request){

        $seguimientos = [];

        $remito = ApelacionRemito::isActive()->find($request->numero_emision);

        $remitos = ApelacionRemito::isActive()->where('id_reclamo_papeleta',$remito->id_reclamo_papeleta)
        ->orderBy('numero_emision','ASC')
        ->first();

        $numero_emision = $remitos->numero_emision;

        $seguimiento = new \stdClass;

        $seguimiento->remito = ApelacionRemito::isActive()->with('tipo_documento')->find($numero_emision);

        $seguimientos = ApelacionReferencia::isActive()->with('remito.tipo_documento','children2')->where('numero_emision_ref',$numero_emision)->get();

        $seguimiento->children2 = $seguimientos;

        $seguimientos = [$seguimiento];

        return response()->json($seguimientos);
    }

    public function cantidades(Request $request){

        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('apelacion_dependencia.*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        if (!$dependencia) {
            return response()->json(['error' => ['No se encontró una dependencia vigente para el usuario.']], 422);
        }

        $periodo = '%';
        if($request->periodo){
            $periodo = $request->periodo;
        }

        //print_r($dependencia->id);exit();

        $remitos = DB::connection('sqlsrv_api')->select( "exec [dbo].[SP_VER_APELACIONES_ESTADO] '$dependencia->id','$periodo' " );

        return response()->json($remitos);
    }

    public function files(Request $request){

        $remito = ApelacionRemito::find($request->numero_emision);
        $id_papeleta = $remito->reclamo_procesado->id_papeleta;

        $files = [];

        $sistema_papeleta = SistemaPapeleta::find($id_papeleta);
        $sistema_papeleta->FEC_PAPELETA;
        $papeleta_periodo = Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('Y');
        $papeleta_mes = (int)Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('m');
        $papeleta_dia = (int)Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('d');
        $sistema_reclamo_papeleta = SistemaReclamoPapeleta::find($remito->id_reclamo_papeleta);
        $nro_doc_reclamo = $sistema_reclamo_papeleta->sistema_reclamo->NRO_DOC_RECLAMO;
        $nro_papeleta = $sistema_papeleta->NRO_PAPELETA;
        $SERIE_PAPELETA  = $sistema_papeleta->SERIE_PAPELETA;
        // PAPELETAS;
        if($SERIE_PAPELETA=='A' || $SERIE_PAPELETA=='VM'){
            $pap_url = 'https://docstransportedigital.municallao.gob.pe/papeletas_digitalizadas$/'.$nro_papeleta.'.jpg';
            $files[0] = ['name'=>'- PAPELETA','file'=>$pap_url,'exist'=>true,'type'=>'PDF'];
        }else{
            $files[0] = ['name'=>'- PAPELETA','file'=>$request->idpapeleta,'exist'=>true,'type'=>'API'];
        }

        //CARGO DE LA NOTIFICAION DE LA PAPELETA
        $cargo_noti_pape_ruta = DB::connection('sqlsrv_saitt')->select("
            select IMAGEN as rutnotificacionpa from sistema.NOTIFICACION_DOCUMENTOS nd
            inner join sistema.PAPELETA pa
            on pa.ID_PAPELETA =nd.ID_PAPELETA
            and pa.INT_ELIMINAR =1
            where nd.INT_ELIMINAR =1
            and nd.TIP_NOTIFICACION = (CASE Pa.TIP_PAPELETA WHEN '009' THEN '005' ELSE '049' END)
            and nd.ESTADO ='001'
            and nd.FEC_ENTREGA is not null
            and nd.IMAGEN is not null
            and pa.ID_PAPELETA='$id_papeleta'
            order by nd.FEC_ENTREGA desc
        ");
        $cont = 1;
        if(count($cargo_noti_pape_ruta)>0){
            if(count($cargo_noti_pape_ruta)>1){
                foreach($cargo_noti_pape_ruta as $key=>$value){
                    $ruta = str_replace('\\','/',$value->rutnotificacionpa);
                    $car_not_pap_url = 'https://docstransporte.municallao.gob.pe/CARGOSCANEADO/'.$ruta;
                    $files[$cont] = ['name'=>'- NOTIFICACIÓN PAPELETA'.$cont,'file'=>$car_not_pap_url,'exist'=>true,'type'=>'PDF'];
                    $cont = $cont+1;
                }
            }else{
                $ruta = str_replace('\\','/',$cargo_noti_pape_ruta[0]->rutnotificacionpa);
                $car_not_pap_url = 'https://docstransporte.municallao.gob.pe/CARGOSCANEADO/'.$ruta;
                $files[$cont] = ['name'=>'- NOTIFICACIÓN PAPELETA'.$cont,'file'=>$car_not_pap_url,'exist'=>true,'type'=>'PDF'];
                $cont = $cont+1;
            }
        }

        // IFI
        $varApiIFI =$request->ApiIFI;
        if($varApiIFI!=0||is_string($varApiIFI)==1 ){
            $files[$cont] = ['name'=>'- INFORME FINAL IFI','file'=>$varApiIFI,'exist'=>true,'type'=>'API'];
            $cont=$cont+1;
        }

        // NOTIFICACION IFI
        $not_ifi_rut = DB::connection('sqlsrv_saitt')->select("
            select  IMAGEN as rutnotificacionifi from sistema.NOTIFICACION_DOCUMENTOS
            where INT_ELIMINAR =1
            and TIP_NOTIFICACION in ('047')
            and ESTADO ='001'
            and FEC_ENTREGA is not null
            and IMAGEN is not null
            and id_papeleta='$id_papeleta'
            order by FEC_ENTREGA desc
            ");

        if(count($not_ifi_rut)>0){
            if(count($not_ifi_rut)>1){
                foreach($not_ifi_rut as $key=>$value){
                    $ruta = str_replace('\\','/',$value->rutnotificacionifi);
                    $not_ifi_url = 'https://docstransportedigital.municallao.gob.pe/CARGOSCANEADO'.$ruta;
                        if(is_file($not_ifi_url)){
                            $files[$cont] = ['name'=>'- NOTIFICACIÓN IFI--','file'=>$not_ifi_url,'exist'=>true,'type'=>'PDF'];
                            $cont = $cont + 1;
                        }
                }
            }else{

                $ruta = str_replace('\\','/',$not_ifi_rut[0]->rutnotificacionifi);
                $not_ifi_url = 'https://docstransportedigital.municallao.gob.pe/CARGOSCANEADO'.$ruta;
                if(is_file($not_ifi_url)){
                    $files[$cont] = ['name'=>'- NOTIFICACIÓN IFI-','file'=>$not_ifi_url,'exist'=>true,'type'=>'PDF'];
                    $cont = $cont + 1;
                };

            }
        }
        // RESOLUCION
        $variable =$request->respuesta;

        if($variable!=0||is_string($variable)==1 ){
            $files[$cont] = ['name'=>'- RESOLUCIÓN DE SANCIÓN','file'=>$variable,'exist'=>true,'type'=>'API'];
            $cont=$cont+1;
        }

        ////NOTIFICACION DE RESOLUCION SANCIÓN
        $not_res_san_rut = DB::connection('sqlsrv_saitt')->select("
            select  IMAGEN as rutnotificacionrs from sistema.NOTIFICACION_DOCUMENTOS
            where INT_ELIMINAR =1
            and TIP_NOTIFICACION in ('001','007')
            and ESTADO ='001'
            and FEC_ENTREGA is not null
            and IMAGEN is not null
            and id_papeleta='$id_papeleta'
            order by FEC_ENTREGA desc
        ");

        if(count($not_res_san_rut)>0){
            if(count($not_res_san_rut)>1){
                foreach($not_res_san_rut as $key=>$value){
                    $ruta = str_replace('\\','/',$value->rutnotificacionrs);
                    $not_res_san_url = 'https://docstransporte.municallao.gob.pe/CARGOSCANEADO'.$ruta;
                    $files[$cont] = ['name'=>'- NOTIFICACIÓN RESOLUCIÓN SANCIÓN','file'=>$not_res_san_url,'exist'=>true,'type'=>'PDF'];
                    $cont=$cont+1;
                }
            }else{
                $ruta = str_replace('\\','/',$not_res_san_rut[0]->rutnotificacionrs);
                $not_res_san_url = 'https://docstransporte.municallao.gob.pe/CARGOSCANEADO'.$ruta;
                $files[$cont] = ['name'=>'- NOTIFICACIÓN RESOLUCIÓN SANCIÓN','file'=>$not_res_san_url,'exist'=>true,'type'=>'PDF'];
                $cont=$cont+1;
            }
        }else{
            $cont = $cont-1;
        }
        // RECLAMO
        $cont=$cont+1;
        $data = SistemaReclamoPapeleta::with('sistema_reclamo')->where([ 'ID_PAPELETA' => $id_papeleta],['INT_ELIMINAR'=>1])->get();
        $c = 0;
        foreach($data as $key => $value){
            $c++;
            $nro_doc_reclamo = $value->sistema_reclamo->NRO_DOC_RECLAMO;
            $reclamo_url = 'https://docstransportedigital.municallao.gob.pe/Expediente_reclamo/'.$nro_doc_reclamo.'.pdf';
            $numero = $cont+1;
            $files[$cont] = ['name'=>'RECLAMO NRO'.$nro_doc_reclamo,'file'=>$reclamo_url,'exist'=>true,'type'=>'PDF'];

            $cont++;
        }
        // print_r($cont);
        // print_r($files);
        //  exit();
        return response()->json($files);
    }

    public function uploadFile(Request $request)
    {
       if ($request->hasFile('file')) {
        $file = $request->file('file');

        $request->validate([
            'file' => 'required|mimes:pdf|max:5120', // máximo 5MB
            'numero_emision' => 'required',
        ]);

        $numeroEmision = $request->input('numero_emision');

        $year = date('Y');
        $originalName = $file->getClientOriginalName();

        // Ruta donde quieres guardarlo
        $rutaDestino = "\\\\172.22.0.9\\e$\\APPS\\REPOSITORIO\\APELACIONES\\{$year}\\";

        // Asegúrate que la ruta exista (si no, crearla)
        if (!file_exists($rutaDestino)) {
            mkdir($rutaDestino, 0777, true); // Permisos amplios, ajusta si es necesario
        }

        // Mover el archivo
        $file->move($rutaDestino, $originalName);

        $model = ApelacionRemito::find($numeroEmision);
        $model->ruta_res_fisico = $rutaDestino.'\\'.$originalName;
        $model->save();

        return response()->json([
            'message' => 'Archivo subido correctamente',
            'nombre' => $originalName
        ], 200);
    } else {
        return response()->json([
            'message' => 'No se recibió ningún archivo'
        ], 400);
    }
    }
}
