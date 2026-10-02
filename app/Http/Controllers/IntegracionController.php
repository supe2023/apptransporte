<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IntegracionController extends Controller
{
    public function login(Request $request){

        return view('integracion.login',[
            'username'=>$request->username,
            'password'=>$request->password,
        ]);        
    }
}
