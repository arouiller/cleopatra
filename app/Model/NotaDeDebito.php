<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Comprobante;
use App\Model\RenglonComprobante;

class NotaDeDebito extends Comprobante
{    
    protected static function getTipo(){
        return 3;
    }
    
    protected static function getSigno(){
        return '-';
    }
    
    public static function registrar($fecha, $entidad, $monto, $operador, $vendedor){
        $nd = new NotaDeDebito();
        $nd->comprobante__fecha_emision = $fecha;
        $nd->comprobante__fecha_vencimiento = $fecha;
        $nd->comprobante__descuento = 0;
        $nd->comprobante__IVA = 0;
        $nd->comprobante__bruto = $monto;
        $nd->comprobante__neto = $monto;
        $nd->comprobante__saldo = 0;
        $nd->comprobante__signo = NotaDeDebito::getSigno();
        $nd->tipo_de_comprobante__id = NotaDeDebito::getTipo();
        $nd->entidad__id = $entidad->entidad__id;
        $nd->operador__id = $operador->id;
        $nd->vendedor__id = $vendedor->id;
        $nd->save();
        return $nd;
    }
}