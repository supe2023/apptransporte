<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteTipoDocumento;
use Illuminate\Http\Request;

class TipoDocumentoController extends Controller
{
    public function index(){

        $data = TramiteTipoDocumento::isActive()->get();

        return response()->json($data);
    }
}
