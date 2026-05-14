<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class MedioDePago extends Model
{    
    protected $table = 'medios_de_pagos';
    
    protected $primaryKey = 'medio_de_pago__id';
    
    public static $EFECTIVO = 1;
    public static $TARJETA_DE_CREDITO = 2;
    public static $TARJETA_DE_DEBITO = 3;
    public static $CHEQUE = 4;
    public static $TRANSFERENCIA_BANCARIA = 5;
    public static $CUENTA_CORRIENTE = 6;
    public static $EXTERNO = 7;
    
    public static function searchById($id){
        return MedioDePago::where('medio_de_pago__id', $id)->first();
    }
    
    public static function getExterno(){
        return MedioDePago::where('medio_de_pago__id', MedioDePago::$EXTERNO)->first();
    }
    
    public static function getEfectivo(){
        return MedioDePago::where('medio_de_pago__id', MedioDePago::$EFECTIVO)->first();
    }
    
    public static function getTarjetaDeCredito(){
        return MedioDePago::where('medio_de_pago__id', MedioDePago::$TARJETA_DE_CREDITO)->first();
    }
    
    public static function getTarjetaDeDebito(){
        return MedioDePago::where('medio_de_pago__id', MedioDePago::$TARJETA_DE_DEBITO)->first();
    }
    
    public static function getCuentaCorriente(){
        return MedioDePago::where('medio_de_pago__id', MedioDePago::$CUENTA_CORRIENTE)->first();
    }
}