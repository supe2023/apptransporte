<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramitePeriodo;
use Illuminate\Http\Request;

class PeridoController extends Controller
{
    public function index(){

        $data = TramitePeriodo::all();

        return response()->json($data);
    }
}
