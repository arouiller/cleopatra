<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;
use App\Model\RenglonComprobante;

class UsoCajaChica extends Comprobante
{    
    protected static function getTipo(){
        return 6;
    }
    
    protected static function getSigno(){
        return '.';
    }
    
    public static function registrar($fecha, $monto, $operador, $vendedor){
        $ucc = new UsoCajaChica();
        $ucc->comprobante__fecha_emision = $fecha;
        $ucc->comprobante__fecha_vencimiento = $fecha;
        $ucc->comprobante__descuento = 0;
        $ucc->comprobante__IVA = 0;
        $ucc->comprobante__bruto = $monto;
        $ucc->comprobante__neto = $monto;
        $ucc->comprobante__saldo = 0;
        $ucc->comprobante__signo = UsoCajaChica::getSigno();
        $ucc->tipo_de_comprobante__id = UsoCajaChica::getTipo();
        $ucc->operador__id = $operador->id;
        $ucc->vendedor__id = $vendedor->id;
        $ucc->save();
        return $ucc;
    }
}