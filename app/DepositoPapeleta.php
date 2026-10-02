<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DepositoPapeleta extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'DEPOSITO_Papeleta';   
    
    protected $primaryKey = 'id_deposito';    

    public $timestamps = false; 
    
    protected $appends = ['total_monto','total_monto_sin_formato','total_imagenes','estado_ok'];

    public function getFechaingresoAttribute($valor){
        return Carbon::parse($valor)->format('d-m-Y');
    }

    public function getFechaliberadoAttribute($valor){
        return ($valor)?Carbon::parse($valor)->format('d-m-Y'):$valor;
    }

    public function getFechapagotupaAttribute($valor){
        return ($valor)?Carbon::parse($valor)->format('d-m-Y'):$valor;
    }

    public function getTotalMontoAttribute() 
    {  
        return number_format(round($this->insoluto+$this->orden_liberacion()->isActive()->haveMonto()->sum('monto'),2),2);  
    }

    public function getTotalMontoSinFormatoAttribute() 
    {  
        return $this->insoluto+$this->orden_liberacion()->isActive()->haveMonto()->sum('monto');  
    }

    public function getTotalImagenesAttribute()
    {                       
        $count_by_depo = 0;
        $count_by_intem = DepositoImagen::isActive()
        ->where('iteminternado',$this->iteminternado)        
        ->count();        
        if($this->id_deposito!=null){
            $count_by_depo = DepositoImagen::isActive()
            ->where('id_deposito',$this->id_deposito)        
            ->count();
        }
        
        return $count_by_intem+$count_by_depo;
    }

    public function getEstadoOkAttribute(){

        $estado = null;

        if($this->Estado=='CANCELADO'){
            $estado = 'LIBERADO';
        }

        if($this->Estado=='PENDIENTE' || $this->Estado=='INTERNADO'){
            $estado = 'INTERNADO';
        }

        return $estado;
    }

    public function tipo_vehiculo()
    {
        return $this->belongsTo(Parametro::class,'tipovehiculo','itemgrupo')->where('grupodatos','TIPOVE');
    } 

    public function orden_liberacion()
    {
        return $this->hasMany(OrdenLiberacion::class,'id_deposito','id_deposito');
    }

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function lista_papeleta(){
        return $this->hasOne(DepositoListaPapeleta::class,'id_deposito','id_deposito');
    }

    public function deposito_internamiento()
    {
        return $this->belongsTo(DepositoInternamiento::class,'iteminternado','iteminternado');
    }    

    public function getFraccionamientoCategoriaAttribute()
    {                               
        $fraccionamientoCategorias = FraccionamientoCategoria::isActive()
        ->orderBy('uit_monto','DESC')
        ->get();    
            
        $valor = 0;        

        foreach($fraccionamientoCategorias as $value){                    

            if($this->total_monto_sin_formato<$value->uit_monto){                
                $valor = $value;
            }else{
                return $value;
            }           
        }
        
        return $valor;
    }

    public function getFraccionamientoCuotasAttribute(){

        $cuotas = [];        

        $cuota = $this->total_monto_sin_formato/$this->fraccionamiento_categoria->cant_cuotas;        

        for($i = 1; $i<=$this->fraccionamiento_categoria->cant_cuotas;$i++){
            array_push($cuotas,$cuota);
        }
        
        return $cuotas;
    }

    public function getCuotas($cant_cuotas){

        $cuotas = [];        

        $cuota = $this->total_monto_sin_formato/$cant_cuotas;

        for($i = 1; $i<=$cant_cuotas;$i++){
            array_push($cuotas,round($cuota,2));
        }
        
        return $cuotas;
    }   

}
