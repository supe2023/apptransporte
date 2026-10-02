<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionDependencia;
use App\ApelacionDestino;
use App\ApelacionEmpleado;
use App\ApelacionEstado;
use App\ApelacionReclamoProcesado;
use App\ApelacionReferencia;
use App\ApelacionRemito;
use App\Http\Controllers\Controller;
use App\Models\SERVCTCCALLAO4\ReclamoPendienteView;
use App\Traits\RemitoTrait;
use App\Traits\GlobalTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReclamoProcesadoController extends Controller
{
    use RemitoTrait,GlobalTrait;

    public function emitir(Request $request){

        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        $reclamo_pendiente = ReclamoPendienteView::find($request->id_reclamo_papeleta);
        //print_r($reclamo_pendiente);exit();

        $reclamo_procesado = ApelacionReclamoProcesado::where([
            ['papeleta',$reclamo_pendiente->papeleta],
            ['nro_reclamo',$reclamo_pendiente->nro_reclamo],
        ])->first();

        if($reclamo_procesado){
            return response()->json(['error'=>['La papeleta '.$reclamo_pendiente->papeleta.' con el reclamo ' .$reclamo_pendiente->nro_reclamo. ' ya se encuentra atendida']],422);
        }

        $fecha_formateada = $this->getFormatDateBD($request->fecha);
        //print_r($this->getFormatDateBD($fecha_formateada));exit();

        // dd($empleado);
        $model = new ApelacionRemito();
        $model->periodo = date('Y');
        $model->numero_emision = $this->getMaxNumeroEmision();
        $model->dependencia_id = $dependencia->id;
        $model->empleado_emi_id = $dependencia->empleado_id;
        //$model->fecha = $request->fecha.' '.date('H:i:s');
        $model->fecha = $fecha_formateada.' '.date('H:i:s');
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
        $reclamo_procesado->save();

        return response()->json($model);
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
    }
}
