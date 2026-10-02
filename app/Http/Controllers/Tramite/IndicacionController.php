<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteIndicacion;
use Illuminate\Http\Request;

class IndicacionController extends Controller
{
    public function index(Request $request){

        $data = TramiteIndicacion::isActive()->get();;

        return response()->json($data);
    }
}
