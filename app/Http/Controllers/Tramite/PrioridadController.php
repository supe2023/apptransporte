<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramitePrioridad;
use Illuminate\Http\Request;

class PrioridadController extends Controller
{
    public function index(){

        $data = TramitePrioridad::isActive()->get();

        return response()->json($data);
    }
}
