<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;
use App\Model\RenglonComprobante;

class Factura extends Comprobante
{    
    protected static function getTipo(){
        return 1;
    }
    
    protected static function getSigno(){
        return '-';
    }
    
    public static function registrar($fecha, $tipo_iva, $entidad, $operador, $vendedor, $local, $punto_de_venta){
        $factura = new Factura();
        $factura->comprobante__fecha_emision = $fecha;
        $factura->comprobante__fecha_vencimiento = $fecha;
        $factura->comprobante__descuento = 0;
        $factura->comprobante__IVA = $tipo_iva->tipo_de_iva__valor;
        $factura->comprobante__bruto = 0;
        $factura->comprobante__neto = 0;
        $factura->comprobante__saldo = 0;
        $factura->comprobante__signo = Factura::getSigno();
        $factura->tipo_de_comprobante__id = Factura::getTipo();
        $factura->local__id = $local->local__id;
        $factura->punto_de_venta__id = $punto_de_venta->puntos_de_venta__id;
        $factura->operador__id = $operador->id;
        $factura->vendedor__id = $vendedor->id;
        /*$factura->TipoDeComprobante->associate(Factura::getTipo);
        $factura->Cliente->associate($entidad);*/
        if($entidad){
            $factura->entidad__id = $entidad->entidad__id;
        }
        $factura->save();
        return $factura;
    }
}