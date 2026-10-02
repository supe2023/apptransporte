<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Detalle extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'detalle';   
    
    protected $primaryKey = 'id';    

    public $timestamps = false;
    
    const ID_IVTPARTEEXTERIOR=1;
    const ID_IVTPARTEINTERIOR=2;
    const ID_IVTPARTEMOTOR=3;
    const ID_ESTADOFRACCIONAMIENTO=4;
    const ID_TIPOPERSONAFRACCIONAMIENTO=5;
    
    //estados fraccionamiento
    const ID_FRACCIONAMIENTO_REGISTRADO = 44;
    const ID_FRACCIONAMIENTO_PARA_EVALULAR = 45;
    const ID_FRACCIONAMIENTO_PERDIDA = 46;
    const ID_FRACCIONAMIENTO_APROBADO = 47;
    const ID_FRACCIONAMIENTO_DESAPROBADO = 51;

    //tipo solicitante
    const ID_PROPIETARIO = 48;
    const ID_INFRACTOR = 49;
    const ID_TERCERO_LEGITIMADO = 50;

    public function getDescripcionAttribute($valor)
    {
        return strtoupper($valor);
    }
}
