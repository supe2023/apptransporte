<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionDependencia;
use App\NulidadDependencia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DependenciaController extends Controller
{
    public function index(){

        $data = ApelacionDependencia::where([
            ['int_eliminar',1],
            ['periodo_ini','<=', Carbon::now()->format('Y-m-d')],
            ['periodo_fin','>=', Carbon::now()->format('Y-m-d')]
        ])->get();

        return response()->json($data);
    }

    public function dependencias(){

        $data = NulidadDependencia::all();

        return response()->json($data);
    }
}
