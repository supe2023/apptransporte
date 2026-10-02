<?php

namespace App\Http\Controllers\Nulidad;

use App\ApelacionDependencia;
use App\NulidadDependencia;
use App\NulidadDestino;
use App\ApelacionEmpleado;
use App\ApelacionEstado;
use App\NulidadProceso;
use App\ApelacionReferencia;
use App\NulidadRemito;
use App\Http\Controllers\Controller;
use App\Models\SERVCTCCALLAO4\ReclamoPendienteView;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use DB;

use App\Traits\RemitonulTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NulidadProcesoController extends Controller
{
    use RemitonulTrait;
    
    public function store(Request $request){
        
        $user = Auth::user();

        $dependencia = NulidadDependencia::where('usuario',$user->username)->first();              

       //$papeleta = SistemaPapeleta::where(
       // 'nro_papeleta',$request->papeleta )->first();


       $papeleta  = SistemaPapeleta::where([
            ['nro_papeleta',$request->papeleta]         
            
        ])->first();

        $nulidad_procesado = NulidadProceso::where([
            ['papeleta',$request->papeleta],            
            ['finalizado','0']         
        ])->first();

        if($nulidad_procesado ){            
            return response()->json(['error'=>['Hay un registro de nulidad pendiente para la papeleta '.$nulidad_procesado->papeleta.'']],422);
        }

        if(!$papeleta ){            
            return response()->json(['error'=>['La papeleta Nro'.$request->papeleta.', no existe en el CONTROLPK']],422);
        }
        $año=  date('Y');
        $dependencia_id =$request->dependencia_id;   
        $empleado_destino= $this->getEmpleadoIdByDependencia($dependencia_id);
       
       $datos = DB::connection('sqlsrv_saitt')->select("SELECT id_papeleta,nro_papeleta,placa,CONVERT(CHAR(10),FEC_PAPELETA,103) AS fecha
        FROM SISTEMA.PAPELETA WHERE INT_ELIMINAR=1 AND NRO_PAPELETA='$request->papeleta'");
            $id_papeleta=  $datos [0]->id_papeleta;
            $nro_papeleta=  $datos [0]->nro_papeleta;
            $placa=  $datos [0]->placa;
            $fecha=  $datos [0]->fecha;
            $tipo_plantilla=$request->tipo;

      $verificarresolucion = DB::connection('sqlsrv_saitt')->select("SELECT TOP 1 r.ID_RESOLUCION 
            FROM SISTEMA.RESOLUCION_PAPELETA RPA INNER JOIN SISTEMA.RESOLUCION R ON R.ID_RESOLUCION =RPA.ID_RESOLUCION WHERE R.INT_ELIMINAR=1 AND RPA.INT_ELIMINAR=1 AND ISNULL(RpA.ID_PAPELETA_CADUCIDAD,0)=0 AND RPA.ID_PAPELETA='$id_papeleta'");
       if(!$verificarresolucion  ){            
        return response()->json(['error'=>['No existe resolucion activa para papeleta  '.$nro_papeleta.'']],422);
    }

$remito = DB::connection('sqlsrv_api')->select("exec [DBO].[SP_GUARDAR_NULIDAD] 0,0,'$id_papeleta','$año','','','$request->fecha','$nro_papeleta','$placa','$fecha','$dependencia->id','$dependencia->empleado_id','$dependencia->id','$dependencia->empleado_id','$request->asunto','$request->tipo_documento_id','$dependencia->firma_id','$dependencia->sigla','',' $request->observacion','$tipo_plantilla',' $request->autoridad'");
//print_r($remito);

 return response()->json( $remito );


 



/*
        // dd($empleado);
        $model = new ApelacionRemito();
        $model->periodo = date('Y');
        $model->numero_emision = $this->getMaxNumeroEmision();
        $model->dependencia_id = $dependencia->id;
        $model->empleado_emi_id = $dependencia->empleado_id;
        $model->fecha = $request->fecha.' '.date('H:i:s');
        $model->asunto = $request->asunto;
        $model->estado_id = ApelacionEstado::ID_REMITO_ESTADO_RECIBIDO;
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->empleado_res_id = $dependencia->empleado_id;
        $model->numero_doc = $request->numero_doc;
        $model->sigla_doc = $dependencia->sigla;
        $model->expediente_adm = $request->expediente_adm;
        $model->int_eliminar = 1;
        $model->id_reclamo_papeleta = $request->id_reclamo_papeleta;
        $model->save();

        //registro el destino
        $destino = new ApelacionDestino();
        $destino->periodo = date('Y');
        $destino->numero_emision = $model->numero_emision;
        $destino->dependencia_id = $request->dependencia_id;
        $destino->empleado_des_id = $this->getEmpleadoIdByDependencia($request->dependencia_id);
        $destino->estado_id = ApelacionEstado::ID_DESTINO_ESTADO_RECIBIDO;
        $destino->int_eliminar = 1;
        $destino->save();                

        $reclamo_procesado = new ApelacionReclamoProcesado();
        $reclamo_procesado->id_reclamo_papeleta = $reclamo_pendiente->id_reclamo_papeleta;
        $reclamo_procesado->id_reclamo = $reclamo_pendiente->id_reclamo;
        $reclamo_procesado->id_papeleta = $reclamo_pendiente->id_papeleta;
        $reclamo_procesado->tipo = $reclamo_pendiente->tipo;
        $reclamo_procesado->nro_reclamo = $reclamo_pendiente->nro_reclamo;
        $reclamo_procesado->fecha = $reclamo_pendiente->fecha;
        $reclamo_procesado->papeleta = $reclamo_pendiente->papeleta;
        $reclamo_procesado->placa = $reclamo_pendiente->placa;
        $reclamo_procesado->fecha_papeleta = $reclamo_pendiente->fecha_papeleta;
        $reclamo_procesado->int_eliminar = 1;
        $reclamo_procesado->numero_emision = $model->numero_emision;
        $reclamo_procesado->save();*/


        
      //  return response()->json($model);
    }

    public function eliminar(Request $request){

        $remito = ApelacionRemito::find($request->numero_emision);

        $remitos = ApelacionRemito::where('id_reclamo_papeleta',$remito->id_reclamo_papeleta)->get();

        if(count($remitos)==1){

            $remito->delete();

            $destino = ApelacionDestino::find($request->numero_emision);
            $destino->delete();

            $reclamo_procesado = ApelacionReclamoProcesado::where('numero_emision',$request->numero_emision)->first();
            $reclamo_procesado->delete();
        }else{
            return response()->json([
                'error'=>[
                    'error'=>[
                        'El exp. ya tiene documentos generados por otras bandejas para verificar click en seguimiento.'
                    ]
                ]
            ],422);
        }

        return response()->json('ok');

        //$referencia = ApelacionReferencia::where('numero_emision_ref',$request->numero_emision)->first();
    }


    public function datos_papeleta(Request $request){
        



        $datos = DB::connection('sqlsrv_saitt')->select("SELECT ID_PAPELETA,NRO_PAPELETA,PLACA,CONVERT(CHAR(10),FEC_PAPELETA,112) AS FEC_PAPELETA
        FROM SISTEMA.PAPELETA WHERE INT_ELIMINAR=1 AND NRO_PAPELETA='$request->papeleta'");

        return response()->json($datos);
    }
}