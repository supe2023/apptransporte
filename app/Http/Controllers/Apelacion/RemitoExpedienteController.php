<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionRemito;
use App\ApelacionRemitoExpedinte;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RemitoExpedienteController extends Controller
{
    public function index(Request $request){

        $data = ApelacionRemitoExpedinte::where('id_reclamo_papeleta_inicial',$request->id_reclamo_papeleta)->get();

        return response()->json($data);
    }

    public function store(Request $request){

        $remito = ApelacionRemito::find($request->numero_emision);
        $model = new ApelacionRemitoExpedinte;
        $model->numero_emision = $request->numero_emision;
        $model->id_reclamo_papeleta = $request->id_expediente;
        $model->id_reclamo_papeleta_inicial = $remito->id_reclamo_papeleta;
        $model->save();

        return response()->json($model);
    }

    public function destroy($id){

        $model = ApelacionRemitoExpedinte::find($id);
        $model->delete();

        return response()->json($model);
    }
}