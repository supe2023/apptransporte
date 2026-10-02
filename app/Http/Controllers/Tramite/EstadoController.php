<?php

namespace App\Http\Controllers\Tramite;

use App\TramiteEstado;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    public function index(Request $request){

        $data = TramiteEstado::isActive()
        ->where(function($q)use($request){

            $q = $q->where('tabla',$request->tabla);            

            return $q;

        })->get();

        return response()->json($data);
    }
}
