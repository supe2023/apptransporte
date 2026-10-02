<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionCorrelativo as Model;
use App\ApelacionDependencia;
use App\ApelacionEmpleado;
use App\ApelacionRemito;
use App\ApelacionTipoDocumento;
use App\Http\Controllers\Controller;
use App\Traits\CorrelativoTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CorrelativoController extends Controller
{   
    use CorrelativoTrait;

    public function index(Request $request){

        $data = Model::with('subTipoDocumento')->isActive()
        ->where(function($q)use($request){                    

            if($request->sub_tipo_documento_id!=null){
                $q = $q->where('sub_tipo_documento_id','like',$request->sub_tipo_documento_id);
            }
            if($request->numero_doc!=null){
                $q = $q->where('numero_doc','like','%'.$request->numero_doc.'%');
            }
            if($request->asunto!=null){
                $q = $q->where('asunto','like','%'.$request->asunto.'%');
            } 
            if(isset($request->disponible) && $request->disponible){
                $numeros = ApelacionRemito::where('tipo_documento_id',ApelacionTipoDocumento::ID_RESOLUCION)->pluck('numero_doc');
                $q = $q->whereNotIn('numero_doc',$numeros);
            }

            return $q;
        })        
        ->orderBy('id','DESC')
        ->paginate(10);;

        return response()->json($data);
    }

    public function store(Request $request){

        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        $model = new Model;
        $model->periodo = date('Y');
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->dependencia_id = $dependencia->id;
        $model->sub_tipo_documento_id = $request->sub_tipo_documento_id;
        $model->numero_doc = $this->getFormaNroDoc($request->numero_doc);
        $model->fecha = $request->fecha;
        $model->asunto = $request->asunto;
        $model->int_eliminar = 1;
        $model->save();

        return response()->json($model);
    }

    public function edit($id){

        $model = Model::find($id);        

        return response()->json($model);
    }

    public function update(Request $request,$id){

        $model = Model::find($id);               
        $model->sub_tipo_documento_id = $request->sub_tipo_documento_id;
        $model->numero_doc = $this->getFormaNroDoc($request->numero_doc);
        $model->fecha = $request->fecha;
        $model->asunto = $request->asunto;
        $model->save();

        return response()->json($model);
    }

    public function destroy($id){

        $model = Model::find($id);        
        $model->int_eliminar = 0;       
        $model->save();

        return response()->json($model);
    }

    public function nextNroDoc(Request $request){

        $user = Auth::user();

        $dependencia = ApelacionDependencia::select('*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first();

        $model = $this->getNextNroDoc($dependencia->id,$request->tipo_documento_id);      
        
        return response()->json($model);        
    }
}
