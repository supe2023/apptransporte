<?php

namespace App;

use App\Traits\FechaTrait;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use DB;

class NulidadRemito extends Model
{
    use FechaTrait;

    protected $connection = 'sqlsrv_api';

    protected $table = 'nulidad_remito';   
    
    protected $primaryKey = 'numero_emision';    

    public $keyType = 'string';    

    public $incrementing = false;    

    protected $casts = [
        'numero_emision' => 'string',        
    ];

    public $timestamps = false;
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function empleado_emisor()
    {
        return $this->belongsTo(ApelacionEmpleado::class,'empleado_emi_id','id');
    }

    public function empleado_responsable()
    {
        return $this->belongsTo(ApelacionEmpleado::class,'empleado_res_id','id');
    }

    public function dependencia()
    {
        return $this->belongsTo(ApelacionDependencia::class);
    }

    public function estado()
    {
        return $this->belongsTo(ApelacionEstado::class)->where('tabla','REMITO_NULIDAD');
    }

    public function destinos()
    {
        return $this->hasMany(NulidadDestino::class,'numero_emision','numero_emision');
    }

    public function destino()
    {
        return $this->hasOne(NulidadDestino::class,'numero_emision','numero_emision');
    }

    public function tipo_documento()
    {
        return $this->belongsTo(ApelacionTipoDocumento::class);
    }    

    public function referencia()
    {
        return $this->hasOne(ApelacionReferencia::class,'numero_emision','numero_emision');
    }

    public function referencias()
    {
        return $this->hasMany(ApelacionReferencia::class,'numero_emision','numero_emision');
    }

    public function nulidad_proceso()
    {
        return $this->belongsTo(NulidadProceso::class,'numero_emision','numero_emision');
    }

    public function seguimientos()
    {
        return $this->hasMany(ApelacionReferencia::class,'numero_emision_ref','numero_emision');
    }

    public function expedientes()
    {
        return $this->hasMany(ApelacionRemitoExpedinte::class,'id_reclamo_papeleta_inicial','id_reclamo_papeleta');        
    }

    public function apelacion_periodo(){
        return $this->belongsTo(ApelacionPeriodo::class,'periodo','periodo');
    }

    public function nulidad_firma(){
        return $this->belongsTo(ApelacionFirma::class,'firma_id','id');
    }
    
    public function nulidad_proceso_papeleta()
    {   
        return $this->belongsTo(NulidadProceso::class,'numero_emision_inicial','numero_emision');
    }

    


    //GET

    public function getFechaFormateada($value){

        return $this->getFechaDayMonthTextYear($value);
    }
    public function getFechaAttribute($value)
    {
        return Carbon::parse($value)->format('d-m-Y H:i');
    }

    public function getNumeroDocAttribute($value)
    {
        if($value){
            $value = '0000000000' . $value;
            return substr($value, -5, 5);
            // return (int)$value;
        }
        
        return $value;
    }  
    public function getDatosPapeletaAR($dato)
    {
        $placa=$this->nulidad_proceso_papeleta->placa;
        $numero=$this->nulidad_proceso_papeleta->papeleta;

        if($dato=="NRO")
        {
          $dato= $numero;
        }
        else 
        {
          $dato=$placa;
        }
        return $dato;

    }
    public function getPropietariosCPK($dato)
    {
        $id_papeleta=$this->nulidad_proceso_papeleta->id_papeleta;
        $result = DB::connection('sqlsrv_saitt')->select("SELECT LTRIM(RTRIM(APE_NOM))AS APE_NOM,LTRIM(RTRIM(DIRECCION)) AS DIRECCION  ,LTRIM(RTRIM(ISNULL(UBI.NOM_DISTRITO,P.DISTRITO_TRANS)))AS NOM_DISTRITO,ID_PAPELETA_PROPIETARIO
       FROM SISTEMA.PAPELETA_PROPIETARIO P
       LEFT JOIN SISTEMA.UBIGEO UBI
       ON  UBI.COD_DEPARTAMENTO=P.COD_DPTO
       AND UBI.COD_PROVINCIA=P.COD_PROV
       AND UBI.COD_DISTRITO=P.COD_DIST
       AND UBI.INT_ELIMINAR=1
       WHERE P.INT_ELIMINAR=1 AND P.ID_PAPELETA=$id_papeleta ORDER BY P.ID_PAPELETA_PROPIETARIO ");
       
            
            if($result[0]->APE_NOM){

                    $propietario_uno=$result[0]->APE_NOM;
                    $direccion_uno=$result[0]->DIRECCION;
                    $distrito_uno=$result[0]->NOM_DISTRITO;
                    $id_uno=$result[0]->ID_PAPELETA_PROPIETARIO;
            
            }    
            
            $otros_prop="";
            $otros_dir="";
            $otros_dis="";
            $id=0;
            foreach ($result as $valor)
            {

               $id= $valor->ID_PAPELETA_PROPIETARIO;
                if($id!=$id_uno)               
                {
                    if($otros_prop=="")              
                    {

                        $otros_prop=$valor->APE_NOM; 
                        $otros_dir=$valor->DIRECCION."-".$valor->NOM_DISTRITO;

                    }
                    else {

                        $otros_prop=$otros_prop."/".$valor->APE_NOM;
                        $otros_dir=$otros_dir."/".$valor->DIRECCION."-".$valor->NOM_DISTRITO;

                        
                    }
                }


            }

        if($dato=="PPRO")
        {

            $dato= $propietario_uno;
        }
        else if($dato=="PDIR")
        {

            $dato=  $direccion_uno;
        }    
        else if($dato=="PDIS")
        {

            $dato=  $distrito_uno;
        }   

        //else if($dato=="PNOM")
        //{
         //   $dato=$distrito_uno;
       // }
        else if($dato=="OPRO")
        {

            $dato= $otros_prop;
        }
        else if($dato=="ODIR")
        {

            $dato=  $otros_dir;
        }  

         return  $dato;


    }
    public function getDatosPapeletaCPK($dato)
    {
      //N/F
       $id_papeleta=$this->nulidad_proceso_papeleta->id_papeleta;
       $result = DB::connection('sqlsrv_saitt')->select("SELECT R.NRO_RESOLUCION,CONVERT(CHAR(10),R.FEC_RESOLUCION,103)AS FEC_RESOLUCION,
       IFI.NRO_INFORME,
       CONVERT(CHAR(10),IFI.FEC_INFORME,103)AS FEC_INFORME,PA.COD_INFRACCION ,CONVERT(CHAR(10),PA.FEC_PAPELETA,103)AS FEC_PAPELETA, 
       [SISTEMA].[FUN_GES_INFRACCION_CONTENIDO_CLON](PA.TIP_PAPELETA,PA.COD_INFRACCION,YEAR(CONVERT(DATE,PA.FEC_PAPELETA,103)),MONTH(CONVERT(DATE,PA.FEC_PAPELETA,103)),'PORCENTAJE') AS
       PORCENTAJE  
       FROM SISTEMA.RESOLUCION_PAPELETA RPA
       INNER JOIN SISTEMA.RESOLUCION R
       ON R.ID_RESOLUCION=RPA.ID_RESOLUCION
       AND R.INT_ELIMINAR=1
       INNER JOIN SISTEMA.PAPELETA PA
       ON PA.ID_PAPELETA=RPA.ID_PAPELETA
       LEFT JOIN SISTEMA.INFORME_INSTRUCCION IFI
       ON IFI.ID_PAPELETA=RPA.ID_PAPELETA
       AND IFI.INT_ELIMINAR=1
       AND ISNULL(IFI.ID_PAPELETA_CADUCIDAD,0)=0
       WHERE RPA.SANCION='1' AND ISNULL(RPA.ID_PAPELETA_CADUCIDAD,0)=0 AND RPA.INT_ELIMINAR=1 AND RPA.ID_PAPELETA=$id_papeleta");

       if($result[0]->NRO_RESOLUCION){
           $resolucion = $result[0]->NRO_RESOLUCION;
           $fecha_resolucion=  $result[0]->FEC_RESOLUCION;
           $ifi= $result[0]->NRO_INFORME;
           $fecha_ifi=  $result[0]->FEC_INFORME;
           $fecha_papeleta=$result[0]->FEC_PAPELETA;
           $cod_infraccion=$result[0]->COD_INFRACCION;
           $porcentaje=$result[0]->PORCENTAJE;

           // +' de fecha ' +FECHA;
       }                        

      if($dato=="RS")
      {
        $dato=$resolucion."-MPC-GGTU/GTT";
      }
      else if($dato=="FRS")
      {
        $dato=$fecha_resolucion;
      }
      else if($dato=="IFI")
      {
        $dato=$ifi;
      }
      else if($dato=="FIFI")
      {
        $dato=$fecha_ifi;
      }
      else if($dato=="INFRAC")
      {
        $dato= $cod_infraccion;
      }
      else if($dato=="FPAP")
      {
        $dato= $fecha_papeleta;
      }
      else if($dato=="PORC")
      {
        $dato=$porcentaje;
      }
     return $dato;
    }  


    public function getInformeElevado($dato)
    {
         $resultado = DB::connection('sqlsrv_api')->select(
            "exec [dbo].[SP_VER_NULIDAD_INFORME_DESDE_RESOLUCION] '$dato'" );

       return $resultado[0]->Dato;

    }  
    public function referencia_nulidad()
    {
      // return $this->belongsTo(NulidadReferencia::class,'numero_emision','numero_emision_ref')->where('int_eliminar','<>',0);

       return $this->belongsTo(NulidadReferencia::class,'numero_emision','numero_emision_ref');
    }


}


