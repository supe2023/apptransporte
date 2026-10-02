<?php

namespace App\Http\Controllers\Nulidad;

use App\NulidadDependencia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DependenciaController extends Controller
{
    public function index(){

        $data = NulidadDependencia::all();

        return response()->json($data);
    }


}
