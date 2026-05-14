<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class RenglonVenta extends Model
{    
    protected $table = 'renglones_ventas';
    
    protected $primaryKey = 'renglon_venta__id';
    
    public static function registrar($venta, $articulo, $cantidad){
        $renglon = new RenglonVenta();
        $renglon->venta__id = $venta->venta__id;
        $renglon->articulo__id = $articulo->articulo__id;
        $renglon->renglon_venta__cantidad = $cantidad;
        $renglon->save();
        return $renglon;
    }
}