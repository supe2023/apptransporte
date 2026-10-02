<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use stdClass;

class TramiteRemito extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_remito';   
    
    protected $primaryKey = 'numero_emision';    

    public $keyType = 'string';    

    public $incrementing = false;    

    protected $casts = [
        'numero_emision' => 'string',
        'origen_id' => 'integer',
        'numero_dias_atencion'=>'integer'
    ];

    public $timestamps = false;

    public $appends = ['can','numero_doc_formateado','hora'];
    
    public function scopeIsActive($query)
    {
        return $query->where('int_eliminar','=',1);
    }

    public function empleado_emisor()
    {
        return $this->belongsTo(TramiteEmpleado::class,'empleado_emi_id','id')->isActive();
    }

    public function empleado_responsable()
    {
        return $this->belongsTo(TramiteEmpleado::class,'empleado_res_id','id')->isActive();
    }

    public function dependencia()
    {
        return $this->belongsTo(TramiteDependencia::class)->isActive();
    }

    public function estado()
    {
        return $this->belongsTo(TramiteEstado::class)->isActive()->where('tabla','REMITO');
    }

    public function destinos()
    {
        return $this->hasMany(TramiteDestino::class,'numero_emision','numero_emision')->isActive();
    }

    public function destino()
    {       
        return $this->hasOne(TramiteDestino::class,'numero_emision','numero_emision')->isActive();
    }

    public function tipo_documento()
    {
        return $this->belongsTo(TramiteTipoDocumento::class)->isActive();
    }

    public function referencia()
    {
        return $this->hasOne(TramiteReferencia::class,'numero_emision','numero_emision')->isActive();
    }

    public function referencias()
    {
        return $this->hasMany(TramiteReferencia::class,'numero_emision','numero_emision')->isActive();
    }

    public function referencias_adicionales()
    {
        return $this->hasMany(TramiteReferenciaAdicional::class,'numero_secuencia','numero_secuencia')->isActive()->where('tipo','T');
    }

    public function referencias_apelaciones()
    {
        return $this->hasMany(TramiteReferenciaAdicional::class,'numero_secuencia','numero_secuencia')->isActive()->where('tipo','A');
    }

    public function seguimientos()
    {
        return $this->hasMany(TramiteReferencia::class,'numero_emision_ref','numero_emision')->isActive();
    }

    public function remito_inicial()
    {
        return $this->hasOne(TramiteRemito::class,'numero_secuencia','numero_secuencia')->isActive()->orderBy('numero_emision','ASC');
    }

    public function expediente()
    {
        return $this->belongsTo(TramiteExpediente::class,'numero_secuencia','numero_secuencia')->isActive();
    }

    public function remitente()
    {
        return $this->belongsTo(TramiteRemitente::class,'remitente_id','documento');
    }
    
    //GET
    public function getFechaFormateada($value){

        return $this->getFechaDayMonthTextYear($value);
    }   

    public function getFechaAttribute($value)
    {
        return Carbon::parse($value)->format('d-m-Y H:i:s');
    }

    public function getHoraAttribute($value)
    {
        return Carbon::parse($value)->format('H:i');
    }

    public function getNumeroDocAttribute($value)
    {
        if($value && is_numeric($value)){            
            return (int)$value;
        }        
        return $value;
    }

    public function getNumeroDocFormateadoAttribute()
    {
        if($this->grupo_documento_id==TramiteGrupoDocumento::ID_MP && $this->origen_id==TramiteOrigen::ID_EXTERNO ){            
            return $this->numero_doc;
        }else{
            return $this->numero_doc.'-'.$this->periodo.'-'.$this->sigla_doc;
        }                
    }
    
    public function getCanAttribute(){

        $acciones = new stdClass;
        
        $acciones->edit = false;              

        if($this->estado_id == TramiteEstado::ID_REMITO_ESTADO_PROYECTO  || $this->estado_id==TramiteEstado::ID_REMITO_ESTADO_EMITIDO){
            $acciones->edit = true;
        }      

        return $acciones;
    }   


    //SET

    public function setAsuntoAttribute($valor)
    {
        $this->attributes['asunto'] = trim(mb_strtoupper($valor,'UTF-8'));
    }

    public function setObservacionAttribute($valor)
    {
        $this->attributes['observacion'] = trim(mb_strtoupper($valor,'UTF-8'));
    }

    public function setReferenciaDescripcionAttribute($valor)
    {
        $this->attributes['referencia_descripcion'] = trim(mb_strtoupper($valor,'UTF-8'));
    }
}
