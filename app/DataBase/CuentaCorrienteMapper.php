<?php

namespace App\DataBase;

class CuentaCorrienteMapper
{

    /**
     * Crea una nueva Cuenta Corriente con saldo en 0
     */    
    public function createNew(){
        $cuentaCorriente = new \App\Model\CuentaCorriente();
        $cuentaCorriente->setSaldoActual(0);
        return $cuentaCorriente;
    }
    
    /**
     * Carga la cuenta corriente (que ya está registrada) al cliente
     */
    public function loadToCliente($cliente)
    {
        $cuentaCorriente = \App\DataBase\CuentaCorriente::where('entidad__id', $cliente->getId())->first();
        
        if(!$cuentaCorriente){
            return;
        }
        
        $ctaCte =  $this->mapRow([
            'id'=>$cuentaCorriente->cuenta_corriente__id,
            'saldoactual'=>$cuentaCorriente->saldo
        ]);
        
        $cliente->setCuentaCorriente($ctaCte);
    }
    
    
    /**
     * Actualiza los datos de la cuenta corriente en la base de datos
     */
    public function saveCuentaCorrienteCliente($cliente){
        if(!$cliente->getCuentaCorriente()){
            throw new \Exception("El cliente no tiene cuenta corriente");
        }
        
        $ctacteCliente = $cliente->getCuentaCorriente();
        
        $cuentaCorriente = \App\DataBase\CuentaCorriente::where('cuenta_corriente__id', $ctacteCliente->getId())->first();
        if(!$cuentaCorriente){
            $cuentaCorriente = new \App\DataBase\CuentaCorriente();
            $cuentaCorriente->entidad__id = $cliente->getId();
        }
        
        $cuentaCorriente->saldo = $cliente->getCuentaCorriente()->getSaldoActual();
        $cuentaCorriente->save();
        $ctacteCliente->setId($cuentaCorriente->cuenta_corriente__id);
    }
    
    
    /**
     * Mapea los datos de un array a una nueva cuenta corriente
     */
    private function mapRow(array $row): \App\Model\CuentaCorriente
    {
        return \App\Model\CuentaCorriente::fromState($row);
    }
    
}