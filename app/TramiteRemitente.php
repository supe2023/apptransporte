<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TramiteRemitente extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_remitente';   
    
    protected $primaryKey = 'numero';

    public $keyType = 'string';    

    public $incrementing = false;

    public $timestamps = false;

    public $appends = ['full_name'];

    //SET

    public function setNombreAttribute($valor)
    {
        $this->attributes['nombre'] = trim(mb_strtoupper($valor,'UTF-8'));
    }

    public function setApellidoPaternoAttribute($valor)
    {
        $this->attributes['apellido_paterno'] = trim(mb_strtoupper($valor,'UTF-8'));
    }

    public function setApellidoMaternoAttribute($valor)
    {
        $this->attributes['apellido_materno'] = trim(mb_strtoupper($valor,'UTF-8'));
    }

    public function setRazonSocialAttribute($valor)
    {
        $this->attributes['razon_social'] = trim(mb_strtoupper($valor,'UTF-8'));
    }

    public function setDireccionAttribute($valor)
    {
        $this->attributes['direccion'] = trim(mb_strtoupper($valor,'UTF-8'));
    }

    //GET

    public function getFullNameAttribute(){

        if($this->tipo_documento_id=='03'){
            return $this->nombre.' '.$this->apellido_paterno.' '.$this->apellido_materno;
        }else{
            return $this->razon_social;
        }
    }
}
