<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class FraccionamientoDetalle extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'fraccionamiento_detalle';   
    
    protected $primaryKey = 'id';    

    public $timestamps = false;
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function deposito_papeleta()
    {
        return $this->belongsTo(DepositoPapeleta::class,'id_deposito','id_deposito');
    }

    public static function detalle($id_fraccionamiento,$id_deposito)
    {        
        return FraccionamientoDetalle::isActive()
        ->where([
            ['id_fraccionamiento',$id_fraccionamiento],
            ['id_deposito',$id_deposito],
        ])->get();
    }

    public static function detalleTotales($id_fraccionamiento,$id_deposito)
    {        
        return FraccionamientoDetalle::isActive()
        ->select('monto')
        ->where([
            ['id_fraccionamiento',$id_fraccionamiento],
            ['id_deposito',$id_deposito],
        ])->get();               
    }

    public function getFecVencimientoFormateadoAttribute()
    {
        return Carbon::parse($this->fec_vencimiento)->format('d/m/Y');
    }

    // public function getFecVencimientoAttribute($value)
    // {
    //     return Carbon::parse($value)->format('Y-d-m');
    // }

    // public function setFecVencimientoAttributte($value)
    // {
    //     $this->attributes['fec_vencimiento'] = $value; //Carbon::parse($value)->format('Y-m-d');
    // }
}

