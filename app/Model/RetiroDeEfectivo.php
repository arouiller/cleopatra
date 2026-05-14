<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;
use App\Model\RenglonComprobante;

class RetiroDeEfectivo extends Comprobante
{    
    protected static function getTipo(){
        return 8;
    }
    
    protected static function getSigno(){
        return '.';
    }
    
    public static function registrar($fecha, $monto, $operador, $vendedor){
        $rde = new RetiroDeEfectivo();
        $rde->comprobante__fecha_emision = $fecha;
        $rde->comprobante__fecha_vencimiento = $fecha;
        $rde->comprobante__descuento = 0;
        $rde->comprobante__IVA = 0;
        $rde->comprobante__bruto = $monto;
        $rde->comprobante__neto = $monto;
        $rde->comprobante__saldo = 0;
        $rde->comprobante__signo = RetiroDeEfectivo::getSigno();
        $rde->tipo_de_comprobante__id = RetiroDeEfectivo::getTipo();
        $rde->operador__id = $operador->id;
        $rde->vendedor__id = $vendedor->id;
        $rde->save();
        return $rde;
    }
}