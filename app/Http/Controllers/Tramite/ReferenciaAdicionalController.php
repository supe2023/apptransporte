<?php

namespace App\Http\Controllers\Tramite;

use App\ApelacionRemito;
use App\Http\Controllers\Controller;
use App\TramiteReferenciaAdicional;
use App\TramiteRemito;
use Illuminate\Http\Request;
use DB;

class ReferenciaAdicionalController extends Controller
{
    public function index(Request $request){
        
        $data = DB::connection('sqlsrv_api')->select("
            SELECT 
            tra.id,tra.tipo,td.descripcion+'-'+r.numero_doc+'-'+r.periodo+'-'+r.sigla_doc as descripcion
            FROM tramite_referencia_adicional tra
            INNER JOIN tramite_remito r on tra.numero_emision_ref = r.numero_emision
            INNER JOIN tramite_tipo_documento td on r.tipo_documento_id = td.id 
            WHERE tra.tipo = 'T'
            AND tra.numero_emision = '$request->numero_emision'
            UNION
            SELECT 
            tra.id,tra.tipo,td.descripcion+'-'+ISNULL(r.numero_doc,'')+'-'+r.periodo+'-'+r.sigla_doc as descripcion
            FROM tramite_referencia_adicional tra
            INNER JOIN apelacion_remito r on tra.numero_emision_ref = r.numero_emision
            INNER JOIN apelacion_tipo_documento td on r.tipo_documento_id = td.id
            WHERE tra.tipo = 'A'
            AND tra.numero_emision = '$request->numero_emision'
        ");

        return response()->json($data);
    }

    public function store(Request $request){
        
        $remito = TramiteRemito::find($request->numero_emision);

        $model = new TramiteReferenciaAdicional();
        $model->periodo = date('Y');
        $model->numero_emision = $request->numero_emision;
        $model->periodo_ref = date('Y');
        $model->numero_emision_ref = $request->numero_emision_ref;        
        $model->int_eliminar = 1;
        $model->tipo = $request->tipo;        
        $model->numero_secuencia = $remito->numero_secuencia;

        if($request->tipo=='A'){
            $apelacion = ApelacionRemito::find($request->numero_emision_ref);
            $model->id_reclamo_papeleta = $apelacion->id_reclamo_papeleta;
        }       
        $model->save();

        return response()->json($model);
    }

    public function destroy($id){

        $model = TramiteReferenciaAdicional::find($id);
        $model->delete();
        return response()->json($model);

    }

    public function buscar(Request $request){

        $data = [];
        
        if($request->tipo=='T'){            

            $data = DB::connection('sqlsrv_api')->select("
            SELECT r.numero_emision as id,td.descripcion+'-'+r.numero_doc+'-'+r.periodo+'-'+r.sigla_doc as descripcion
            FROM tramite_remito r
            INNER JOIN tramite_tipo_documento td on r.tipo_documento_id = td.id
            ");
        }else{
            $data = DB::connection('sqlsrv_api')->select("
            SELECT r.numero_emision as id,td.descripcion+' '+ISNULL(r.numero_doc,'')+' '+r.periodo+' '+r.sigla_doc as descripcion
            FROM apelacion_remito r
            INNER JOIN apelacion_tipo_documento td on r.tipo_documento_id = td.id
            ");
        }
        
        return $data;
    }
}

