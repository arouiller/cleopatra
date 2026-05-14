<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class Parametro extends Model
{    
    protected $table = 'parametros';
    
    protected $primaryKey = 'variable';
    public $incrementing = false;
    public $keyType = 'string';
    public $timestamps  = false;
    
    public static function searchByData($data=null){
        return Parametro::all();
    }

    public static function searchById($id){
        return Parametro::where('variable', $id)->first();
    }
    
    public function modificar($data){
        /**
         * $data->tipo
         * $data->valor_integer
         * $data->valor_number
         * $data->valor_string
         */
        if(property_exists($data, 'tipo')){
            $this->tipo = $data->tipo;
        }
        
        if(property_exists($data, 'valor_integer')){
            $this->valor_integer = $data->valor_integer;
        }
        
        if(property_exists($data, 'valor_number')){
            $this->valor_number = $data->valor_number;
        }
        
        if(property_exists($data, 'valor_string')){
            $this->valor_string = $data->valor_string;
        }
        $this->save();
        return $this;
    }
    
    public function getValor(){
        $valor = null;
        switch (strtoupper($this->tipo)) {
            case 'INTEGER':
                $valor = $this->valor_integer;
                break;
            case 'STRING':
                $valor = $this->valor_string;
                break;
            case 'NUMBER':
                $valor = $this->valor_number;
                break;
        }
        return $valor;
        
    }
}