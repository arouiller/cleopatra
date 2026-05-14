<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

/*EXPRESION REGULAR LAULA '/(?<CODIGO>.*)%(?<COLOR>.{2})(?<TALLE>.*)/';*/

class Marca extends Model
{    
    protected $table = 'marcas';
    
    protected $primaryKey = 'marca__id';
    
    public static function searchById($id){
        return Marca::where('marca__id', $id)->first();
    }
    
    public static function getDefault(){
        return Marca::where('marca__id', 2)->first();
    }
    
    public static function searchByData($data){
        /**
         * $data->nombre
         */
        if(property_exists($data, 'nombre')){
            $aux = Marca
            ::where('marca__nombre', 'like', '%'.$data->nombre.'%')
            ->get();
        }else{
            $aux = Marca::all();
        }
        
        return $aux;
    }
    
    public static function registrar($data){
        /**
         * $data->nombre
         */
        $marcas = Marca::searchByData($data);
        if($marcas->count() > 0){
            throw new \Exception("El nombre del catalogo ya esta en uso");
        }
        
        $marca = new Marca();
        $marca->marca__nombre = $data->nombre;
        $marca->save();
        return $marca;
    }
    
    public function usaExpresionRegularCodigo(){
        return $this->usa_expresion_regular_codigo == 'SI';
    }
    
    public function getExpresionRegularCodigo(){
        return $this->expresion_regular_codigo;
    }
    
    public function modificar($data){
        /**
         * $data->nombre
         */
        $procesar = true;
        $marcas = Marca::searchByData($data);
        if($marcas->count()>0){
            $marca = $marcas->first();
            $procesar = $marca->marca__id == $this->marca__id;
        }
        if(!$procesar){
            throw new \Exception ("Ya existe una marca con ese nombre");
        }
        
        $this->marca__nombre = $data->nombre;
        $this->save();
        return $this;
    }
}