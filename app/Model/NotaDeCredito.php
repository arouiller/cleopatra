<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;
use App\Model\RenglonComprobante;

class NotaDeCredito extends Comprobante
{    
    protected static function getTipo(){
        return 2;
    }
    
    protected static function getSigno(){
        return '+';
    }
    
    public static function registrar($fecha, $entidad, $monto, $operador, $vendedor){
        $nc = new NotaDeCredito();
        $nc->comprobante__fecha_emision = $fecha;
        $nc->comprobante__fecha_vencimiento = $fecha;
        $nc->comprobante__descuento = 0;
        $nc->comprobante__IVA = 0;
        $nc->comprobante__bruto = $monto;
        $nc->comprobante__neto = $monto;
        $nc->comprobante__saldo = 0;
        $nc->comprobante__signo = NotaDeCredito::getSigno();
        $nc->tipo_de_comprobante__id = NotaDeCredito::getTipo();
        $nc->operador__id = $operador->id;
        $nc->vendedor__id = $vendedor->id;
        if($entidad){
            $nc->entidad__id = $entidad->entidad__id;
        }
        $nc->save();
        return $nc;
    }
}