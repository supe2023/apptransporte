<?php

namespace App\Http\Controllers\FraccionamientoManual;

use App\Detalle;
use App\Fraccionamiento;
use App\FraccionamientoDetalle;
use App\FraccionamientoFile;
use App\Http\Controllers\Controller;
use App\Mail\EnviarSolicitudFraccionamiento;
use App\Models\SERVCTCCALLAO4\PapeletaFraccionamientoView;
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
            return view('fraccionamientoManual.aviso',['mensaje'=>'YA HAY UNA SOLICTUD DE FRACCIONAMIENTO']);
        }

        $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$request->id)->first();

        if($papeleta->MONTO_INSOLUTO==0 || $papeleta->MONTO_INSOLUTO<176){
            return view('fraccionamientoManual.aviso',['mensaje'=>'EL MONTO DE LA PAPELETA NO PUEDE SER FRACCIONADO']);
        }

        $numeroCuotas_selected = ($request->nro_cuota)?$request->nro_cuota:$this->getMaxNumeroCuotas($papeleta->MONTO_INSOLUTO);

        $numeroCuotas = $this->getMaxNumeroCuotas($papeleta->MONTO_INSOLUTO);

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        $fraccionamiento = $this->calcularFraccionamiento($request->id,$numeroCuotas_selected);

        return view('fraccionamientoManual.form-generar-solicitud-coactivo',[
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
                $fraccionamiento_detalle->fec_vencimiento = Carbon::parse($value['fec_vencimiento'])->format('Y-d-m');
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

        return redirect()->route('show-form-enviar-solicitud-coactivo-manual', ['id' =>$model->id]);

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
            $model->fecha =  Carbon::now()->format('Y-d-m H:i');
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

        return redirect()->route('show-form-enviar-solicitud-coactivo-manual', ['id' =>$model->id]);

    }

    public function showFormEnviarSolicitud($id){

        $fraccionamiento  = Fraccionamiento::find($id);

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        return view('fraccionamientoManual.form-enviar-solicitud-coactivo',[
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


            if ($request->has('solicitud')) {

                $folder = 'fraccionamiento/'.$request->id_fraccionamiento;

                $file = $request->file('solicitud');

                $extension = $file->getClientOriginalExtension();
                $nombre = $request->id_fraccionamiento.'solicitud.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder, $nombre, 'public');

            }

            if ($request->has('dni')) {

                $folder = 'fraccionamiento/'.$request->id_fraccionamiento;

                $file = $request->file('dni');

                $extension = $file->getClientOriginalExtension();
                $nombre = $request->id_fraccionamiento.'copia_dni.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder, $nombre, 'public');

            }

            if ($request->has('carta_poder')) {

                $folder = 'fraccionamiento/'.$request->id_fraccionamiento;

                $file = $request->file('carta_poder');

                $extension = $file->getClientOriginalExtension();
                $nombre = $request->id_fraccionamiento.'carta_poder.'.$extension;

                $fraccionamiento_file = new FraccionamientoFile;
                $fraccionamiento_file->id_fraccionamiento = $request->id_fraccionamiento;
                $fraccionamiento_file->nombre = $nombre;
                $fraccionamiento_file->extension = $extension;
                $fraccionamiento_file->int_eliminar = 1;
                $fraccionamiento_file->save();

                $file->storeAs($folder, $nombre, 'public');

            }

            $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_PARA_EVALULAR;
            $fraccionamiento->save();


        }catch(Exception $e){
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());
        }

        $this->guardarSolicitud($fraccionamiento->id);

        $nombre_pdf = $fraccionamiento->id.'-SOLICITUD.pdf';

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
        $V_DOCUMENTO = '001|2021\\\\SOLICITUDES\\\\'.$nombre_pdf.'@002|2021\\\\SOLICITUDES\\\\'.$nombre_pdf;
        $V_ID_SESION = 15;
        $V_ID_CODIGO = 0;
        $V_ID_MENSAJE = '';

        $data = DB::connection('sqlsrv_saitt')->statement('SET NOCOUNT ON ;EXEC [SISTEMA].[UP_GES_FRACCIONAMIENTO_ONLINE_INSERTAR] ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?',array($V_APE_NOM,$V_DIRECCION,$V_COD_PAIS,$V_COD_DPTO, $V_COD_PROV,$V_COD_DIST,$V_TIP_DOCUMENTO,$V_NRO_DOCUMENTO,$V_TELEFONO_CELULAR,$V_CORREO,$V_NRO_FOLIOS,$V_NRO_CUOTA,$V_ID_PAPELETA,$V_DOCUMENTO,$V_ID_SESION,$V_ID_CODIGO,$V_ID_MENSAJE));

        return redirect()->route('fraccionamiento-success-coactivo-manual', ['id' =>$fraccionamiento->id]);
    }

    public function successFraccionamiento($id){

        $fraccionamiento  = Fraccionamiento::find($id);

        return view('fraccionamientoManual.success-coactivo',[
            'fraccionamiento'=>$fraccionamiento
        ]);
    }

}
