<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

use App\Model\ExistenciaEnStock;
use App\Model\TipoMovimientoStock;
use App\Model\MovimientoDeStock;
use App\Model\Parametro;

class Deposito extends Model
{    
    protected $table = 'depositos';
    
    protected $primaryKey = 'deposito__id';
    
    public static function searchById($id){
        return Deposito::where('deposito__id', $id)->first();
    }
    
    public static function searchByData($data = null){
        if(!$data){
            $data = new \stdClass();
        }
        $query = Deposito::with([]);
        if(property_exists($data, 'nombre')){
            $query = $query->where('deposito__nombre', $data->nombre);
        }
        if(property_exists($data, 'local_id')){
            $localDeposito =
                LocalDeposito
                    ::where('local__id', $data->local_id)->get();
            $ids = [];
            foreach($localDeposito as $aux ){
                $ids[] = $aux->deposito__id;
            }
            
            $query = $query->whereIn('deposito__id', $ids);
        }
        
        $depositos = $query->get();
        foreach($depositos as $deposito){
            $localDeposito = LocalDeposito::where('deposito__id', $deposito->deposito__id)->first();
            $deposito->principal = $localDeposito->locales_depositos__defecto == 'YES';
        }
        
        return $depositos;
    }
    
    public function hacerPrincipal(){
        $este = LocalDeposito
            ::where('deposito__id', $this->deposito__id)->first();
        $local_id = $este->local__id;
        $localesDeposito =
                LocalDeposito
                    ::where('local__id', $local_id)->get();
        foreach($localesDeposito as $deposito){
            if($deposito->deposito__id == $this->deposito__id){
                $deposito->locales_depositos__defecto = 'YES';
            }else{
                $deposito->locales_depositos__defecto = 'NO';
            }
            $deposito->save();
        }
    }
    
    public static function registrar($data){
        /**
         * $data->nombre;
         * $data->local;
         */
        $aux = Deposito::where('deposito__nombre', $data->nombre)->first();
        if($aux){
            throw new \Exception("Ya existe un deposito con ese nombre");
        }
        
        $deposito = new Deposito();
        $deposito->deposito__nombre = $data->nombre;
        $deposito->save();
        $localDeposito = LocalDeposito::create($data->local, $deposito);
        
        if($data->principal){
            $deposito->hacerPrincipal();
        }
        
        return $deposito;
    }
    
    public function esPrincipal(){
        $deposito =
            LocalDeposito
                ::where('deposito__id', $this->deposito__id)->first();
        return $deposito->locales_depositos__defecto == 'YES';
    }
    
    public function modificar($data){
        /**
         * $data->nombre;
         */
       $aux = Deposito::searchByData($data);
       
       if($aux->count()>1){
           throw new \Exception("Ya existe un deposito con ese nombre");
       }else if($aux->count() == 1){
           $aux = $aux->first();
           if($aux->deposito__id != $this->deposito__id){
               throw new \Exception("Ya existe un deposito con ese nombre");
           }
       }
       
       if(property_exists($data, 'principal')){
           if($data->principal == TRUE) {
               if(!$this->esPrincipal()){
                   $this->hacerPrincipal();}
           }else{
               if($this->esPrincipal()){
                   throw new \Exception("Debe hacer principal a otro deposito");
               }
           }
       }
       
       $this->deposito__nombre = $data->nombre;
       $this->save();
       return $this;
    }
    
    public function recibirMercaderia($articulo, $fecha, $cantidad){
        $existencia = $this->getExistencia($articulo);
        
        $cantidad_inicial = $existencia->existencia__cantidad;
        $existencia->recibir($cantidad);
        $cantidad_final = $existencia->existencia__cantidad;
        
        $tipoMovimiento = TipoMovimientoStock::getRecepcionMercaderia();
        $movimiento = new MovimientoDeStock();
        $movimiento->movimiento_stock__fecha = $fecha;
        $movimiento->articulo__id = $articulo->articulo__id;
        $movimiento->deposito__id = $this->deposito__id;
        $movimiento->movimiento_stock__inicial = $cantidad_inicial;
        $movimiento->movimiento_stock__cantidad = $cantidad;
        $movimiento->movimiento_stock__final = $cantidad_final;
        $movimiento->save();
        return $movimiento;
    }
    
    public function ajustar($articulo, $fecha, $cantidad){
        $existencia = $this->getExistencia($articulo);
        
        $cantidad_inicial = $existencia->existencia__cantidad;
        $existencia->establecer($cantidad);
        $cantidad_final = $existencia->existencia__cantidad;
        
        $tipoMovimiento = TipoMovimientoStock::getAjusteDeStock();
        $movimiento = new MovimientoDeStock();
        $movimiento->movimiento_stock__fecha = $fecha;
        $movimiento->articulo__id = $articulo->articulo__id;
        $movimiento->deposito__id = $this->deposito__id;
        $movimiento->movimiento_stock__inicial = $cantidad_inicial;
        $movimiento->movimiento_stock__cantidad = $cantidad;
        $movimiento->movimiento_stock__final = $cantidad_final;
        $movimiento->save();
        return $movimiento;
    }
    
    public function retirarExistenciaPorTransferencia($articulo, $fecha, $cantidad, $depositoDestino){
        $existencia = $this->getExistencia($articulo);
        
        $cantidad_inicial = $existencia->existencia__cantidad;
        $existencia->retirar($cantidad);
        $cantidad_final = $existencia->existencia__cantidad;
        
        $tipoMovimiento = TipoMovimientoStock::getRetiroPorTransferencia();
        $movimiento = new MovimientoDeStock();
        $movimiento->movimiento_stock__fecha = $fecha;
        $movimiento->articulo__id = $articulo->articulo__id;
        $movimiento->deposito__id = $this->deposito__id;
        $movimiento->movimiento_stock__inicial = $cantidad_inicial;
        $movimiento->movimiento_stock__cantidad = $cantidad;
        $movimiento->movimiento_stock__final = $cantidad_final;
        $movimiento->save();
        
        $depositoDestino->recibirExistenciaPorTransferencia($articulo, $fecha, $cantidad);
        return $movimiento;
    }
    
    public function recibirExistenciaPorTransferencia($articulo, $fecha, $cantidad){
        $existencia = $this->getExistencia($articulo);
        
        $cantidad_inicial = $existencia->existencia__cantidad;
        $existencia->recibir($cantidad);
        $cantidad_final = $existencia->existencia__cantidad;
        
        $tipoMovimiento = TipoMovimientoStock::getRecepcionPorTransferencia();
        $movimiento = new MovimientoDeStock();
        $movimiento->movimiento_stock__fecha = $fecha;
        $movimiento->articulo__id = $articulo->articulo__id;
        $movimiento->deposito__id = $this->deposito__id;
        $movimiento->movimiento_stock__inicial = $cantidad_inicial;
        $movimiento->movimiento_stock__cantidad = $cantidad;
        $movimiento->movimiento_stock__final = $cantidad_final;
        $movimiento->save();
        return $movimiento;
    }
    
    public function getExistencia($articulo){
        $existencia = ExistenciaEnStock::getExistencia($this, $articulo);
        return $existencia;
    }
    
    public function hayExistencia($articulo, $cantidad){
        $return = false;
        
        $parametro = Parametro::searchById('STOCK_ACEPTAR_EXISTENCIA_NEGATIVA');
        
        if( $parametro && $parametro->getValor() == 'SI'){
            $return = true;
        }else{
            $aux = $this->getExistencia($articulo);
            $return = $aux->existencia__cantidad >= $cantidad;
        }
        
        return $return;
    }
    
    public function retirarExistenciasPorVenta($articulo, $fecha, $cantidad){
        $existencia = $this->getExistencia($articulo);
        
        $cantidad_inicial = $existencia->existencia__cantidad;
        $existencia->retirar($cantidad);
        $cantidad_final = $existencia->existencia__cantidad;
        
        $tipoMovimiento = TipoMovimientoStock::getRetiroPorVenta();
        $movimiento = new MovimientoDeStock();
        $movimiento->movimiento_stock__fecha = $fecha;
        $movimiento->articulo__id = $articulo->articulo__id;
        $movimiento->deposito__id = $this->deposito__id;
        $movimiento->movimiento_stock__inicial = $cantidad_inicial;
        $movimiento->movimiento_stock__cantidad = $cantidad;
        $movimiento->movimiento_stock__final = $cantidad_final;
        $movimiento->save();
        return $movimiento;
    }
    
    public function recibirExistenciasPorDevolucion ($articulo, $fecha, $cantidad){
        $existencia = $this->getExistencia($articulo);
        
        $cantidad_inicial = $existencia->existencia__cantidad;
        $existencia->recibir($cantidad);
        $cantidad_final = $existencia->existencia__cantidad;
        
        $tipoMovimiento = TipoMovimientoStock::getRecepcionPorDevolucion();
        $movimiento = new MovimientoDeStock();
        $movimiento->movimiento_stock__fecha = $fecha;
        $movimiento->articulo__id = $articulo->articulo__id;
        $movimiento->deposito__id = $this->deposito__id;
        $movimiento->movimiento_stock__inicial = $cantidad_inicial;
        $movimiento->movimiento_stock__cantidad = $cantidad;
        $movimiento->movimiento_stock__final = $cantidad_final;
        $movimiento->save();
        return $movimiento;
    }
    
    
}
