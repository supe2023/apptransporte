<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteMotivo;
use Illuminate\Http\Request;

class MotivoController extends Controller
{
    public function index(){

        $data = TramiteMotivo::isActive()->get();

        return response()->json($data);
    }
}
