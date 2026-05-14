<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class Catalogo extends Model
{    
    protected $table = 'catalogos';
    
    protected $primaryKey = 'catalogo__id';
    
    public static function searchById($id){
        return Catalogo::where('catalogo__id', $id)->first();
    }
    
    public static function getDefault(){
        return Catalogo::where('catalogo__id', 1)->first();
    }
    
    public static function searchByData($data){
        /**
         * $data->nombre
         */
        if(property_exists($data, 'nombre')){
            $aux = Catalogo
            ::where('catalogo__nombre', 'like', '%'.$data->nombre.'%')
            ->get();
        }else{
            $aux = Catalogo::all();
        }
        
        return $aux;
    }
    
    public static function registrar($data){
        /**
         * $data->nombre
         */
        $catalogos = Catalogo::searchByData($data);
        if($catalogos->count() > 0){
            throw new \Exception("El nombre del catalogo ya esta en uso");
        }
        
        $catalogo = new Catalogo();
        $catalogo->catalogo__nombre = $data->nombre;
        $catalogo->save();
        return $catalogo;
    }
    
    public function modificar($data){
        /**
         * $data->nombre
         */
        $procesar = true;
        $catalogos = Catalogo::searchByData($data);
        if($catalogos->count()>0){
            $catalogo = $catalogos->first();
            $procesar = $catalogo->catalogo__id == $this->catalogo__id;
        }
        if(!$procesar){
            throw new \Exception ("Ya existe un catalogo con ese nombre");
        }
        
        $this->catalogo__nombre = $data->nombre;
        $this->save();
        return $this;
    }
}