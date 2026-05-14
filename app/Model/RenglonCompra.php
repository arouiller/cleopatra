<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class RenglonCompra extends Model
{    
    protected $table = 'renglones_compras';
    
    protected $primaryKey = 'renglon_compra__id';
    
    public static function registrar($compra, $articulo, $cantidad){
        $renglon = new RenglonCompra();
        $renglon->compra__id = $compra->compra__id;
        if($articulo){
            $renglon->articulo__id = $articulo->articulo__id;
        }
        $renglon->renglon_compra__cantidad = $cantidad;
        $renglon->save();
        return $renglon;
    }
}