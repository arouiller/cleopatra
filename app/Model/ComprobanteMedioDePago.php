<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\MedioDePago;

class ComprobanteMedioDePago extends Model
{    
    protected $table = 'medios_de_pago_comprobantes';
    
    protected $primaryKey = 'medios_de_pago_comprobantes__id';
    
    public function MedioDePago(){
        return $this->hasOne('App\Model\MedioDePago', 'medio_de_pago__id', 'medio_de_pago__id');
    }
}