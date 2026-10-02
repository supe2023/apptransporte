<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TramiteArchivo extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'tramite_archivo';
    
    protected $primaryKey = 'id';

    public $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    public $appends = ['url'];

    public function scopeIsActive($query){

        return $query->where('int_eliminar','=',1);
    }

    public function getUrlAttribute(){

        return Storage::disk('tramite')->url($this->numero_emision.'/'.$this->file);                
    }
}
