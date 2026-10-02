<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionEmpleado;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index(){

        $data = ApelacionEmpleado::all();

        return response()->json($data);
    }
}
