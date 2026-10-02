<?php

namespace App\Http\Controllers\Apelacion;

use App\ApelacionTipoDocumento;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TipoDocumentoController extends Controller
{
    public function index(){

        $data = ApelacionTipoDocumento::all();

        return response()->json($data);
    }
}
