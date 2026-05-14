<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class ExistenciaEnStock extends Model
{    
    protected $table = 'existencias';
    
    protected $primaryKey = 'existencia__id';
    
    public static function getExistencia($deposito, $articulo){
        $aux = ExistenciaEnStock
                    ::where('deposito__id', $deposito->deposito__id)
                    ->where('articulo__id', $articulo->articulo__id)
                    ->first();
        if(!$aux){
            $aux = new ExistenciaEnStock();
            $aux->deposito__id = $deposito->deposito__id;
            $aux->articulo__id = $articulo->articulo__id;
            $aux->existencia__cantidad = 0;
            $aux->save();
        }
        
        return $aux;
    }
    
    protected function admiteAjusteStock(){
        return $this->Articulo->admiteRetiroDeStock();
    }
    
    public function establecer($cantidad){
        if($this->admiteAjusteStock()){
            $this->existencia__cantidad = $cantidad;
            $this->save();
        }
        return  $this;
    }
    
    public function recibir($cantidad){
        if($this->admiteAjusteStock()){
            $this->existencia__cantidad = $this->existencia__cantidad + $cantidad;
            $this->save();
        }
        return  $this;
    }
    
    public function retirar($cantidad){
        if($this->admiteAjusteStock()){
            $this->existencia__cantidad = $this->existencia__cantidad - $cantidad;
            $this->save();
        }
        return $this;
    }
    
    public function Articulo(){
        return $this->hasOne('App\Model\Articulo', 'articulo__id', 'articulo__id');
    }
}