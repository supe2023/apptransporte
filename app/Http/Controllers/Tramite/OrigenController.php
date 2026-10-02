<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteOrigen;
use Illuminate\Http\Request;

class OrigenController extends Controller
{
    public function index(){

        $data = TramiteOrigen::isActive()->get();

        return response()->json($data);
    }
}
