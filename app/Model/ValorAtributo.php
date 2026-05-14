<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class ValorAtributo extends Model
{    
    protected $table = 'atributos_valores';
    
    protected $primaryKey = 'atributo_valor__id';
    
    public static function getValorAtributo($atributo, $codigo){
        return ValorAtributo::where('atributo__id', $atributo->atributo__id)->where('atributo_valor__codigo', $codigo)->first();
    }
    
    public static function crearValor($atributo, $codigo, $nombre){
        $aux = new ValorAtributo();
        $aux->atributo_valor__coigo = $codigo;
        $aux->atributo_valor__nombre = $nombre;
        $aux->atributo__id = $atributo->atributo__id;
        $aux->save();
        return $aux;
    }
    
}