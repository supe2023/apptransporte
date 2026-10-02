<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\Traits\TramiteRemitoTrait;
use App\TramiteDependencia;
use App\TramiteDestino;
use App\TramiteEmpleado;
use App\TramiteEstado;
use App\TramiteExpediente;
use App\TramiteGrupoDocumento;
use App\TramiteOrigen;
use App\TramiteRemito;
use App\TramiteTipoEmision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MpController extends Controller
{
    use TramiteRemitoTrait;

    public function index(Request $request){

        $rowsPerPage = ($request->per_page);              

        $data = TramiteRemito::with('empleado_emisor','tipo_documento','destinos.dependencia','estado')
        ->where(function($q)use($request){

            $q = $q->where('grupo_documento_id',TramiteGrupoDocumento::ID_MP);

            if($request->estado_id){

                $q = $q->where('estado_id',$request->estado_id);
            }

            if($request->numero_doc){

                $q = $q->where('numero_doc','like','%'.$request->numero_doc.'%');
            }

            if($request->asunto){

                $q = $q->where('asunto','like','%'.$request->asunto.'%');
            }

            return $q;
        })
        ->orderBy('numero_emision','DESC')
        ->paginate($rowsPerPage);

        return response()->json($data);
    }

    public function store(Request $request){

        if($request->tipo_emision_id=='03' && $request->dni){

            $this->validate($request,[
                'dni' => 'digits:8',             
            ],[
                'dni.digits'=>'El campo DNI debe tener :digits dígitos',                
            ]);
        }

        if($request->tipo_emision_id=='02' && $request->ruc){
            $this->validate($request,[
                'ruc' => 'digits:11',             
            ],[
                'ruc.digits'=>'El campo RUC debe tener :digits dígitos',                
            ]);
        }
        

        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();
        
        $dependencia_id = ($request->dependencia_id_rem)?$request->dependencia_id_rem:$empleado->dependencia_id;

        $dependencia = TramiteDependencia::find($dependencia_id);

        $model = new TramiteRemito;
        $model->periodo = date('Y');
        $model->numero_emision = $this->getMaxNumeroEmision();
        $model->dependencia_id = $dependencia_id;
        $model->empleado_emi_id = $this->getEmpleadoIdByDependencia($dependencia_id);
        $model->fecha = $request->fecha.' '.$request->hora;
        $model->asunto = $request->asunto;
        $model->estado_id = TramiteEstado::ID_REMITO_ESTADO_PROYECTO;
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->empleado_res_id = $empleado->id;
        $model->numero_doc = $request->numero_doc;
        $model->sigla_doc = $this->getSiglaIdByDependencia($dependencia_id);
        $model->int_eliminar = 1;
        $model->observacion = $request->observacion;             
        $model->folios = $request->folios;
        $model->tipo_emision_id = $request->tipo_emision_id;
        $model->dni = $request->dni;
        $model->ruc = $request->ruc;
        $model->empleado_emi_descripcion = ($request->tipo_emision_id==TramiteTipoEmision::ID_INSTITUCION)?$dependencia->empleado->cargo.' '.$dependencia->empleado->nombre_completo:$request->empleado_emi_descripcion;
        $model->grupo_documento_id = TramiteGrupoDocumento::ID_MP;
        $model->referencia_descripcion = $request->referencia_descripcion;         
        $model->numero_secuencia = $this->getMaxNumeroSecuencia();
        $model->origen_id = $request->origen_id;
        $model->numero_dias_atencion = $request->numero_dias_atencion;
        $model->remitente_id = $request->remitente_id;
        $model->created_at = Carbon::now();
        $model->save();

        //registro el destino
        $destinos = $request->destinos;

        foreach($destinos as $des){

            $dependencia = TramiteDependencia::find($des['dependencia_id']);

            $destino = new TramiteDestino;
            $destino->periodo = date('Y');
            $destino->numero_emision = $model->numero_emision;
            $destino->dependencia_id = $des['dependencia_id'];
            $destino->empleado_des_id = $this->getEmpleadoIdByDependencia($des['dependencia_id']);
            $destino->estado_id = TramiteEstado::ID_DESTINO_ESTADO_NO_LEIDO;
            $destino->int_eliminar = 1;
            $destino->motivo_id = $des['motivo_id'];
            $destino->indicacion_id = $des['indicacion_id'];
            $destino->prioridad_id = $des['prioridad_id'];
            $destino->empleado_des_descripcion = $dependencia->empleado->cargo.' '.$dependencia->empleado->nombre_completo;
            $destino->save();                
        }

        if($request->origen_id==TramiteOrigen::ID_EXTERNO && $request->numero_expediente){

            $exp = new TramiteExpediente();
            $exp->periodo = $request->periodo_expediente;
            $exp->numero_secuencia = $model->numero_secuencia;
            $exp->numero_expediente = $request->numero_expediente;
            $exp->int_eliminar = 1;
            $exp->save();
        }
        
        return response()->json($model);
    }

    public function edit($id){

        $model = TramiteRemito::with('destinos','tipo_documento','expediente')->find($id);

        return response()->json($model);
    }    

    public function update(Request $request, $id){
        

        if($request->tipo_emision_id=='03' && $request->dni){
            $this->validate($request,[
                'dni' => 'digits:8',             
            ],[
                'dni.digits'=>'El campo DNI debe tener :digits dígitos',                
            ]);
        }

        if($request->tipo_emision_id=='02' && $request->ruc){
            $this->validate($request,[
                'ruc' => 'digits:11',             
            ],[
                'ruc.digits'=>'El campo RUC debe tener :digits dígitos',                
            ]);
        }

        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();
        
        $dependencia_id = ($request->dependencia_id_rem)?$request->dependencia_id_rem:$empleado->dependencia_id;

        $dependencia = TramiteDependencia::find($dependencia_id);

        $model = TramiteRemito::find($id);    
        $model->dependencia_id = $dependencia_id;
        $model->empleado_emi_id = $this->getEmpleadoIdByDependencia($dependencia_id);                            
        $model->fecha = $request->fecha.' '.$request->hora;
        $model->asunto = $request->asunto;
        $model->estado_id = $request->estado_id;
        $model->tipo_documento_id = $request->tipo_documento_id;        
        $model->numero_doc = $request->numero_doc;  
        $model->sigla_doc = $this->getSiglaIdByDependencia($dependencia_id);       
        $model->observacion = $request->observacion;        
        $model->folios = $request->folios;
        $model->tipo_emision_id = $request->tipo_emision_id;
        $model->dni = $request->dni;
        $model->ruc = $request->ruc;
        $model->empleado_emi_descripcion = ($request->tipo_emision_id==TramiteTipoEmision::ID_INSTITUCION)?$dependencia->empleado->cargo.' '.$dependencia->empleado->nombre_completo:$request->empleado_emi_descripcion;
        $model->referencia_descripcion = $request->referencia_descripcion;
        $model->origen_id = $request->origen_id;
        $model->numero_dias_atencion = $request->numero_dias_atencion;
        $model->remitente_id = $request->remitente_id;
        $model->updated_at = Carbon::now();
        $model->save();

        $model->destinos()->delete();

        $destinos = $request->destinos;

        foreach($destinos as $des){

            $dependencia = TramiteDependencia::find($des['dependencia_id']);

            $destino = new TramiteDestino;
            $destino->periodo = date('Y');
            $destino->numero_emision = $model->numero_emision;
            $destino->dependencia_id = $des['dependencia_id'];
            $destino->empleado_des_id = $this->getEmpleadoIdByDependencia($des['dependencia_id']);
            $destino->estado_id = TramiteEstado::ID_DESTINO_ESTADO_NO_LEIDO;
            $destino->int_eliminar = 1;
            $destino->motivo_id = $des['motivo_id'];
            $destino->indicacion_id = $des['indicacion_id'];
            $destino->prioridad_id = $des['prioridad_id'];
            $destino->empleado_des_descripcion = $dependencia->empleado->cargo.' '.$dependencia->empleado->nombre_completo;
            $destino->save();           
        }        

        if($model->expediente){
            $exp = TramiteExpediente::find($model->numero_secuencia);
            $exp->periodo = $model->periodo;
            $exp->numero_secuencia = $model->numero_secuencia;
            $exp->numero_expediente = $request->numero_expediente;
            $exp->int_eliminar = 1;
            $exp->save();
        }else{
            if($request->origen_id==TramiteOrigen::ID_EXTERNO && $request->numero_expediente){
            
                $exp = new TramiteExpediente();
                $exp->periodo = $request->periodo_expediente;
                $exp->numero_secuencia = $model->numero_secuencia;
                $exp->numero_expediente = $request->numero_expediente;
                $exp->int_eliminar = 1;
                $exp->save();     
            }
        }               

        return response()->json($model);
    }


    public function emitir(Request $request){        

        $model = TramiteRemito::find($request->numero_emision);                                
        $model->fecha = $request->fecha.' '.date('H:i:s');;        
        $model->estado_id = TramiteEstado::ID_REMITO_ESTADO_RECIBIDO;                      
        $model->save();
        
        TramiteDestino::where([
            ['numero_emision',$request->numero_emision]            
        ])->update([
            'estado_id' => TramiteEstado::ID_DESTINO_ESTADO_RECIBIDO,            
            'fecha_recepcion' => date('d-m-Y H:i'),
        ]);
        
        return response()->json($model);
    }
}
