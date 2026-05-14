<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\ValorAtributo;

class Atributo extends Model
{    
    protected $table = 'atributos';
    
    protected $primaryKey = 'atributo__id';
    
    public static function searchById($id){
        return Atributo::where('atributo__id', $id)->first();
    }
    
    public static function searchByNombre($nombre){
        return Atributo::where('atributo__nombre', $nombre)->first();
    }
    
    public function getValor($codigo){
        $aux = ValorAtributo::getValorAtributo($this, $codigo);
        if(!$aux){
            $aux = ValorAtributo::crearValor($this, $codigo, $codigo);
        }
        return $aux;
    }
}