<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\ValorAtributo;

class ArticuloValorAtributo extends Model
{    
    protected $table = 'articulos_atributos_valores';
    
    protected $primaryKey = 'articulo_atributo_valor__id';
    
    public static function searchByArticuloAtributo($articulo, $atributo, $create = false){
        $aux = ArticuloValorAtributo
                    ::where('atributo__id', $atributo->atributo__id)
                    ->where('articulo__id', $articulo->articulo__id)
                    ->first();
        
        if(!$aux && $create){
            $aux = new ArticuloValorAtributo();
            $aux->atributo__id = $atributo->atributo__id;
            $aux->articulo__id = $articulo->articulo__id;
        }
        
        return $aux;
    }
    
    public static function clearAtributosArticulo($articulo){
        $valores = ArticuloValorAtributo
        ::where('articulo__id', $articulo->articulo__id)
        ->get();
        foreach($valores as $valor){
            $valor->delete();
            $valor->save();
        }
    }
    
    public function setValor($valor){
        $this->atributo_valor__id = $valor->atributo_valor__id;
        $this->save();
    }
    
    public static function searchByNombre($nombre){
        return Atributo::where('atributo__nombre', $nombre)->first();
    }
    
    public function getValor($codigo){
        return ValorAtributo::getValorAtributo($this, $codigo);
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