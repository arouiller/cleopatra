<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;
use App\Model\RenglonComprobante;

class Recibo extends Comprobante
{    
    protected static function getTipo(){
        return 4;
    }
    
    protected static function getSigno(){
        return '+';
    }
    
    public static function registrar($fecha, $entidad, $monto, $operador, $vendedor){
        $rc = new Recibo();
        $rc->comprobante__fecha_emision = $fecha;
        $rc->comprobante__fecha_vencimiento = $fecha;
        $rc->comprobante__descuento = 0;
        $rc->comprobante__IVA = 0;
        $rc->comprobante__bruto = $monto;
        $rc->comprobante__neto = $monto;
        $rc->comprobante__saldo = 0;
        $rc->comprobante__signo = Recibo::getSigno();
        $rc->tipo_de_comprobante__id = Recibo::getTipo();
        $rc->entidad__id = $entidad->entidad__id;
        $rc->operador__id = $operador->id;
        $rc->vendedor__id = $vendedor->id;
        $rc->save();
        return $rc;
    }
}