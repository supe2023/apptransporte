<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionSubTipoDocumento;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SubTipoDocumentoController extends Controller
{
    public function index(Request $request){

        $data = ApelacionSubTipoDocumento::isActive()
        ->where(function($q)use($request){
            if($request->tipo_documento_id){
               $q =  $q->where('tipo_documento_id',$request->tipo_documento_id);
            }

            return $q;

        })
        ->get();

        return response()->json($data);
    }
}
