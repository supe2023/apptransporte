<?php

namespace App\Http\Controllers\Parametro;

use App\Http\Controllers\Controller;
use App\Parametro;
use Illuminate\Http\Request;

class ParametroController extends Controller
{
    public function index(Request $request){
        
        $data = Parametro::isActive()->where('grupodatos',$request->grupodatos)->get();

        return response()->json(['data'=>$data],200);
    }
}
