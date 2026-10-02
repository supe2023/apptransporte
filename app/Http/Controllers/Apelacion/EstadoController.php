<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionEstado;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    public function index(Request $request){

        $data = ApelacionEstado::where(function($q)use($request){

            $q = $q->where('tabla',$request->tabla);

            // if($request->tabla=='REMITO'){
            //     $q->whereIn('id',ApelacionEstado::ID_REMITO_ESTADOS_ATENCION);
            // }
            // if($request->tabla=='DESTINO'){
            //     $q->whereIn('id',ApelacionEstado::ID_REMITO_ESTADOS_RECEPCION);
            // }

            return $q;

        })->get();

        return response()->json($data);
    }
}
