<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class TipoDeIVA extends Model
{    
    protected $table = 'tipos_de_iva';
    
    protected $primaryKey = 'tipo_de_iva__id';
    
    public static function searchById($id){
        return TipoDeIVA::where('tipo_de_iva__id', $id)->first();
    }
    
    public static function searchByData($data=null){
        return TipoDeIVA::all();
    }
}