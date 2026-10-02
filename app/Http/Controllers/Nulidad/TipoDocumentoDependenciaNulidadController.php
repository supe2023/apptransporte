<?php

namespace App\Http\Controllers\Nulidad;

use App\NulidadDependencia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TipoDocumentoDependenciaNulidadController extends Controller
{
    public function index(){

        $user = Auth::user();

        $dependencia = NulidadDependencia::where('usuario',$user->username)->first();
        $dependencia = NulidadDependencia::find($dependencia->id);
        $data = $dependencia->tipo_documento;
        return response()->json($data);
    }

}
