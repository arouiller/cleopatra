<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class Articulo extends Model
{    
    protected $table = 'articulos';
    
    protected $primaryKey = 'articulo__id';
    
    protected $guarded = [];
    
    protected static function getTipoArticulo(){
        return 1;
    }
    
    public static function searchById($id){
        $aux = Articulo
        ::where('categoria_articulo__id', Articulo::getTipoArticulo())
        ->where('articulo__id', $id)
        ->with(['Precio', 'Existencia', 'Catalogo', 'Marca'])
        ->first();
        return $aux;
    }
    
    public static function searchByCodigo($codigo, $esPadre=FALSE){
        $aux = Articulo
        ::where('categoria_articulo__id', Articulo::getTipoArticulo())
        ->where('articulo__codigo', $codigo);
        if(!$esPadre){
            $aux = $aux->where('es_padre', 'NO'); 
        }
        $aux = $aux->with(['Precio', 'Existencia', 'Catalogo', 'Marca']);
        $aux = $aux->first();
        return $aux;
    }
    
    public static function searchByData($data, $like = true){
        $aux = Articulo
        ::where('categoria_articulo__id', Articulo::getTipoArticulo());
        if(property_exists($data, 'nombre')){
            if($like){
                /*$aux = $aux->where('articulo__nombre', 'like', '%'.$data->nombre.'%');*/               
                
                $aux = $aux->where(function ($query) use ($data){
                    $first = true;
                    foreach($data->nombre as $nombre){
                        $query->where('articulo__nombre', 'like', '%'.$nombre.'%');
                    }
                });
            }else{
                $aux = $aux->where('articulo__nombre', '=', $data->nombre);
            }
        }
        if(property_exists($data, 'codigo')){
            if($like){
                $aux = $aux->where('articulo__codigo', 'like', '%'.$data->codigo.'%');
            }else{
                $aux = $aux->where('articulo__codigo', '=', $data->codigo);
            }
            
        }
        if(property_exists($data, 'catalogo_id')){
            $aux = $aux->where('catalogo__id', $data->catalogo_id);
        }
        
        if(property_exists($data, 'marca_id')){
            $aux = $aux->where('marca__id', $data->marca_id);
        }
        
        if(property_exists($data, 'afectastock') && $data->afectastock == 'YES'){
            $aux = $aux->where('articulo__controlarstock', 'YES');
        }
        
        if(property_exists($data, 'preciodolar') && $data->preciodolar == 'YES'){
            $aux = $aux->where('articulo__preciodolar', 'YES');
        }
        
        if(property_exists($data, 'preciodolar') && $data->preciodolar == 'NO'){
            $aux = $aux->where('articulo__preciodolar', 'NO');
        }
        
        /*$aux = $aux->where('es_padre', 'NO');*/
        
        $aux =  $aux->with(['Precio', 'Existencia', 'Catalogo', 'Marca']);
        return $aux->get();
    }
    
    public function admiteRetiroDeStock(){
        return $this->articulo__controlarstock == 'YES';
    }
    
    public function precioEnDolares(){
        return $this->articulo__preciodolar == 'YES';
    }
    
    public function getChilds(){
        $articulos = Articulo::where('articulo_padre__id', $this->articulo__id)->get();
        return $articulos;
    }
    
    public function getFamily(){
        $articulos = $this->getChilds();
        $articulos[] = $this;
        return $articulos;
    }
    
    public function tienePadre(){
        return  !is_null($this->articulo_padre__id);
    }
    
    public function esPadre(){
        return $this->es_padre  == 'YES';
    }
    
    public function updateChilds(){
        $articulos = Articulo::where('articulo_padre__id', $this->articulo__id)->get();
        foreach($articulos as $articulo){
            $articulo->articulo__nombre = $this->articulo__nombre;
            $articulo->save();
        }
    }
    
    public function modificar($data){
        /**
         * $data->controlarstock: YES para realizar el control de stock; NO: para que el control no se realice
         * $data->fraccionado: YES si el articulo admite ser vendido en forma fraccionada, NO si solo admite venta entera
         * $data->preciodolar: YES si el articulo registra su precio en dolares
         * $data->codigo: El codigo del articulo
         * $data->nombre: El nombre del articulo
         * $data->catalogo: El catalogo al que se asocia el articulo
         * $data->atributos: Los atributos del producto
         */
        
        if(property_exists($data, 'codigo')){
            if($this->articulo__codigo != $data->codigo){
                $filter = new \stdClass();
                $filter->codigo = $data->codigo;
                $articulos = Articulo::searchByData($filter, false);
                if(count($articulos) > 0){
                    throw new \Exception ('El codigo indicado esta asignado a otro articulo, pruebe con un codigo diferente');
                }else{
                    $this->articulo__codigo = $data->codigo;
                }
            }
        }
        
        if(property_exists($data, 'nombre')){
            $this->articulo__nombre = $data->nombre;
        }
        
        if(property_exists($data, 'controlarstock')){
            if($data->controlarstock != 'YES'){
                $data->controlarstock = 'NO';
            }
            $this->articulo__controlarstock = $data->controlarstock;
        }
        
        if(property_exists($data, 'fraccionado')){
            if($data->fraccionado != 'YES'){
                $data->fraccionado = 'NO';
            }
            $this->articulo__fraccionado = $data->fraccionado;
        }
        
        if(property_exists($data, 'preciodolar')){
            if($data->preciodolar != 'YES'){
                $data->preciodolar = 'NO';
            }
            $this->articulo__preciodolar = $data->preciodolar;
        }
        
        if(property_exists($data, 'catalogo')){
            $this->catalogo__id = $data->catalogo->catalogo__id;
        }
        
        if(property_exists($data, 'marca')){
            $this->marca__id = $data->marca->marca__id;
        }
        
        $this->save();
        $this->setPadre($data);
        
        $this->clearAtributos();
        $this->setAtributos();
        
        $articulo = Articulo::searchById($this->articulo__id);
        return $articulo;
    }
    
    public function setAtributo($atributo, $valor){
        $atributovalorarticulo = ArticuloValorAtributo::searchByArticuloAtributo($this, $atributo, true);
        $atributovalorarticulo->setValor($valor);
        return $atributovalorarticulo;
    }
    
    public function getParent(){
        if(!$this->articulo_padre__id){
            return null;
        }else{
            return Articulo::searchById($this->articulo_padre__id);
        }
    }
    
    protected static function getOrCreateParent($data){
        /**
         * $data->codigo: El codigo del articulo
         * $data->nombre: El nombre del articulo
         * $data->marca: La marca a la que se asocia el articulo
         */
        $parent = Articulo::searchByCodigo($data->codigo, TRUE);
        if(!$parent){
            $parent = new Articulo();
            $parent->es_padre = 'YES';
            $parent->articulo__codigo = $data->codigo;
            
            $parent->articulo__controlarstock = 'NO';
            $parent->articulo__fraccionado = 'NO';

            $catalogo = Catalogo::getDefault();
            $parent->catalogo__id = $catalogo->catalogo__id;
            
            $parent->categoria_articulo__id = Articulo::getTipoArticulo();
            
            if(!$data->marca){
                $data->marca = Marca::getDefault();
            }
            $parent->marca__id = $data->marca->marca__id;
        }
        $parent->es_padre = 'YES';
        $parent->articulo__nombre = $data->nombre;
        $parent->save();
        $parent->updateChilds();
        
        return $parent;
    }
    
    public static function registrar($data){
        
        /**
        * $data->controlarstock: YES para realizar el control de stock; NO: para que el control no se realice
        * $data->fraccionado: YES si el articulo admite ser vendido en forma fraccionada, NO si solo admite venta entera
        * $data->codigo: El codigo del articulo
        * $data->nombre: El nombre del articulo
        * $data->catalogo: El catalogo al que se asocia el articulo
        * $data->marca: La marca a la que se asocia el articulo
        */
        
        $aux = Articulo::where('articulo__codigo', $data->codigo)->first();
        if($aux){
            throw new \Exception("Ya existe un articulo con el codigo " . $data->codigo);
        }
        
        if(!property_exists($data, 'controlarstock')){
            $data->controlarstock = 'NO';
        }
        
        if(!property_exists($data, 'fraccionado')){
            $data->fraccionado = 'NO';
        }
        
        if(!property_exists($data, 'preciodolar')){
            $data->preciodolar = 'NO';
        }
        
        $aux = new Articulo();
        $aux->articulo__codigo = $data->codigo;
        $aux->articulo__nombre = $data->nombre;
        $aux->articulo__preciodolar = $data->preciodolar;
        $aux->articulo__controlarstock = $data->controlarstock;
        $aux->articulo__fraccionado = $data->fraccionado;
        $aux->categoria_articulo__id = Articulo::getTipoArticulo();
        
        if(!property_exists($data, 'catalogo')){
            $data->catalogo = Catalogo::getDefault();
        }
        $aux->catalogo__id = $data->catalogo->catalogo__id;
        
        if(!property_exists($data, 'marca')){
            $data->marca = Marca::getDefault();
        }
        $aux->marca__id = $data->marca->marca__id;
        
        $aux->save();
        $aux->setAtributos();
        $aux->setPadre($data);
        
        $articulo = Articulo::searchById($aux->articulo__id);
        return $articulo;
    }
    
    protected function setPadre($data){
        $codigoPadre = $this->getCodigoPadre();
        if($codigoPadre){
            $newData = $data;
            $newData->codigo = $codigoPadre;
            $padre = Articulo::getOrCreateParent($newData);
            $this->articulo_padre__id = $padre->articulo__id;
            $this->articulo__nombre = $padre->articulo__nombre;
            $this->save();
        }
    }
    
    protected function getCodigoPadre(){
        $codigoPadre =  null;
        
        $marca = Marca::searchById($this->marca__id);
        if ($marca->usaExpresionRegularCodigo()){
            $regex = $marca->getExpresionRegularCodigo();
            $aux = preg_match_all($regex, $this->articulo__codigo, $coincidencias);
            if(array_key_exists('CODIGO', $coincidencias) && count($coincidencias['CODIGO']) > 0){
                $codigoPadre = $coincidencias['CODIGO'][0];
            }
        }
        
        return $codigoPadre;
    }
    
    protected function clearAtributos(){
        ArticuloValorAtributo::clearAtributosArticulo($this);
    }
    
    protected function setAtributos(){
        $marca = Marca::searchById($this->marca__id);
        
        if ($marca->usaExpresionRegularCodigo()){
            
            $regex = $marca->getExpresionRegularCodigo();
            
            preg_match_all($regex, $this->articulo__codigo, $coincidencias);
            
            foreach($coincidencias as  $key=>$coincidencia){
                if(!is_numeric($key) && count($coincidencia)>0){
                    $atributo = Atributo::searchByNombre($key);
                    if($atributo){
                        $valor = $atributo->getValor($coincidencia);
                        $this->setAtributo($atributo, $valor);
                    }
                }
            }
        }
    }
    
    public static function getAtributosValores($marca, $codigo){
        $atributos = [];
        if ($marca->usaExpresionRegularCodigo()){
            $regex = $marca->getExpresionRegularCodigo();
            
            preg_match_all($regex, $codigo, $coincidencias);
            
            foreach($coincidencias as  $key=>$coincidencia){
                if(!is_numeric($key)){
                    $x = new \stdClass();
                    $x->atributo = Atributo::searchByNombre($key);
                    $x->valor = $x->atributo->getValor($coincidencia);
                    
                    $atributos[] = $x;
                }
            }
        }
        return $atributos;
    }
    
    public function Precio(){
        return $this->hasMany('App\Model\PrecioArticulo', 'articulo__id', 'articulo__id');
    }
    
    public function Existencia(){
        return $this->hasMany('App\Model\ExistenciaEnStock', 'articulo__id', 'articulo__id');
    }
    
    public function Catalogo(){
        return $this->hasOne('App\Model\Catalogo', 'catalogo__id', 'catalogo__id');
    }
    
    public function Marca(){
        return $this->hasOne('App\Model\Marca', 'marca__id', 'marca__id');
    }

}