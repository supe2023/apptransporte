<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionDependencia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class TipoDocumentoDependenciaController extends Controller
{
    public function index(){

        $user = Auth::user();

         $dependencia = ApelacionDependencia::select('*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first(); 

        $dependencia = ApelacionDependencia::find($dependencia->id);

        $data = $dependencia->tipo_documento;

        return response()->json($data);
    }

    public function nulidad_documentos(){
        $user = Auth::user();

         $dependencia = ApelacionDependencia::select('*')->join('apelacion_dependecia_usuario', 'apelacion_dependecia_usuario.id_apelacion_dependencia', '=', 'apelacion_dependencia.id')
        ->where([
            ['apelacion_dependecia_usuario.username',$user->username],
            ['apelacion_dependencia.int_eliminar',1],
            ['apelacion_dependencia.periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['apelacion_dependencia.periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->first(); 

        $dependencia = ApelacionDependencia::find($dependencia->id);

        $data = $dependencia->tipo_documento;

        return response()->json($data);
    }

}
