<?php

namespace App\Http\Controllers\Test;

use App\Http\Controllers\Controller;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamoPapeleta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use DB;

class TestController extends Controller
{
    public function index(Request $request){
        
        phpinfo();
    }
}
