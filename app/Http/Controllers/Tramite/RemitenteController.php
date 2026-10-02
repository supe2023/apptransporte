<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\TramiteRemitente as Model;
use DB;

class RemitenteController extends Controller
{
    public function index(Request $request){

        $data = Model::select(DB::raw("documento as id,case when tipo_documento_id='03' then  nombre+' '+apellido_paterno+' '+apellido_materno else razon_social end as descripcion"))
        ->where(function($q)use($request){
            if($request->tipo_documento_id){
                $q = $q->where('tipo_documento_id',$request->tipo_documento_id);
            }            
            return $q;
        })
        ->orderBy('descripcion','ASC')
        ->get();

        return response()->json($data);
    }

    public function store(Request $request){

        $this->validate($request,[
            'documento'=>'unique:App\TramiteRemitente,documento',
        ],[
            'documento.unique' => 'El documento ya esta registrado.'
        ]);

        $model = new Model;
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->documento = $request->documento;
        $model->nombre = $request->nombre;
        $model->apellido_paterno = $request->apellido_paterno;
        $model->apellido_materno = $request->apellido_materno;
        $model->razon_social = $request->razon_social;
        $model->direccion = $request->direccion;
        $model->save();

        return response()->json($model);

    }

    public function update(Request $request,$id){

        $model = Model::find($id);
        $model->tipo_documento_id = $request->tipo_documento_id;
        $model->documento = $request->documento;
        $model->nombre = $request->nombre;
        $model->apellido_paterno = $request->apellido_paterno;
        $model->apellido_materno = $request->apellido_materno;
        $model->razon_social = $request->razon_social;
        $model->direccion = $request->direccion;
        $model->save();

        return response()->json($model);
    }
    
}
