<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use DB;

class PuntoDeVenta extends Model
{
    protected $table = 'puntos_de_venta';
    
    protected $primaryKey = 'puntos_de_venta__id';
    
    public static function searchByData($data = null){
        /**
         * $data->local_id
         */
        $query = Local::with([]);
        if(!$data){
            $data = new \stdClass();
        }
        if(property_exists($data, 'local_id')){
            $query = $query->where('local__id', '=', $data->local_id);
        }
        
        return $query->get();
    }
    
}