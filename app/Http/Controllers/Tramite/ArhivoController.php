<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\TramiteArchivo as Model;
use App\TramiteRemito;
use Illuminate\Support\Facades\Storage;

class ArhivoController extends Controller
{
    public function index(Request $request){

        $data = Model::isActive()->where('numero_emision',$request->numero_emision)->get();

        return response()->json($data);
    }

    public function store(Request $request){
        

        $remito = TramiteRemito::find($request->numero_emision);

        $model = new Model;
        $model->tipo = $request->tipo;
        $model->numero_emision = $request->numero_emision;       
        $model->numero_secuencia = $remito->numero_secuencia;             
        $model->int_eliminar = 1;

        $file = $request->file('file');

        $name = uniqid().'.'.$file->getClientOriginalExtension();                                                                                                

        $file->storeAs($remito->numero_emision, $name, 'tramite');

        $model->file = $name; 
        $model->descripcion = $file->getClientOriginalName();

        if($request->tipo==1){
            $model->descripcion = $remito->tipo_documento->descripcion;
        }else{
            if($request->descripcion){
                $model->descripcion = $request->descripcion;
            }
        }

        $model->save();

        return response()->json($model);
    }

    public function destroy($id)
    {
        $model = Model::find($id); 

        if($model->file){

            Storage::disk('tramite')->delete($model->numero_emision.'/'.$model->file);
        }
        $model->int_eliminar = 0;
        $model->save();

        return response()->json($model);
    }
}
