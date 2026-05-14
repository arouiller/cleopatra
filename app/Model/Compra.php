<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use Carbon\Carbon;

class Compra extends Model
{    
    protected $table = 'compras';
    
    protected $primaryKey = 'compra__id';
    
    public static function registrar($local, $operador, $vendedor, $proveedor, $fecha){
        $compra = new Compra();
        $compra->local__id = $local->local__id;
        $compra->compra__fecha_emision = $fecha;
        if($operador){
            $compra->operador__id = $operador->id;
        }
        
        if($vendedor){
            $compra->vendedor__id = $vendedor->id;
        }
        
        if($proveedor){
            $compra->entidad__id = $proveedor->entidad__id;
        }
        
        $compra->save();
        return $compra;
    }
    
    public function asociarComprobante($comprobante){
        $this->comprobante__id = $comprobante->comprobante__id;
        $this->save();
    }
    
    public function addRenglon($articulo, $cantidad){
        $renglon = RenglonCompra::registrar($this, $articulo, $cantidad);
        return $renglon;
    }
}


