<?php

namespace App\Http\Controllers\Tramite;

use App\TramiteEmpleado;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    public function index(){

        $data = TramiteEmpleado::isActive()->get();

        return response()->json($data);
    }
}
