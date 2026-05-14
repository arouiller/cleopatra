<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;

class MovimientoDeCaja extends Model
{    
    protected $table = 'movimientos_de_caja';
    
    protected $primaryKey = 'movimiento_de_caja__id';
    
    public function Comprobante(){
        return $this->hasOne('App\Model\Comprobante', 'comprobante__id', 'comprobante__id');
    }

}