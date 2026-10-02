<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DepositoListaPapeleta extends Model
{
    protected $connection = 'sqlsrv_api';

    protected $table = 'DEPOSITO_listapapeletas';   
    
    protected $primaryKey = 'id_deposito';    

    public $timestamps = false;        
}
