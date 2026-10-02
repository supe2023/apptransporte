<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteGrupoDocumento;
use Illuminate\Http\Request;

class GrupoDocumentoController extends Controller
{
    public function index(){

        $data = TramiteGrupoDocumento::isActive()->get();

        return response()->json($data);
    }
}
