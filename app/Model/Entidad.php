<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class Entidad extends Model
{    
    protected $table = 'entidades';
    
    protected $primaryKey = 'entidad__id';
    
    public function getId(){
        return $this->entidad__id;
    }
    
    public static function searchById($id){
        return Entidad
                    ::with(['CuentaCorriente'])
                    ->where('entidad__id', $id)
                    ->first();
    }
    
    public static function searchByData($data){
        /**
         * $data->nombreapellido
         */
        $query =
        Entidad::with(['CuentaCorriente']);
        
        $query = $query->where(function ($query) use ($data){
            $first = true;
            foreach($data->nombreapellido as $aux){
                $query->where('entidad__nombre', 'like', '%'.$aux.'%')->orWhere('entidad__apellido', 'like', '%'.$aux.'%');
            }
        });
        
        return $query->get();    
    }
    
    public function CuentaCorriente(){
        return $this->hasOne('App\Model\CuentaCorriente', 'entidad__id', 'entidad__id');
    }
}