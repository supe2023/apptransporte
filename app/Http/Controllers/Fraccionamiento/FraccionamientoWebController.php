<?php

namespace App\Http\Controllers\Fraccionamiento;
use App\Detalle;
use App\Fraccionamiento;
use App\FraccionamientoDetalle;
use App\FraccionamientoFile;
use App\Http\Controllers\Controller;
use App\Mail\EnviarSolicitudFraccionamiento;
use App\Mail\fraccionamiento\Contacto;
use App\Models\SERVCTCCALLAO4\PapeletaFraccionamientoView;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoCuota;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamientoPapeleta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Mail;
use App\Traits\FraccionamientoTrait;
use App\Traits\GlobalTrait;
use App\FraccionamientoContacto;

class FraccionamientoWebController extends Controller
{
    use FraccionamientoTrait,GlobalTrait;

    public function index(Request $request){

        $data = [];

        if($request->numero && $request->buscarBy){

            $data = PapeletaFraccionamientoView::where(function($q)use($request){

                $fraccionaiento = Fraccionamiento::where(function($q)use($request){
                    if($request->numero && $request->buscarBy=='papeleta'){
                        $q = $q->where([
                            ['papeleta',$request->numero],
                            ['int_eliminar',1],
                        ]);
                    }

                    if($request->numero && $request->buscarBy=='placa'){
                        $q = $q->where([
                            ['placa',$request->numero],
                            ['int_eliminar',1],
                        ]);
                    }
                    return $q;
                })
                ->get()
                ->pluck('id_papeleta');

                // dd($fraccionaiento);

                $q->whereNotIn('ID_PAPELETA',$fraccionaiento);

                $q->where('MONTO_INSOLUTO','<>','0.00');

                if($request->numero && $request->buscarBy=='papeleta'){
                    $q->where('NRO_PAPELETA',$request->numero);
                }

                if($request->numero && $request->buscarBy=='placa'){
                    $q->where('PLACA',$request->numero);
                }
            })->get();
        }

        return view('fraccionamiento.index',['data'=>$data]);
    }

    //fraccionamiento normal
    public function showFormGenerarSolicitud(Request $request){

        //obtengo las papeleta

        $fraccionamiento = Fraccionamiento::isActive()->where([
            ['papeleta',$request->id],
            ['estado_id','<>',Detalle::ID_FRACCIONAMIENTO_REGISTRADO]
        ])->first();

        if($fraccionamiento){
            return view('fraccionamiento.aviso',['mensaje'=>'YA HAY UNA SOLICTUD DE FRACCIONAMIENTO']);
        }

        $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$request->id)->first();

        if($papeleta->MONTO_INSOLUTO<176){
            return view('fraccionamiento.aviso',['mensaje'=>'EL MONTO DE LA PAPELETA NO PUEDE SER FRACCIONADO']);
        }

        //resolución de perdida

        $numeroCuotas_selected = ($request->nro_cuota)?$request->nro_cuota:$this->getMaxNumeroCuotas($papeleta->MONTO_INSOLUTO);

        $numeroCuotas = $this->getMaxNumeroCuotas($papeleta->MONTO_INSOLUTO);

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        $fraccionamiento = $this->calcularFraccionamiento($request->id,$numeroCuotas_selected);

        return view('fraccionamiento.form-generar-solicitud',[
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
            'dni'=>'required|digits:11',
            'celular'=>'required|digits:9',
            'correo'=>'required|email|confirmed'
        ],[
            'dni.digits' => 'El campo DNI debe tener :digits digitos',
            'celular.digits' => 'El campo celular debe tener :digits digitos',
            'correo.email' => 'El campo correo debe ser valido',
            'correo.confirmed' => 'El correo de confirmación debe ser igual al correo',
        ]);

        try{

            DB::beginTransaction();

            $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$request->id)->first();

            $data = $this->calcularFraccionamiento($request->id,$request->nro_cuota);

            $fechaPap = $this->getFormatDateBD($papeleta->FEC_PAPELETA);

            $model  = new Fraccionamiento;
            $model->fecha =  Carbon::now()->format('Y-m-d H:i:s');
            $model->solicitante = $request->solicitante;
            $model->dni = $request->dni;
            $model->direccion = $request->direccion;
            $model->correo = $request->correo;
            $model->celular = $request->celular;
            $model->int_eliminar = 1;
            $model->estado_id = Detalle::ID_FRACCIONAMIENTO_REGISTRADO;
            $model->tipo_persona_id = $request->tipo_persona_id;
            $model->id_papeleta = $papeleta->ID_PAPELETA;
            $model->papeleta = $papeleta->NRO_PAPELETA;
            $model->placa = $papeleta->PLACA;
            $model->monto_papeleta = $papeleta->MONTO_INSOLUTO;
            // $model->monto_fraccionado = $data[0]['mon_insoluto'];
	        $model->infraccion = $papeleta->COD_INFRACCION;
            $model->fecha_papeleta = $papeleta->FEC_PAPELETA;
            //$model->fecha_papeleta = $fechaPap;
            $model->save();

            //obtengo el fraccionamiento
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
                $fraccionamiento_detalle->save();
            }

            DB::commit();

        }catch(\Exception $e){
            DB::rollBack();
            \Log::debug('error al registrar fraccionamiento' . $e->getMessage());
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());

        }

        return redirect()->route('show-form-enviar-solicitud', ['id' =>$model->id]);

    }

    public function update(Request $request, $id){

        $this->validate($request,[
            'dni'=>'required|digits:11',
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

        return redirect()->route('show-form-enviar-solicitud', ['id' =>$model->id]);

    }

    public function showFormEnviarSolicitud($id){

        $fraccionamiento  = Fraccionamiento::find($id);

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        return view('fraccionamiento.form-enviar-solicitud',[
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

        //     $valor = SistemaFraccionamiento::max('NRO_VALOR')+1;
        //     $papeleta = $fraccionamiento->id_papeleta;
        //     $monto_total = $fraccionamiento->monto_papeleta;

	    //  //registro el fraccionamiento
        //     $sistema_fraccionamiento = new SistemaFraccionamiento;
        //     $sistema_fraccionamiento->NRO_VALOR = $valor;
        //     $sistema_fraccionamiento->NRO_FRACCIONAMIENTO = '001-'.'000000'.$valor.'-'.date('Y');
        //     $sistema_fraccionamiento->FEC_FRACCIONAMIENTO = Carbon::now()->format('Y-m-d');
        //     $sistema_fraccionamiento->DIRECCION = strtoupper($fraccionamiento->direccion);
        //     $sistema_fraccionamiento->DISTRITO_TRANS = NULL;
        //     $sistema_fraccionamiento->TIP_DOCUMENTO = '002';
        //     $sistema_fraccionamiento->NRO_DOCUMENTO = $fraccionamiento->dni;
        //     $sistema_fraccionamiento->TELEFONO_CASA = NULL;
        //     $sistema_fraccionamiento->TELEFONO_CELULAR = $fraccionamiento->celular;
        //     $sistema_fraccionamiento->CORREO =  $fraccionamiento->email;
        //     $sistema_fraccionamiento->NRO_CUOTA = $fraccionamiento->fraccionamiento_detalle()->count();
        //     $sistema_fraccionamiento->EST_PROCESO = '001';
        //     $sistema_fraccionamiento->EST_MOVIMIENTO = '001';
        //     $sistema_fraccionamiento->FEC_REGISTRO = Carbon::now();
        //     $sistema_fraccionamiento->INT_ELIMINAR = 1;
        //     $sistema_fraccionamiento->SITUACIONFRACCIO = 'SOLICITA';
        //     $sistema_fraccionamiento->save();

        //     //registro el fraccionamiento papeleta
        //     $sistema_fraccionamiento_papeleta = new SistemaFraccionamientoPapeleta;
        //     $sistema_fraccionamiento_papeleta->ID_FRACCIONAMIENTO = $sistema_fraccionamiento->ID_FRACCIONAMIENTO;
        //     $sistema_fraccionamiento_papeleta->ID_PAPELETA = $fraccionamiento->id_papeleta;
        //     $sistema_fraccionamiento_papeleta->MON_INSOLUTO = $monto_total;
        //     $sistema_fraccionamiento_papeleta->FEC_REGISTRO = Carbon::now();
        //     $sistema_fraccionamiento_papeleta->INT_ELIMINAR = 1;
        //     $sistema_fraccionamiento_papeleta->save();

        //     //regstro fraccionamiento cuotas
        //     foreach($fraccionamiento->fraccionamiento_detalle as $valor){

        //         $sistema_fraccioanamiento_cuota = new SistemaFraccionamientoCuota;
        //         $sistema_fraccioanamiento_cuota->ID_FRACCIONAMIENTO = $sistema_fraccionamiento->ID_FRACCIONAMIENTO;
        //         $sistema_fraccioanamiento_cuota->CODIGO_CUOTA = $papeleta.'-0'.$valor->nro_cuota;
        //         $sistema_fraccioanamiento_cuota->NRO_CUOTA = $valor->nro_cuota;
        //         $sistema_fraccioanamiento_cuota->MON_INSOLUTO = $valor->mon_insoluto;
        //         $sistema_fraccioanamiento_cuota->MON_fACTOR = 0;
        //         $sistema_fraccioanamiento_cuota->MON_COSTAS = 0;
        //         $sistema_fraccioanamiento_cuota->MON_GA = 0;
        //         $sistema_fraccioanamiento_cuota->MON_GE = 0;
        //         $sistema_fraccioanamiento_cuota->MON_INTERES = $valor->mon_interes;
        //         $sistema_fraccioanamiento_cuota->MON_TOTAL = $valor->mon_total;
        //         $sistema_fraccioanamiento_cuota->FEC_VENCIMIENTO = Carbon::parse($valor->fec_vencimiento)->format('Y-m-d');
        //         $sistema_fraccioanamiento_cuota->EST_PROCESO = '001';
        //         $sistema_fraccioanamiento_cuota->EST_MOVIMIENTO = '001';
        //         $sistema_fraccioanamiento_cuota->FEC_REGISTRO = Carbon::now();
        //         $sistema_fraccioanamiento_cuota->INT_ELIMINAR = 1;
        //         $sistema_fraccioanamiento_cuota->save();
	    //  }

        //  $fraccionamiento->id_fraccionamiento = $sistema_fraccionamiento->ID_FRACCIONAMIENTO;
         $fraccionamiento->estado_id = Detalle::ID_FRACCIONAMIENTO_PARA_EVALULAR;
         $fraccionamiento->save();

        }catch(Exception $e){
            return back()
            ->withErrors(["message"=>$e->getMessage()])->withInput($request->input());
        }

        if (config('app.env') == 'prod'){
            $email = 'mesadepartes@municallao.gob.pe';
            $emails = ['sistemassupe@municallao.gob.pe']; //correos
        }

        if (config('app.env') == 'local'){
            $email = $fraccionamiento->correo;
            $emails = ['sistemassupe@municallao.gob.pe'];
        }

        Mail::to($email)
        ->cc($fraccionamiento->correo,config('app.name').' - SOLICITUD DE FRACCIONAMIENTO '.$fraccionamiento->dni)
        ->bcc($emails,config('app.name').' - SOLICITUD DE FRACCIONAMIENTO '.$fraccionamiento->papeleta)
        ->queue(new EnviarSolicitudFraccionamiento($fraccionamiento));

        return redirect()->route('fraccionamiento-success', ['id' =>$fraccionamiento->id]);
    }

    public function successFraccionamiento($id){

        $fraccionamiento  = Fraccionamiento::find($id);

        return view('fraccionamiento.success',[
            'fraccionamiento'=>$fraccionamiento
        ]);
    }

    //contatenos

    public function showFormContacto(Request $request)
    {
        $papeleta = PapeletaFraccionamientoView::where('NRO_PAPELETA',$request->id)->first();

        if($papeleta->AMNISTIA == 1){
            return view('fraccionamientoManual.aviso',['mensaje'=>'LA PAPELETA TIENE DESCUENTOS DE AMNISTÍA']);
        }

        $tipo_personas  = Detalle::where('maestro_id',Detalle::ID_TIPOPERSONAFRACCIONAMIENTO)->get();

        $mensaje = DB::connection('sqlsrv_saitt')->select("
        select
        CASE WHEN pa.TotalPagar < 176
            THEN 'El monto de la papeleta debe ser mayor a S/ 176'
                WHEN pa.TotalPagar > 176  AND isnull ((SELECT        TOP 1 'S'
                FROM sistema.REsolucion_PAPELETA rep INNER JOIN
                sistema.resolucion re ON re.id_Resolucion = rep.id_Resolucion AND re.int_Eliminar = 1 AND re.tip_resolucion in ('001','002','003','009','036','050')
                WHERE  rep.ID_PAPELETA = pa.IdPapeleta AND rep.INT_ELIMINAR = 1), 'N') = 'N'
            then 'Aun no cuenta con resolucion de sancion, Vuelva a revisar dentro de dos dias habiles'

        end mensaje

        from PapeletaView pa where pa.NroPapeleta='$request->id'
        ");

        // dd($mensaje);
        $sms = '';

        if($mensaje[0]->mensaje!=null){

            $sms = $mensaje[0]->mensaje;

            $emails = [];

            if (config('app.env') == 'prod'){
                $email = 'legal.reclamos.ctc@gmail.com';
                //
            }

            if (config('app.env') == 'local'){
                $email = 'sistemassupe@municallao.gob.pe';
                $emails = ['sistemassupe@municallao.gob.pe'];
            }

            if($mensaje!='El monto de la papeleta debe ser mayor a S/ 176'){

                $fraccionamiento_contacto = new FraccionamientoContacto;
                $fraccionamiento_contacto->id_papeleta = $papeleta->ID_PAPELETA;
                $fraccionamiento_contacto->mensaje = $sms;
                $fraccionamiento_contacto->fecha_hora = Carbon::now()->format('Y-m-d H:i:s');
                $fraccionamiento_contacto->int_eliminar = 1;
                $fraccionamiento_contacto->save();

                // Mail::to($email)
                // ->bcc($emails,config('app.name').' - CONTACTO '.$request->dni)
                // ->queue(new Contacto($papeleta,$sms));
            }

        }else{

            $fraccionamiento = Fraccionamiento::where('papeleta',$request->id)->first();

            if($fraccionamiento){
                if($fraccionamiento->estado_id==Detalle::ID_FRACCIONAMIENTO_APROBADO){
                    $sms = 'Ya cuenta con resolucion';
                }

                if($fraccionamiento->estado_id==Detalle::ID_FRACCIONAMIENTO_PERDIDA){
                    $sms = 'La resolucion ha sido perdida';
                }
            }
        }

        return view('fraccionamiento.form-contacto',[
            'id' => $papeleta->ID_PAPELETA,
            'papeleta' => $papeleta,
            'tipo_personas'=>$tipo_personas,
            'mensaje'=>$sms
        ]);
    }

    public function enviarConsulta(Request $request){

        $this->validate($request,[
            'dni'=>'required|digits:11',
            'celular'=>'required|digits:9',
            'correo'=>'required|email|confirmed'
        ],[
            'dni.digits' => 'El campo DNI debe tener :digits digitos',
            'celular.digits' => 'El campo celular debe tener :digits digitos',
            'correo.email' => 'El campo correo debe ser valido',
            'correo.confirmed' => 'El correo de confirmación debe ser igual al correo',
        ]);

        if (config('app.env') == 'prod'){
            $email = 'v.quique@municallao.gob.pe';
            $emails = ['sistemassupe@municallao.gob.pe']; //correos
        }

        if (config('app.env') == 'local'){
            $email = $request->correo;
            $emails = ['sistemassupe@municallao.gob.pe'];
        }

        Mail::to($email)
        ->cc($request->correo,config('app.name').' - CONTACTO '.$request->dni)
        ->bcc($emails,config('app.name').' - CONTACTO '.$request->dni)
        ->queue(new Contacto($request));

        return redirect()->route('fraccionamiento-success-contacto');

    }

    public function successConsulta()
    {
        return view('fraccionamiento.success-contacto');
    }
}
