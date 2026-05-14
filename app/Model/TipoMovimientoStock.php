<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class TipoMovimientoStock extends Model
{
    protected $table = 'tipos_movimientos_stock';
    
    protected $primaryKey = 'tipos_movimientos_stock__id';
    
    protected static $RECPECION_MERCADERIA = 1;
    protected static $RETIRO_POR_VENTA = 2;
    protected static $RECEPCION_POR_DEVOLUCION = 3;
    protected static $RETIRO_POR_TRANSFERENCIA = 4;
    protected static $RECEPCION_POR_TRANSFERENCIA = 5;
    protected static $AJUSTE_DE_STOCK = 6;
    
    public static function getAjusteDeStock(){
        return TipoMovimientoStock::where('tipos_movimientos_stock__id', TipoMovimientoStock::$AJUSTE_DE_STOCK)->first();
    }
    
    public static function getRecepcionMercaderia(){
        return TipoMovimientoStock::where('tipos_movimientos_stock__id', TipoMovimientoStock::$RECPECION_MERCADERIA)->first();
    }
    
    public static function getRetiroPorVenta(){
        return TipoMovimientoStock::where('tipos_movimientos_stock__id', TipoMovimientoStock::$RETIRO_POR_VENTA)->first();
    }
    
    public static function getRecepcionPorDevolucion(){
        return TipoMovimientoStock::where('tipos_movimientos_stock__id', TipoMovimientoStock::$RECEPCION_POR_DEVOLUCION)->first();
    }
    
    public static function getRetiroPorTransferencia(){
        return TipoMovimientoStock::where('tipos_movimientos_stock__id', TipoMovimientoStock::$RETIRO_POR_TRANSFERENCIA)->first();
    }
    
    public static function getRecepcionPorTransferencia(){
        return TipoMovimientoStock::where('tipos_movimientos_stock__id', TipoMovimientoStock::$RECEPCION_POR_TRANSFERENCIA)->first();
    }
}