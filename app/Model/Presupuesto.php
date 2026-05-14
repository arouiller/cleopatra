<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;
use App\Model\RenglonComprobante;

class Presupuesto extends Comprobante
{    
    protected static function getTipo(){
        return 5;
    }
    
    protected static function getSigno(){
        return '.';
    }
    
    public static function registrar($fecha, $tipo_iva, $entidad){
        $presupuesto = new Presupuesto();
        $presupuesto->comprobante__fecha_emision = $fecha;
        $presupuesto->comprobante__fecha_vencimiento = $fecha;
        $presupuesto->comprobante__descuento = 0;
        $presupuesto->comprobante__IVA = $tipo_iva->tipo_de_iva__valor;
        $presupuesto->comprobante__bruto = 0;
        $presupuesto->comprobante__neto = 0;
        $presupuesto->comprobante__saldo = 0;
        $presupuesto->comprobante__signo = Presupuesto::getSigno();
        $presupuesto->tipo_de_comprobante__id = Presupuesto::getTipo();
        if($entidad){
            $presupuesto->entidad__id = $entidad->entidad__id;
        }
        $presupuesto->save();
        return $presupuesto;
    }

}