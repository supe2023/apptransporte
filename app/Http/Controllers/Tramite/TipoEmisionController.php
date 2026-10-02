<?php

namespace App\Http\Controllers\Tramite;

use App\Http\Controllers\Controller;
use App\TramiteTipoEmision;
use Illuminate\Http\Request;

class TipoEmisionController extends Controller
{
    public function index(Request $request){

        $data = TramiteTipoEmision::isActive()->where('origen_id',$request->origen_id)->get();;

        return response()->json($data);
    }    
}
