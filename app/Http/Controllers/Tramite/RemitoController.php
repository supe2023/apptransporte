<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteDestino;
use App\TramiteEmpleado;
use App\TramiteEstado;
use App\TramiteReferencia;
use App\TramiteRemito;
use App\Traits\TramiteRemitoTrait;
use App\TramiteDependencia;
use App\TramiteGrupoDocumento;
use App\TramiteTipoEmision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class RemitoController extends Controller
{
    use TramiteRemitoTrait;

    public function index(Request $request){

        $rowsPerPage = ($request->per_page);

        $user = Auth::user();        

        $data = TramiteRemito::isActive()
        ->with('empleado_emisor','tipo_documento','destinos.dependencia','estado','remito_inicial.tipo_documento')
        ->where(function($q)use($request){

            $q = $q->where('dependencia_id',$request->dependencia_id);

            $q = $q->where('grupo_documento_id','<>',TramiteGrupoDocumento::ID_MP);

            if($request->estado_id){

                $q = $q->where('estado_id',$request->estado_id);
            }

            if($request->numero_doc){

                $q = $q->where('numero_doc','like','%'.$request->numero_doc.'%');
            }

            if($request->asunto){

                $q = $q->where('asunto','like','%'.$request->asunto.'%');
            }

            if($request->numero_doc_inicial){

                $q->whereHas('remito_inicial',function($q)use($request){

                    $q->where('numero_doc','like','%'.$request->numero_doc_inicial.'%');                        
                });
            }

            return $q;
        })
        ->orderBy('numero_emision','DESC')
        ->paginate($rowsPerPage);

        return response()->json($data);
    }

    public function store(Request $request){

        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();
        
        $dependencia_id = $request->dependencia_id_rem;

        $dependencia = TramiteDependencia::find($dependencia_id);

        $model = new TramiteRemito;
        $model->periodo = date('Y');
        $model->numero_emision = $this->getMaxNumeroEmision();
        $model->dependencia_id = $dependencia_id;
        $model->empleado_emi_id = $this->getEmpleadoIdByDependencia($dependencia_id);
        $model->fecha = $request->fecha.' '.date('H:i:s');
        $model->asunto = $request->asunto;
        $model->estado_id = TramiteEstado::ID_REMITO_ESTADO_PROYECTO;
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->empleado_res_id = $empleado->id;
        $model->numero_doc = $this->getFormaNroDoc($request->numero_doc);
        $model->sigla_doc = $this->getSiglaIdByDependencia($dependencia_id);
        $model->int_eliminar = 1;
        $model->observacion = $request->observacion;             
        $model->folios = $request->folios;
        $model->grupo_documento_id = TramiteGrupoDocumento::ID_INSTITUCION;
        $model->tipo_emision_id = TramiteTipoEmision::ID_INSTITUCION;
        $model->referencia_descripcion = $request->referencia_descripcion;        
        $model->empleado_emi_descripcion = $dependencia->empleado->cargo.' '.$dependencia->empleado->nombre_completo;
        $model->numero_dias_atencion = $request->numero_dias_atencion;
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

        if($request->numero_emision_ref){
            $referencia = new TramiteReferencia();
            $referencia->periodo = date('Y');
            $referencia->numero_emision = $model->numero_emision;
            $referencia->periodo_ref = date('Y');
            $referencia->numero_emision_ref = $request->numero_emision_ref;        
            $referencia->int_eliminar = 1;
            $referencia->save();            
        }

        //numero de secuencia
        if(!$request->numero_emision_ref){
            $model->numero_secuencia = $this->getMaxNumeroSecuencia();
            $model->save();
        }else{
            $model_referencia = TramiteRemito::find($request->numero_emision_ref);
            $model->numero_secuencia = $model_referencia->numero_secuencia;
            $model->save();
        }
        
        return response()->json($model);
    }

    public function edit($id){

        $model = TramiteRemito::with('destino','destinos','tipo_documento')->find($id);        

        return response()->json($model);
    }

    public function update(Request $request, $id){

        $model = TramiteRemito::find($id);                                
        $model->fecha = $request->fecha.' '.date('H:i:s');
        $model->asunto = $request->asunto;
        $model->estado_id = $request->estado_id;
        $model->tipo_documento_id = $request->tipo_documento_id;        
        $model->numero_doc = $this->getFormaNroDoc($request->numero_doc);         
        $model->observacion = $request->observacion;                
        $model->folios = $request->folios;
        $model->referencia_descripcion = $request->referencia_descripcion;
        $model->numero_dias_atencion = $request->numero_dias_atencion;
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

        return response()->json($model);
    }


    public function emitir(Request $request){

        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();

        $model = TramiteRemito::find($request->numero_emision);                                
        $model->fecha = $request->fecha.' '.date('H:i:s');;        
        $model->estado_id = TramiteEstado::ID_REMITO_ESTADO_RECIBIDO;                      
        $model->save();       

        $referencia = $model->referencia;

        if($referencia){                                   

            TramiteDestino::where([
                ['numero_emision',$referencia->numero_emision_ref],
                ['dependencia_id',$empleado->dependencia_id],
            ])->update([
                'estado_id' => TramiteEstado::ID_DESTINO_ESTADO_DERIVADO,
                'empleado_mod_id' =>  $empleado->id,
                'fecha_derivacion' => date('d-m-Y H:i'),
            ]);                
        }

        TramiteDestino::where([
            ['numero_emision',$request->numero_emision]            
        ])->update([
            'estado_id' => TramiteEstado::ID_DESTINO_ESTADO_RECIBIDO,            
            'fecha_recepcion' => date('d-m-Y H:i'),
        ]);
        
        return response()->json($model);
    }

    public function referencia(Request $request){
        
        $referencias = [];

        $data = TramiteRemito::with('referencias.remito_inicial.tipo_documento','referencias.children')->find($request->numero_emision);

        $referencias = $data->referencias;       
        
        return response()->json($referencias);
    }   

    public function referenciaAll(Request $request){
        
        $referencias = [];

        $data = TramiteRemito::with('referencias.remito_inicial.tipo_documento','referencias.children')->find($request->numero_emision);        

        $referencia = new \stdClass;
        $referencia->children = $data->referencias;
        $referencia->remito_inicial = TramiteRemito::with('tipo_documento')->find($request->numero_emision);     
        $referencias = [$referencia];
        
        return response()->json($referencias);
    }

    public function cantidades(Request $request){
                    
        $remitos = DB::connection('sqlsrv_api')->select("SELECT COUNT(*) as cantidad,
        e.descripcion
        FROM tramite_remito r
        INNER JOIN tramite_destino d ON r.numero_emision = d.numero_emision
        INNER JOIN tramite_estado e on d.estado_id=e.id
        WHERE e.tabla='DESTINO' and r.estado_id <> 5 and d.dependencia_id='$request->dependencia_id'
        GROUP BY d.estado_id,e.descripcion
        ");

        return response()->json($remitos);
    }

    public function nextNroDoc(Request $request){

        $user = Auth::user();

        $empleado = TramiteEmpleado::where('usuario',$user->username)->first();

        $model = $this->getNextNroDoc($empleado->dependencia_id,$request->tipo_documento_id);

        return response()->json($model);
    }
}
