<?php

namespace App\Http\Controllers\Fraccionamiento;

use App\Detalle;
use App\Fraccionamiento;
use App\FraccionamientoDetalle;
use App\FraccionamientoFile;
use App\Http\Controllers\Controller;
use App\Mail\EnviarSolicitudFraccionamientoCoactivo;
use App\Models\SERVCTCCALLAO4\PapeletaFraccionamientoView;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoCuota;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use App\Models\SERVCTCCALLAO4\SistemaReclamoPapeleta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Mail;
use App\Traits\FraccionamientoTrait;


class FraccionamientoWebCoactivoController extends Controller
{

    use FraccionamientoTrait;

    public function showFormGenerarSolicitud(Request $request){

        $fraccionamiento = Fraccionamiento::where([
            ['papeleta',$request->id],
            ['estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO]
        ])->first();

        if($fraccionamiento){
            return view('fraccionamiento.aviso',['mensaje'=>'YA HAY UNA SOLICTUD DE FRACCIONAMIENTO']);
        }

        $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$request->id)->first();

        if($papeleta->MONTO_INSOLUTO==0 || $papeleta->MONTO_INSOLUTO<176){
            return view('fraccionamiento.aviso',['mensaje'=>'EL MONTO DE LA PAPELETA NO PUEDE SER FRACCIONADO']);
        }

        $numeroCuotas_selected = ($request->nro_cuota)?$request->nro_cuota:$this->getMaxNumeroCuotas($papeleta->MONTO_INSOLUTO);

        $numeroCuotas = $this->getMaxNumeroCuotas($papeleta->MONTO_INSOLUTO);

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        $fraccionamiento = $this->calcularFraccionamiento($request->id,$numeroCuotas_selected);

        return view('fraccionamiento.form-generar-solicitud-coactivo',[
            'id' => $papeleta->NRO_PAPELETA,
            'numeroCuotas'=> $numeroCuotas,
            'papeleta' => $papeleta,
            'tipo_personas' => $tipo_personas,
            'fraccionamiento' => $fraccionamiento,
            'numeroCuotas_selected'=>$numeroCuotas_selected
        ]);
    }

    public function store(Request $request){

        $this->validate($request,[
            'dni'=>'required|digits:8',
            'celular'=>'required|digits:9',
            'correo'=>'required|email|confirmed'
        ],[
            'dni.digits' => 'El campo DNI debe tener :digits digitos',
            'celular.digits' => 'El campo celular debe tener :digits digitos',
            'correo.email' => 'El campo correo debe ser valido',
            'correo.confirmed' => 'El correo de confirmación debe ser igual al correo',
        ]);

        $estado = Detalle::where([
            ['maestro_id',Detalle::ID_ESTADOFRACCIONAMIENTO],
            ['key','001'],
        ])->first(); //registrado

        try{

            DB::beginTransaction();

            $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$request->id)->first();

            $data = $this->calcularFraccionamiento($request->id,$request->nro_cuota);

            $model  = new Fraccionamiento;
            $model->fecha =  Carbon::now()->format('Y-m-d H:i:s');
            $model->solicitante = $request->solicitante;
            $model->dni = $request->dni;
            $model->direccion = $request->direccion;
            $model->correo = $request->correo;
            $model->celular = $request->celular;
            $model->int_eliminar = 1;
            $model->estado_id = $estado->id;
            $model->tipo_persona_id = $request->tipo_persona_id;
            $model->id_papeleta = $papeleta->ID_PAPELETA;
            $model->papeleta = $papeleta->NRO_PAPELETA;
            $model->placa = $papeleta->PLACA;
            $model->monto_papeleta = $papeleta->MONTO_INSOLUTO;
            // $model->monto_fraccionado = $data[0]['mon_insoluto'];
	        $model->infraccion = $papeleta->COD_INFRACCION;
            $model->ind_coactivo = 1;
            $model->fecha_papeleta = $papeleta->FEC_PAPELETA;
            $model->nro_expediente = $papeleta->NRO_EXPEDIENTE;
            $model->save();

            //obtengo las papeletas

            foreach($data as $key => $value){
                $fraccionamiento_detalle = new FraccionamientoDetalle;
                $fraccionamiento_detalle->id_fraccionamiento = $model->id;
                $fraccionamiento_detalle->nro_cuota = $key+1;
                $fraccionamiento_detalle->mon_insoluto = $value['mon_insoluto'];
                $fraccionamiento_detalle->int_eliminar = 1;
                $fraccionamiento_detalle->amortizacion = $value['amortizacion'];
                $fraccionamiento_detalle->mon_interes = $value['mon_interes'];
                $fraccionamiento_detalle->saldo = $value['saldo'];
                $fraccionamiento_detalle->fec_vencimiento = Carbon::parse($value['fec_vencimiento'])->format('Y-m-d');
                $fraccionamiento_detalle->mon_ga = $value['mon_ga'];
                $fraccionamiento_detalle->mon_factor = $value['mon_factor'];
                $fraccionamiento_detalle->mon_ge = $value['mon_ge'];
                $fraccionamiento_detalle->tamn = $value['tamn'];
                $fraccionamiento_detalle->mon_total = $value['mon_total'];
                $fraccionamiento_detalle->mon_costas = $value['mon_costas'];
                $fraccionamiento_detalle->save();
            }

            DB::commit();

        }catch(\Exception $e){
            DB::rollBack();
            \Log::debug('error al registrar fraccionamiento' . $e->getMessage());
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());

        }

        return redirect()->route('show-form-enviar-solicitud-coactivo', ['id' =>$model->id]);

    }

    public function update(Request $request, $id){

        $this->validate($request,[
            'dni'=>'required|digits:8',
            'celular'=>'required|digits:9',
            'correo'=>'required|email'
        ],[
            'dni.digits' => 'El campo DNI debe tener :digits digitos',
            'celular.digits' => 'El campo celular debe tener :digits digitos',
            'correo.email' => 'El campo correo debe ser valido',
        ]);

        try{

            DB::beginTransaction();

            $model  = Fraccionamiento::find($id);
            $model->fecha =  Carbon::now()->format('Y-m-d H:i:s');
            $model->solicitante = $request->solicitante;
            $model->dni = $request->dni;
            $model->direccion = $request->direccion;
            $model->correo = $request->correo;
            $model->celular = $request->celular;
            $model->int_eliminar = 1;
            $model->tipo_persona_id = $request->tipo_persona_id;

            $model->save();

            DB::commit();

        }catch(\Exception $e){
            DB::rollBack();
            \Log::debug('error al registrar fraccionamiento' . $e->getMessage());
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());

        }

        return redirect()->route('show-form-enviar-solicitud-coactivo', ['id' =>$model->id]);

    }

    public function showFormEnviarSolicitud($id){

        $fraccionamiento  = Fraccionamiento::find($id);

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        return view('fraccionamiento.form-enviar-solicitud-coactivo',[
            'fraccionamiento'=>$fraccionamiento,
            'tipo_personas'=>$tipo_personas,
        ]);
    }

    public function enviarSolicitud(Request $request){

        $this->validate($request,[
            'solicitud' => 'required',
            'dni' => 'required',
        ],[
            'solicitud.required'=>'La Solicitud fraccionamiento es requerido',
            'dni.required'=>'La copia de DNI es requerido',
        ]);

        try{

            $fraccionamiento  = Fraccionamiento::find($request->id_fraccionamiento);
            $f_anio = intval(Carbon::now()->format('Y'));
            $f_mes = intval(Carbon::now()->format('m'));
            $f_dia = intval(Carbon::now()->format('d'));


            if ($request->has('solicitud')) {

                $folder_solicitud = $f_anio.'/'.$f_mes.'/'.$f_dia.'/'.$fraccionamiento->id_papeleta;

                $file = $request->file('solicitud');

                $extension = $file->getClientOriginalExtension();
                $nombre_solicitud = $fraccionamiento->id_papeleta.'_solicitud.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre_solicitud;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder_solicitud, $nombre_solicitud, 'frac');

            }

            if ($request->has('dni')) {

                //$folder = 'fraccionamiento/'.$request->id_fraccionamiento;
                $folder_dni = $f_anio.'/'.$f_mes.'/'.$f_dia.'/'.$fraccionamiento->id_papeleta;

                $file = $request->file('dni');

                $extension = $file->getClientOriginalExtension();
                $nombre_dni = $fraccionamiento->id_papeleta.'_copiadni.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre_dni;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder_dni, $nombre_dni, 'frac');

            }

            if ($request->has('carta_poder')) {

                //$folder = 'fraccionamiento/'.$request->id_fraccionamiento;
                $folder_carta = $f_anio.'/'.$f_mes.'/'.$f_dia.'/'.$fraccionamiento->id_papeleta;

                $file = $request->file('carta_poder');

                $extension = $file->getClientOriginalExtension();
                $nombre_carta = $fraccionamiento->id_papeleta.'_cartapoder.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre_carta;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder_carta, $nombre_carta, 'frac');

            }

            $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_PARA_EVALULAR;
            $fraccionamiento->save();


        }catch(Exception $e){
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());
        }

         $emails = [];

        if (config('app.env') == 'prod'){
            $email = 'analista2@ctccallao.com.pe';
            if($fraccionamiento->nro_expediente){
                //$emails = ['llggmze@hotmail.com']; //correos
            }

        }

        //Enviar correo

       /*  if (config('app.env') == 'local'){
            $email = 'analista2@ctccallao.com.pe';
            $emails = ['analista2@ctccallao.com.pe'];
        }

        Mail::to($email)
        ->cc($fraccionamiento->correo,config('app.name').' - SOLICITUD DE FRACCIONAMIENTO '.$fraccionamiento->dni)
        ->bcc($emails,config('app.name').' - SOLICITUD DE FRACCIONAMIENTO '.$fraccionamiento->papeleta)
        ->queue(new EnviarSolicitudFraccionamientoCoactivo($fraccionamiento)); */

        //$this->guardarSolicitud($fraccionamiento->id);

        $rutas = '';

        if(isset($folder_solicitud)){
            $ruta_solicitud = $folder_solicitud.'/'.$nombre_solicitud;
            $rutas .= '001|'.$ruta_solicitud;
        }
        if(isset($folder_dni)){
            $ruta_dni = $folder_dni.'/'.$nombre_dni;
            $rutas .= '@002|'.$ruta_dni;
        }
        if(isset($folder_carta)){
            $ruta_carta = $folder_carta.'/'.$nombre_carta;
            $rutas .= '@003|'.$ruta_carta;
        }


        $V_APE_NOM = strtoupper($fraccionamiento->solicitante);
        $V_DIRECCION = strtoupper($fraccionamiento->direccion);
        $V_COD_PAIS = '01';
        $V_COD_DPTO = '24';
        $V_COD_PROV = '01';
        $V_COD_DIST = '01';
        $V_TIP_DOCUMENTO = '001';
        $V_NRO_DOCUMENTO = $fraccionamiento->dni;
        $V_TELEFONO_CELULAR = $fraccionamiento->celular;
        $V_CORREO = $fraccionamiento->correo;
        $V_NRO_FOLIOS = 2;
        $V_NRO_CUOTA = $fraccionamiento->fraccionamiento_detalle->count();
        $V_ID_PAPELETA = $fraccionamiento->id_papeleta;
        $V_DOCUMENTO = $rutas;
        $V_ID_SESION = 15;
        $V_ID_CODIGO = 0;
        $V_ID_MENSAJE = '';


        $result = DB::connection('sqlsrv_saitt')->select("declare @VO_ID_CODIGO int, @VO_ID_MENSAJE varchar(250)
                EXEC [SISTEMA].[UP_GES_FRACCIONAMIENTO_ONLINE_INSERTAR] '$V_APE_NOM', '$V_DIRECCION','$V_COD_PAIS','$V_COD_DPTO','$V_COD_PROV','$V_COD_DIST','$V_TIP_DOCUMENTO','$V_NRO_DOCUMENTO','$V_TELEFONO_CELULAR','$V_CORREO','$V_NRO_FOLIOS','$V_NRO_CUOTA','$V_ID_PAPELETA','$V_DOCUMENTO','$V_ID_SESION',@VO_ID_CODIGO output, @VO_ID_MENSAJE output
                select @VO_ID_CODIGO as ID, @VO_ID_MENSAJE as MENSAJE
        ");

        $id_fraccionamiento = $result[0]->ID;

        $sistema_fraccionamiento = SistemaFraccionamiento::find($id_fraccionamiento);
        $sistema_fraccionamiento_papeleta = SistemaFraccionamientoPapeleta::where('ID_FRACCIONAMIENTO',$sistema_fraccionamiento->ID_FRACCIONAMIENTO)->first();
        $sistema_reclamo_papeleta  = SistemaReclamoPapeleta::find($sistema_fraccionamiento_papeleta->ID_RECLAMO_PAPELETA);

        $id_reclamo =  $sistema_reclamo_papeleta ->ID_RECLAMO;

        $fraccionamiento  = Fraccionamiento::find($request->id_fraccionamiento);
        $fraccionamiento->id_reclamo = $id_reclamo;
        $fraccionamiento->id_fraccionamiento = $id_fraccionamiento;
        $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_APROBADO;
        $fraccionamiento->save();

        return redirect()->route('fraccionamiento-success-coactivo', ['id' =>$fraccionamiento->id]);
    }

    public function successFraccionamiento($id){

        $fraccionamiento  = Fraccionamiento::find($id);
        return view('fraccionamiento.success-coactivo',[ 'fraccionamiento'=>$fraccionamiento ]);
    }

}
