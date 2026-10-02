<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\SeguridadRole;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $this->validate($request, [
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required'   => 'Ingrese usuario.',
            'password.required'    => 'Ingrese contraseña.',
        ]);
        
        $credentials = $request->only('username','password');
        $credentials['deleted_at']= NULL;   

        if (!Auth::attempt($credentials)) {            
            return response()->json([
                'error'=>[
                    'error'=>[
                        'Estas credenciales no coinciden con nuestros registros.'
                    ]
                ]
            ],422);
        }        

        $http = new \GuzzleHttp\Client;

        try {

            $response = $http->post(config('services.passport.login_endpoint'), [
                'form_params' => [
                    'grant_type' => 'password',
                    'client_id' => config('services.passport.client_id'),
                    'client_secret' => config('services.passport.client_secret'),
                    'username' => $request->username,
                    'password' => $request->password, 
                    'scope' => Auth::user()->role              
                ]
            ]);
                
            $accesos = json_decode((string) $response->getBody());            

            return response()->json([
                'token'=>$accesos->access_token,
                'code'=>200
            ],200);

        } catch (\GuzzleHttp\Exception\BadResponseException $e) {
            if ($e->getCode() === 400) {               
                return response()->json([
                    'error'=>'Solicitud incorrecta',
                    'code'=>400
                ],400);
            } else if ($e->getCode() === 401) {            
                return response()->json([
                    'error'=>'No autorizado',
                    'code'=>401
                ],401);
            }

            return response()->json([
                'error'=>'Algo salió mal en el servidor', 
                'code'=>$e->getCode()
            ]);
        }

    }

    public function register(Request $request)
    {        
        $roles = SeguridadRole::all()->pluck('name')->toArray();
        
        $roles_in ='';

        foreach($roles as $value){
            $roles_in .=$value.',' ;
        }

        $request->validate([
            'name'=>'required|string',
            'username' => 'required|string|max:255',            
            'password' => 'required|string|min:6|confirmed', 
            'role' => "required|in:$roles_in",           
        ]);

        return User::create([
            'name' => $request->name,            
            'username' => $request->username,
            'sigla'   => $request->sigla,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);
    }

    public function logout()
    {
        auth()->user()->tokens->each(function ($token, $key) {
            $token->delete();
        });

        return response()->json('Logged out successfully', 200);
    }

    public function user(Request $request)
    {
        $user = auth()->user();   

        $role = SeguridadRole::where('name',$user->role)->first();

        $permisos = $role->permissions()->orderBy('orden','ASC')->get();                 

        return response()->json([
            'user' => $user,
            'permisos' => $permisos,            
        ]);
    }    
       
    public function changePassword(Request $request)
    {
        $this->validate($request,[
            'password' => 'required',
            'password_confirmation' => 'required',
        ]);
        
        $user = auth()->user();

        if(!$user){
            return response()->json(['error'=>'invalid_credentials'],401);
        }

        $user->password = Hash::make($request->password);

        $user->remember_token = Str::random(60);

        $user->save();

        return response()->json('ok');
    }

    public function updatePassword(Request $request)
    {
        $this->validate($request,[
            'username'=>'required',
            'password' => 'required'            
        ]);
        
        $user = User::where('username',$request->username)->first();
        $user->password = Hash::make($request->password);
        $user->save();       

        return response()->json($user);
    }
}
