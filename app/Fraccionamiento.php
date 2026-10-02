<?php

namespace App;

use App\Traits\GlobalTrait;
use App\Models\SERVCTCCALLAO4\PapeletaEstadoView;
use App\Models\SERVCTCCALLAO4\SistemaFraccionamiento;
use App\Models\SERVCTCCALLAO4\SistemaPapeleta;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Fraccionamiento extends Model
{
    use GlobalTrait;
    protected $connection = 'sqlsrv_api';

    protected $table = 'fraccionamiento';   
    
    protected $primaryKey = 'id';    

    public $timestamps = false;

    public $appends = ['fecha_formateado','papeleta_estado','detalle_pago'];
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function fraccionamiento_detalle()
    {
        return $this->hasMany(FraccionamientoDetalle::class,'id_fraccionamiento','id');
    } 

    public function fraccionamiento_file()
    {
        return $this->hasMany(FraccionamientoFile::class,'id_fraccionamiento','id');
    } 
    
    public function estado()
    {
        return $this->belongsTo(Detalle::class,'estado_id','id');
    }

    public function tipo_persona(){
        return $this->belongsTo(Detalle::class,'tipo_persona_id','id');
    }

    public function getPapeletaEstadoAttribute()
    {
        return PapeletaEstadoView::find($this->id_papeleta);        
    }   

    public function getDetallePagoAttribute()
    {
        if($this->id_fraccionamiento){
            $sistema_fraccionamiento  = SistemaFraccionamiento::find($this->id_fraccionamiento);
            $cuotas_total = $sistema_fraccionamiento->sistema_fraccionamiento_cuota->count();
            $cuotas_pagadas = $sistema_fraccionamiento->sistema_fraccionamiento_cuota()->where('EST_PROCESO','002')->count();   
            $monto_total = $sistema_fraccionamiento->sistema_fraccionamiento_cuota->sum('MON_TOTAL');
            $monto_total  = number_format($monto_total,2);    
            $monto_pagadas = $sistema_fraccionamiento->sistema_fraccionamiento_cuota()->where('EST_PROCESO','002')->sum('MON_TOTAL'); 
            return ['cuotas_total'=>$cuotas_total,'cuotas_pagadas'=>$cuotas_pagadas,'monto_total'=>$monto_total,'monto_pagadas'=>$monto_pagadas];
        }       

        return null;
    }

    public function getSolicitanteAttribute($valor)
    {
        return mb_strtoupper($valor,'UTF-8');
    }

    public function getCorreoAttribute($valor)
    {
        return mb_strtoupper($valor,'UTF-8');
    }

    public function getDireccionAttribute($valor)
    {
        return mb_strtoupper($valor,'UTF-8');
    }

    public function setSolicitanteAttribute($valor)
    {
        $this->attributes['solicitante'] = mb_strtolower($valor,'UTF-8');
    }

    public function setDireccionAttribute($valor)
    {
        $this->attributes['direccion'] = mb_strtolower($valor,'UTF-8');
    }

    public function getFechaPapeletaFormateadoAttribute()
    {
        return Carbon::parse($this->fecha_papeleta)->format('d/m/Y');
    }

    public function getFechaFormateadoAttribute()
    {
        return Carbon::parse($this->fecha)->format('d/m/Y');
    }   
}
