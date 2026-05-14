<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class RenglonComprobante extends Model
{    
    protected $table = 'comprobantes_detalles';
    
    protected $primaryKey = 'comprobante_detalle__id';
    
    public static function generar($comprobante, $articulo, $cantidad, $precioUnitario, $observaciones=''){
        $renglon = new RenglonComprobante();
        $renglon->comprobante__id = $comprobante->comprobante__id;
        if($articulo){
            $renglon->articulo__id = $articulo->articulo__id;
        }
        $renglon->comprobante_detalle__cantidad = $cantidad;
        $renglon->comprobante_detalle__precio_unitario = $precioUnitario;
        $renglon->comprobante_detalle__precio_total = $precioUnitario * $cantidad;
        $renglon->comprobante_detalle__observacion = $observaciones;
        $renglon->save();
        return $renglon;
    }
}