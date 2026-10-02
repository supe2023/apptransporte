<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DepositoInternamiento extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'deposito_internamiento';   
    
    protected $primaryKey = 'iteminternado';    

    public $timestamps = false;

    public $casts = [
        'tipovehiculo' => 'string'
    ];

    protected $appends = ['total_imagenes'];
   
    public function getFechainternadoAttribute($valor){
        return ($valor)?Carbon::parse($valor)->format('d-m-Y'):$valor;
    }

    public function getHorainternadoAttribute($valor){
        return ($valor)?Carbon::parse($valor)->format('H:i'):$valor;
    }

    public function getIndGasolineroAttribute($valor){
        return ($valor=='S')?true:false;
    }

    public function getIndPetroleroAttribute($valor){
        return ($valor=='S')?true:false;
    }

    public function getIndGasAttribute($valor){
        return ($valor=='S')?true:false;
    }

    public function getIndParticularAttribute($valor){
        return ($valor=='S')?true:false;
    }

    public function getIndServicioPublicoAttribute($valor){
        return ($valor=='S')?true:false;
    }

    public function deposito_papeleta()
    {
        return $this->belongsTo(DepositoPapeleta::class,'id_deposito','id_deposito')->where('int_eliminar',1);
    }

    public function tipo_vehiculo()
    {
        return $this->belongsTo(Parametro::class,'tipovehiculo','itemgrupo')->where('grupodatos','TIPOVE');
    } 

    public function motivo_ingreso()
    {
        return $this->belongsTo(Parametro::class,'motivoingreso','itemgrupo')->where('grupodatos','TIPEMB');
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

    public function inventario()
    {
        return $this->hasMany(DepositoInternamientoInventario::class,'iteminternado','iteminternado')->isActive();
    }

    public static function obtenerIventario($iteminternado,$inventario_id)
    {
        $model = DepositoInternamientoInventario::isActive()->where([
            ['iteminternado',$iteminternado],
            ['inventario_id',$inventario_id]            
        ])->first();

        return $model;
    }

    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar',1);
    }
}
