<?php

namespace App\Http\Controllers\Nulidad;


use App\ApelacionCorrelativo;
use App\ApelacionDependencia;
use App\NulidadDependencia;
use App\Http\Controllers\Controller;
use App\ApelacionDestino;
use App\ApelacionEmpleado;
use App\ApelacionEstado;
use App\ApelacionReferencia;
use App\ApelacionRemito;
use App\ApelacionTipoDocumento;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamoPapeleta;
//use App\Traits\RemitoTrait;//borrar luegp
use App\Traits\RemitonulTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;
use Carbon\Carbon;
use App\ApelacionRemitoExpedinte;
use App\NulidadRemito;
use App\Models\SERVCTCCALLAO4\SistemaReclamo;
use App\NulidadDestino;
use App\NulidadProceso;
use App\NulidadReferencia;

class NulidadController extends Controller
{
   // use RemitoTrait;//borrar luego
    use RemitonulTrait;
    
    public function index(Request $request){    

        $rowsPerPage = ($request->per_page);

        $user = Auth::user();

        $dependencia = NulidadDependencia::where('usuario',$user->username)->first();
        $id_dependencia = $dependencia->id;

        $data = NulidadRemito::IsActive()->with('empleado_emisor','tipo_documento','destino.dependencia','destino.estado','nulidad_proceso','nulidad_proceso_papeleta','referencia_nulidad')
        ->where(function($q)use($request){
            if($request->periodo){
                $q = $q->where('periodo',$request->periodo);
            }


            if($request->papeleta){

                $q->whereHas('nulidad_proceso_papeleta',function($q)use($request){

                    $q->where('papeleta','like','%'.$request->papeleta.'%');                        
                });
            }
            
            return $q;
        })
        ->whereHas('destinos',function($q)use($request,$dependencia){

            $q->where('dependencia_id',$dependencia->id);

            if($request->estado_id){
                $q->where('estado_id',$request->estado_id);
            }            
        })
       ->whereNotIn('estado_id',[ApelacionEstado::ID_REMITO_ESTADOS_ELABORACION])
        ->orderBy('numero_emision','DESC')
        ->paginate($rowsPerPage);















        
 
                /*
                        
                        $data = NulidadRemito::with('empleado_emisor','tipo_documento','destino.dependencia','estado','nulidad_proceso','nulidad_proceso_papeleta')
                        ->where(function($q)use($request, $dependencia ){


                            $q = $q->where('dependencia_id',$dependencia->id);

                
                            if($request->periodo){
                                $q = $q->where('periodo',$request->periodo);
                            }

                            if($request->estado_id){
                                $q = $q->where('estado_id',$request->estado_id);
                                }
                                    if($request->papeleta){

                                        $q->whereHas('nulidad_proceso_papeleta',function($q)use($request){

                                            $q->where('papeleta','like','%'.$request->papeleta.'%');                        
                                        });
                                    }
                        // if($request->estado_id){
                            /// $q = $q->where('estado_id',$request->estado_id);
                        //  }
                            
                            return $q; 
                        })
                        ->whereHas('destinos',function($q)use($request,$dependencia){

                            $q->where('dependencia_id',$dependencia->id);

                                
                        })
                    
                        ->whereNotIn('estado_id',[ApelacionEstado::ID_REMITO_ESTADOS_ELABORACION])
                        ->orderBy('numero_emision','DESC')
                        ->paginate($rowsPerPage);
                */
        return response()->json($data);
    }
    
    public function atender(Request $request){
        
        $user = Auth::user();

        $dependencia = NulidadDependencia::where('usuario',$user->username)->first();              

        $nulidad_remito = NulidadRemito::where([['numero_emision',$request->numero_emision]])->first();

        $nulidad_procesado = NulidadProceso::where([
            ['papeleta',$request->papeleta],            
            ['finalizado','0']         
        ])->first();

      //  if(!$nulidad_procesado ){            
        //    return response()->json(['error'=>['No existe registro de nulidad '.$nulidad_remito->numero_emision.'']],422);
       // }

        $año=  date('Y');
        $dependencia_id =$request->dependencia_id;   
        $empleado_destino= $this->getEmpleadoIdByDependencia($dependencia_id);
        $tipo_plantilla=$request->tipo;
        $numero_emision=$request->numero_emision;
        $request->numero_doc;
        $request->accion;
        $numero_emision_real='';
        if($request->accion=="ATENDER")
        {
            $numero_emision_real='';
        }
        else
        {
            $numero_emision_real=$numero_emision;
        }


                if($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION){

                    $remito = ApelacionRemito::where([
                        ['tipo_documento_id',$request->tipo_documento_id],
                        ['dependencia_id',$dependencia->id],
                        //['numero_doc','like','%'.(int)$request->numero_doc.'%'],
                        ['periodo',date('Y')],
                        ['numero_emision',!$numero_emision_real]
                    ])->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)->first();
        
                    $nulidad = NulidadRemito::where([
                        ['tipo_documento_id',$request->tipo_documento_id],
                        ['dependencia_id',$dependencia->id],
                        //['numero_doc','like','%'.(int)$request->numero_doc.'%'],
                        ['periodo',date('Y')],
                        ['numero_emision',!$numero_emision_real]
                    ])->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)->first();
            
                    if(($remito) || ($nulidad)){            
                        return response()->json(['error'=>['El número documento '.$request->numero_doc.' ya esta registrado']],422);
                    }
                }
        


                $firma_id=$dependencia->firma_id; 
        
        $remito = DB::connection('sqlsrv_api')->select("exec [DBO].[SP_ATENDER_NULIDAD] '$numero_emision_real','$numero_emision','$dependencia->id','$dependencia->empleado_id',
        '$request->asunto','$request->tipo_documento_id','$dependencia->sigla','$request->observacion','$tipo_plantilla','$request->autoridad','$request->numero_doc','0','$firma_id'");
        return response()->json( $remito );


       
    }

    public function store(Request $request){

        $user = Auth::user();

        $dependencia = ApelacionDependencia::where('usuario',$user->username)->first();
        // dd($empleado);

        if($request->tipo_documento_id==ApelacionTipoDocumento::ID_INFORME){

            $remito = ApelacionRemito::where([
                ['tipo_documento_id',$request->tipo_documento_id],
                ['dependencia_id',$dependencia->id],
                //['numero_doc','like','%'.(int)$request->numero_doc.'%'],
		        ['periodo',date('Y')]
            ])->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)->first();

            $nulidad = NulidadRemito::where([
                ['tipo_documento_id',$request->tipo_documento_id],
                ['dependencia_id',$dependencia->id],
                //['numero_doc','like','%'.(int)$request->numero_doc.'%'],
		        ['periodo',date('Y')]
            ])->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)->first();
    
            if(($remito) || ($nulidad)){            
                return response()->json(['error'=>['El número documento '.$request->numero_doc.' ya esta registrado']],422);
            }
        }

        $model = new ApelacionRemito;
        $model->periodo = date('Y');
        $model->numero_emision = $this->getMaxNumeroEmision();
        $model->dependencia_id = $dependencia->id;
        $model->empleado_emi_id = $dependencia->empleado_id;
        $model->fecha = $request->fecha.' '.date('H:i:s');
        $model->asunto = $request->asunto;
        $model->estado_id = ApelacionEstado::ID_REMITO_ESTADO_PROYECTO;
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->empleado_res_id = $dependencia->empleado_id;
        $model->numero_doc = $request->numero_doc;
        $model->sigla_doc = $dependencia->sigla;
        $model->expediente_adm = $request->expediente_adm;
        $model->int_eliminar = 1;
        $model->id_reclamo_papeleta = $request->id_reclamo_papeleta;
        $model->observacion = $request->observacion;
        $model->tipo = ($request->tipo_documento_id!=ApelacionTipoDocumento::ID_MEMORANDUM)?$request->tipo:null;
        $model->inciso = $request->inciso;
        $model->folios = $request->folios;                
        $model->firma_id = $dependencia->firma_id; 
        $model->save();


        $dependencia_id = ($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION)?'00001':$request->dependencia_id; //si es resolución defaul GGTU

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
            $correlativo->fecha = $request->fecha;
            $correlativo->asunto = $request->asunto;
            $correlativo->int_eliminar = 1;
            $correlativo->save();
        }       
        
        return response()->json($model);
    }

    public function edit($id){

        $model = NulidadRemito::with('destino','tipo_documento','nulidad_proceso_papeleta')->find($id);
        return response()->json($model);
    }  
    
    /* public function atender($id){

        $model = NulidadRemito::with('destino','tipo_documento','nulidad_proceso_papeleta')->find($id);
        return response()->json($model);
    }  */   

    public function update(Request $request, $id){


        $remito = ApelacionRemito::where([
            ['tipo_documento_id',$request->tipo_documento_id],
            ['dependencia_id',$request->dependencia_id],
            ['periodo',date('Y')],
            ['numero_emision','<>',$request->numero_emision],
            ['estado_id','<>',5],
        ])
        ->whereRaw('cast(numero_doc as int)='.(int)$request->numero_doc)
        ->first();

        if($remito){            
            return response()->json(['error'=>['El número documento '.$request->numero_doc.' ya esta registrado']],422);
        }

        $model = ApelacionRemito::find($id);                                
        $model->fecha = $request->fecha.' '.date('h:i:s');
        $model->asunto = $request->asunto;
        $model->estado_id = $request->estado_id;
        $model->tipo_documento_id = $request->tipo_documento_id;        
        $model->numero_doc = $this->getFormaNroDoc($request->numero_doc);         
        $model->observacion = $request->observacion;
        $model->tipo = ($request->tipo_documento_id!=ApelacionTipoDocumento::ID_MEMORANDUM)?$request->tipo:null; 
        $model->inciso = $request->inciso;
        $model->folios = $request->folios;                
        $model->save();

        $destino = ApelacionDestino::find($model->numero_emision);                
        $destino->dependencia_id = $request->dependencia_id;
        $destino->empleado_des_id = $this->getEmpleadoIdByDependencia($request->dependencia_id);                               
        $destino->save();

        return response()->json($model);
    }

    public function emitir(Request $request){

        $model = ApelacionRemito::find($request->numero_emision);                                        
        $model->fecha = $request->fecha.' '.date('H:i:s');     
        $model->estado_id = ApelacionEstado::ID_REMITO_ESTADO_RECIBIDO;                      
        $model->save();

        $destino  = $model->destino;
        $destino->estado_id = ($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION)?ApelacionEstado::ID_DESTINO_ESTADO_ARCHIVADO:ApelacionEstado::ID_DESTINO_ESTADO_RECIBIDO;
        $destino->save();

        $referencia = $model->referencia;

        if($referencia){            
            $destino = $referencia->remito_inicial->destino;
            $destino->estado_id = ApelacionEstado::ID_DESTINO_ESTADO_ATENDIDO;
            $destino->save();           
        }

        // if($request->tipo_documento_id==ApelacionTipoDocumento::ID_RESOLUCION){
        //     $sistema_papeleta = SistemaPapeleta::find($model->reclamo_procesado->id_papeleta);
        //     $sistema_papeleta->EST_MOVIMIENTO = '021';
        //     $sistema_papeleta->save();
        // }
        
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

        $data = ApelacionRemito::with('referencias.remito_inicial.tipo_documento','referencias.children')->find($request->numero_emision);

        $referencias = $data->referencias;       
        
        return response()->json($referencias);
    }

    public function seguimiento(Request $request){
                        
        $seguimientos = [];

        $data = NulidadRemito::with('seguimientos.remito_inicial.tipo_documento','seguimientos.children2')->find($request->numero_emision);

        $seguimientos = $data->seguimientos;              
        
        return response()->json($seguimientos);
    }

    public function referenciaAll(Request $request){
        
        $referencias = [];

        $data = NulidadRemito::with('referencias.remito_inicial.tipo_documento','referencias.children')->find($request->numero_emision);        

        $referencia = new \stdClass;
        $referencia->children = $data->referencias;
        $referencia->remito_inicial = NulidadRemito::with('tipo_documento')->find($request->numero_emision);     
        $referencias = [$referencia];
        
        return response()->json($referencias);
    }

    public function seguimientoAll(Request $request){
                        
        $seguimientos = [];        

        $remito = ApelacionRemito::find($request->numero_emision);

        $remitos = ApelacionRemito::where('id_reclamo_papeleta',$remito->id_reclamo_papeleta)
        ->orderBy('numero_emision','ASC')
        ->first();        

        $numero_emision = $remitos->numero_emision;

        $seguimiento = new \stdClass;
        
        $seguimiento->remito = ApelacionRemito::with('tipo_documento')->find($numero_emision);   
                
        $seguimientos = ApelacionReferencia::with('remito.tipo_documento','children2')->where('numero_emision_ref',$numero_emision)->get();

        $seguimiento->children2 = $seguimientos;

        $seguimientos = [$seguimiento];       
        
        return response()->json($seguimientos);
    }

    public function cantidades(Request $request){
        
      /*  $user = Auth::user();

        $dependencia = ApelacionDependencia::where('usuario',$user->username)->first();

        $periodo = '%';

        if($request->periodo){
            $periodo = $request->periodo;
        }

        $remitos = DB::connection('sqlsrv_api')->select("SELECT COUNT(*) as cantidad,
               'INGRESO' as descripcion  
        FROM apelacion_remito r
        INNER JOIN apelacion_destino d ON r.numero_emision = d.numero_emision
        INNER JOIN apelacion_estado e on d.estado_id=e.id
        WHERE e.tabla='DESTINO' and r.estado_id <> 5 and d.dependencia_id='$dependencia->id'
        AND r.periodo like '$periodo'
        UNION
        SELECT 
        COUNT(*) as cantidad
        ,ESTADO as descripcion
        FROM (
        SELECT 
        CASE  WHEN  e.id in (2,3) THEN 'ATENDIDO'
              WHEN e.id = 1 THEN 'PENDIENTE' END AS ESTADO    
        FROM apelacion_remito r
        INNER JOIN apelacion_destino d ON r.numero_emision = d.numero_emision
        INNER JOIN apelacion_estado e on d.estado_id=e.id
        WHERE e.tabla='DESTINO' and r.estado_id <> 5 and d.dependencia_id='$dependencia->id'
        AND r.periodo like '$periodo'
        ) as R
        GROUP BY R.ESTADO
        ORDER BY 1 DESC
        ");

        return response()->json($remitos);*/
        $user = Auth::user();

        $dependencia = ApelacionDependencia::where('usuario',$user->username)->first();

        $periodo = '%';

        if($request->periodo){
            $periodo = $request->periodo;
        }

        $remitos = DB::connection('sqlsrv_api')->select(
            "exec [dbo].[SP_VER_NULIDADES_ESTADO] '$dependencia->id','$periodo' " );
            return response()->json($remitos);

    }

    public function dependencia(Request $request){
        
        $user = Auth::user();
        $dependencia = NulidadDependencia::where('usuario',$user->username)->first();
        $id_dependencia = $dependencia->id;
            return response()->json($id_dependencia);

    }
  
    public function files(Request $request){

        //$remito = NulidadProceso::find($request->numero_emision);
        $remito = NulidadRemito::with('nulidad_proceso_papeleta')->find($request->numero_emision);

        $id_papeleta = $remito->nulidad_proceso_papeleta->id_papeleta;

        $files = [];

        $sistema_papeleta = SistemaPapeleta::find($id_papeleta);
        $sistema_papeleta->FEC_PAPELETA;
        $papeleta_periodo = Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('Y');
        $papeleta_mes = (int)Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('m');
        $papeleta_dia = (int)Carbon::parse($sistema_papeleta->FEC_PAPELETA)->format('d');        
        
        $sistema_reclamo_papeleta = SistemaReclamoPapeleta::find($remito->id_reclamo_papeleta);
        //print_r($sistema_reclamo_papeleta);
        if($sistema_reclamo_papeleta){
            $nro_doc_reclamo = $sistema_reclamo_papeleta->sistema_reclamo->NRO_DOC_RECLAMO;
        }

        $nro_papeleta = $sistema_papeleta->NRO_PAPELETA;
        

        //papeleta

        $COD_INFRACCION  = $sistema_papeleta->COD_INFRACCION;

        if($COD_INFRACCION=='A' || $COD_INFRACCION=='VM'){
            $pap_url = 'http://papeletas_digitalizadas_tipo_a.ctccallao.com.pe/'.$nro_papeleta.'.jpg';
        }else{
            $pap_url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/PDF/'.$papeleta_periodo.'/'.$papeleta_mes.'/'.$papeleta_dia.'/'.$nro_papeleta.'.pdf';
        }

        if($this->url_exists($pap_url)){
            $files[0] = ['name'=>'- PAPELETA','file'=>$pap_url,'exist'=>true];
        }else{
            // $files[0] = ['name'=>'1.- PAPELETA (sin archivo)','file'=>$pap_url,'exist'=>false];
        }

        //Cargo de notificación de la papeleta
        $cargo_noti_pape_ruta = DB::connection('sqlsrv_saitt')->select("
            select top 1 IMAGEN as rutnotificacionpa from sistema.NOTIFICACION_DOCUMENTOS nd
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

        if(count($cargo_noti_pape_ruta)>0){

            $ruta = str_replace('\\','/',$cargo_noti_pape_ruta[0]->rutnotificacionpa);

            $car_not_pap_url = 'http://escjqmmnoizjf.ctccallao.com.pe'.$ruta;            

            if($this->url_exists($car_not_pap_url)){
                $files[1] = ['name'=>'- NOTIFICACIÓN PAPELETA','file'=>$car_not_pap_url,'exist'=>true];
            }else{
                // $files[1] = ['name'=>'2.- NOTIFICACIÓN PAPELETA (sin archivo)','file'=>$car_not_pap_url,'exist'=>false];
            }
        }else{
            // $files[1] = ['name'=>'2.- NOTIFICACIÓN PAPELETA (sin archivo)','file'=>'','exist'=>false];
        }

        // reclamo 
        if($sistema_reclamo_papeleta){             
            $reclamo_url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo/'.$nro_doc_reclamo.'.pdf'; 

            if($this->url_exists($reclamo_url)){
                $files[2] = ['name'=>'- RECLAMO '.$nro_doc_reclamo,'file'=>$reclamo_url,'exist'=>true];
            }else{
                // $files[2] = ['name'=>'3.- RECLAMO (sin archivo)','file'=>$reclamo_url,'exist'=>false];
            }
        }

        //notificacion ifi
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

            $ruta = str_replace('\\','/',$not_ifi_rut[0]->rutnotificacionifi);

            $not_ifi_url = 'http://escjqmmnoizjf.ctccallao.com.pe'.$ruta;            

            if($this->url_exists($not_ifi_url)){
                $files[3] = ['name'=>'- NOTIFICACIÓN IFI','file'=>$not_ifi_url,'exist'=>true];
            }else{
                // $files[3] = ['name'=>'4.- NOTIFICACIÓN IFI (sin archivo)','file'=>$not_ifi_url,'exist'=>false];
            }
        }else{
            // $files[3] = ['name'=>'4.- NOTIFICACIÓN IFI (sin archivo)','file'=>'','exist'=>false];
        }

        //notificacion resolucion de sancion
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

            $ruta = str_replace('\\','/',$not_res_san_rut[0]->rutnotificacionrs);

            $not_res_san_url = 'http://escjqmmnoizjf.ctccallao.com.pe'.$ruta;            

            if($this->url_exists($not_res_san_url)){
                $files[4] = ['name'=>'- NOTIFICACIÓN RESOLUCIÓN SANCIÓN','file'=>$not_res_san_url,'exist'=>true];
            }else{
                // $files[4] = ['name'=>'5.- NOTIFICACIÓN RESOLUCIÓN SANCIÓN (sin archivo)','file'=>$not_res_san_url,'exist'=>false];
            }
        }else{
            // $files[4] = ['name'=>'5.- NOTIFICACIÓN RESOLUCIÓN SANCIÓN (sin archivo)','file'=>'','exist'=>false];
        }

        
        //informe final ifi
        $inf_fin_ifi_url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/INFORMES_INSTRUCCION/archivo_historico/'.$nro_papeleta.'_ifi.pdf'; 

        if($this->url_exists($inf_fin_ifi_url)){
            $files[5] = ['name'=>'- INFORME FINAL IFI','file'=>$inf_fin_ifi_url,'exist'=>true];
        }else{
            // $files[5] = ['name'=>'6.- INFORME FINAL IFI (sin archivo)','file'=>$inf_fin_ifi_url,'exist'=>false];
        }

        //expediente reclamo respusta
        if($sistema_reclamo_papeleta){
            $exp_rec_pap_url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo_respuesta/'.$nro_doc_reclamo.'-'.$nro_papeleta.'.pdf'; 

            if($this->url_exists($exp_rec_pap_url)){
                $files[6] = ['name'=>'- EXP. RECLAMO RESPUESTA','file'=>$exp_rec_pap_url,'exist'=>true];
            }else{
                // $files[6] = ['name'=>'7.- EXP. RECLAMO RESPUESTA (sin archivo)','file'=>$exp_rec_pap_url,'exist'=>false];
            }
        }

        //resolucion de sancion

        $res_san_url = 'http://rwfbfcunwfbz.ctccallao.com.pe/REPOSITORIO/RESOLUCIONES_OFICIO/archivo_historico/'.$nro_papeleta.'_res_sancion.pdf'; 

        if($this->url_exists($res_san_url)){
            $files[7] = ['name'=>'- RESOLUCIÓN DE SANCIÓN','file'=>$res_san_url,'exist'=>true];
        }else{
            // $files[7] = ['name'=>'8.- RESOLUCIÓN DE SANCIÓN (sin archivo)','file'=>$res_san_url,'exist'=>false];
        }

        $files[8] = ['name'=>'EXPEDIENTES ADICIONALES','file'=>null,'exist'=>false];

        $i = 9;
        //
        $data = ApelacionRemitoExpedinte::where('id_reclamo_papeleta_inicial',$remito->id_reclamo_papeleta)->get();
        
        if($data){
            foreach($data as $key => $value){                   

                $sistema_reclamo_papeleta = SistemaReclamoPapeleta::find($value->id_reclamo_papeleta);  
                            
                $nro_doc_reclamo = $sistema_reclamo_papeleta->sistema_reclamo->NRO_DOC_RECLAMO;
                
                $reclamo_url = 'http://myxhkiyyhamg.ctccallao.com.pe/Expediente_reclamo/'.$nro_doc_reclamo.'.pdf'; 
                $numero = $i+1;
                if($this->url_exists($reclamo_url)){
                    $files[$i] = ['name'=>'RECLAMO '.$nro_doc_reclamo,'file'=>$reclamo_url,'exist'=>true];
                }else{
                    // $files[$i] = ['name'=>'RECLAMO (sin archivo)','file'=>$reclamo_url,'exist'=>false];
                }
                $i++;
            }
        }
        

        return response()->json($files);
    }   
    

}