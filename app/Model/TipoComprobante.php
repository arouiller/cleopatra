<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class TipoComprobante extends Model
{    
    protected $table = 'tipos_de_comprobantes';
    
    protected $primaryKey = 'tipo_de_comprobante__id';
    
    public static function getPorId($id){
        return TipoComprobante::where('tipo_de_comprobante__id', $id)->first();
    }
}