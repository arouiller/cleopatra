<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\PrecioArticulo;

class ListaDePrecio extends Model
{    
    protected $table = 'listas_de_precios';
    
    protected $primaryKey = 'lista_de_precio__id';
    
    public static function cambioPrecioDolar($valorDolar){
        $aux = new \stdClass();
        $aux->preciodolar = 'YES';
        $articulos = Articulo::searchByData($aux)->pluck('articulo__id')->toArray();
        PrecioArticulo::whereIn('articulo__id', $articulos)->update(
            array(
                'precio__precio' => DB::raw( 'precio__dolar * '.$valorDolar )
            )
        );
        
        PrecioArticulo::whereNotIn('articulo__id', $articulos)->update(
            array(
                'precio__dolar' => DB::raw( 'precio__precio / '.$valorDolar )
            )
         );
    }
    
    public static function searchById($id){
        return ListaDePrecio::where('lista_de_precio__id', $id)->first();
    }
    
    public static function searchByData($data = null){
        if(!$data){
            $data = new \stdClass();
        }
        if(property_exists($data, 'nombre')){
            return ListaDePrecio::where('lista_de_precio__nombre', $data->nombre)->get();
        }
        return ListaDePrecio::get();
    }
    
    public static function registrar($data){
        
        /**
         * $data->nombre: El nombre de la lista de precios
         */
        
        $aux = ListaDePrecio::searchByData($data)->first();
        if($aux){
            throw new \Exception("Ya existe una lista con el nombre " . $data->nombre);
        }

        $aux = new ListaDePrecio();
        $aux->lista_de_precio__nombre = $data->nombre;
        $aux->por_defecto = $data->por_defecto;
        $aux->tipo = $data->tipo;
        
        $aux->save();
        
        $lista = ListaDePrecio::searchById($aux->lista_de_precio__id);
        return $lista;
    }
    
    
    public function modificar($data){
        /**
         * $data->nombre: El nombre de la lista de precios
         */
        
        $this->lista_de_precio__nombre = $data->nombre;

        $this->save();
        
        $lista = ListaDePrecio::searchById($this->lista_de_precio__id);
        return $lista;
    }
    
    public function cambiarPrecioArticulo($articulo, $precio){
        $articulos = [];
        if($articulo->esPadre()){
            $articulos = $articulo->getFamily();
        }elseif (!$articulo->tienePadre()){
            $articulos[] = $articulo;
        }else{
            $padre = $xarticulo->getParent();
            $articulos = $padre->getFamily();
        }
        
        
        $precios = [];
        foreach($articulos as $articulo){
            $precioArticulo = $this->getPrecioArticulo($articulo);
            if(!$precioArticulo){
                $precioArticulo = $this->createPrecioArticulo($articulo);
            }
            if($articulo->precioEnDolares()){
                $precioArticulo->precio__dolar = $precio ;
                $precioArticulo->precio__precio = $precio * Cleopatra::getCotizacionDolar();
            }else{
                $precioArticulo->precio__dolar = $precio / Cleopatra::getCotizacionDolar();
                $precioArticulo->precio__precio = $precio;
            }
            
            $precioArticulo->save();
            $precios[] = $precioArticulo;
        }
        return $precios;
    }
    
    protected function createPrecioArticulo($articulo){
        $aux = new PrecioArticulo();
        $aux->lista_de_precio__id = $this->lista_de_precio__id;
        $aux->articulo__id = $articulo->articulo__id;
        return $aux;
    }
    
    public function getPrecioArticulo($articulo){
        return
        PrecioArticulo::
        where('articulo__id', $articulo->articulo__id)
        ->where('lista_de_precio__id', $this->lista_de_precio__id)
        ->with(['Articulo'])
        ->first();
    }
}