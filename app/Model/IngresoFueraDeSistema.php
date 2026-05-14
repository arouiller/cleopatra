<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;
use App\Model\RenglonComprobante;

class IngresoFueraDeSistema extends Comprobante
{    
    protected static function getTipo(){
        return 7;
    }
    
    protected static function getSigno(){
        return '.';
    }
    
    public static function registrar($fecha, $monto, $operador, $vendedor){
        $ifs = new IngresoFueraDeSistema();
        $ifs->comprobante__fecha_emision = $fecha;
        $ifs->comprobante__fecha_vencimiento = $fecha;
        $ifs->comprobante__descuento = 0;
        $ifs->comprobante__IVA = 0;
        $ifs->comprobante__bruto = $monto;
        $ifs->comprobante__neto = $monto;
        $ifs->comprobante__saldo = 0;
        $ifs->comprobante__signo = IngresoFueraDeSistema::getSigno();
        $ifs->tipo_de_comprobante__id = IngresoFueraDeSistema::getTipo();
        $ifs->operador__id = $operador->id;
        $ifs->vendedor__id = $vendedor->id;
        $ifs->save();
        return $ifs;
    }
}