<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use Carbon\Carbon;

use App\Model\Comprobante;
use App\Model\ComprobanteCuentaCorriente;
use App\Model\CancelacionDeComprobante;

class CuentaCorriente extends Model
{    
    protected $table = 'cuentas_corrientes';
    
    protected $primaryKey = 'cuenta_corriente__id';
    
    public static function searchById($id){
        return CuentaCorriente::where('cuenta_corriente__id', $id)->first();
    }
    
    public static function getCuentaCorrienteCliente($cliente){
        $cuenta = CuentaCorriente::where('entidad__id', $cliente->getId())->first();
        return $cuenta;
    }
    
    public static function crearCuentaCorriente($cliente){
        $cuenta = CuentaCorriente::getCuentaCorrienteCliente($cliente);
        if(!$cuenta){
            $cuenta = new CuentaCorriente();
            $cuenta->saldo = 0;
            $cuenta->limite = 0;
            $cuenta->entidad__id = $cliente->getId();
            
            $cuenta->save();
        }
        return $cuenta;
    }
    
    public function cambiarLimite($limite){
        $this->limite = $limite;
        $this->save();
    }
    
    public function alcanzaElLimite($monto){
        $return = true;
        
        $parametro = Parametro::searchById('CUENTACORRIENTE_CONTROLAR_SALDO');
        
        if( $parametro && $parametro->getValor() == 'NO'){
            $return = true;
        }else{
            $return = $this->limite >= $monto;
        }
        
        return $return;
    }
    
    public function asociarComprobante($comprobante, $saldo){
        $asoc = ComprobanteCuentaCorriente::generar($this, $comprobante, $saldo);
        if($comprobante->comprobante__signo == '+'){
            $this->saldo = round($this->saldo + $saldo, 2);
        }else{
            $this->saldo = round($this->saldo - $saldo, 2);
        }
        $this->save();
        
        $this->balancearComprobantes();
        
        return $asoc;
    }
    
    public function registrarMoras(){
        if(Cleopatra::getCalcularVencimiento() == 'NO'){
            return;
        }
        
        $filter = new \stdClass();
        
        $cliente =  Cliente::searchById($this->entidad__id);
        $filter->cliente = $cliente;
        
        $filter->consaldo = true;
        $filter->vencido = true;
        
        $comprobantes =
            Comprobante::searchComprobantes($filter);
        
        $interes_mora = Cleopatra::getInteresPorMora();
        
        $empleado = Empleado::getEmpleadoSistema();
        $fechaHoy = Cleopatra::now();

        if($interes_mora > 0){       
            foreach($comprobantes as $comprobante){
                
                $comprobante = Comprobante::__searchById($comprobante->comprobante__id);
                
                $fecha = new Carbon($comprobante->comprobante__ultimafecha_revision);
                /*$fecha = Cleopatra::createDate($comprobante->comprobante__ultimafecha_revision);*/
                while($fecha < $fechaHoy){
                    
                    $observaciones =
                        'Intereses generados por mora.'.
                        "\n".'Interes: '.$interes_mora*100 .'%'.
                        "\n".'Comprobante: '.$comprobante->comprobante__id.
                        "\n".'Saldo del comprobante: '.$comprobante->comprobante__saldo;
                    
                        $monto = $comprobante->comprobante__saldo * $interes_mora;
                    
                        $notaDeDebito = NotaDeDebito::registrar($fechaHoy, $cliente, 0, $empleado, $empleado);
                        $notaDeDebito->addRenglon(null, 1, $monto, $observaciones);
                        
                        $fecha = Cleopatra::getFechaVencimiento($fecha);
                        $comprobante->setUltimaRevision($fecha);
                        $comprobante->save();
                    
                        $this->asociarComprobante($notaDeDebito, $monto);
                }
            }
        }
        
        return $comprobantes;
    }
    
    public function balancearComprobantes(){
        $comprobantes =
        ComprobanteCuentaCorriente
        ::with(['Comprobante'])
        ->where('cuenta_corriente__id', $this->cuenta_corriente__id)
        ->where('comprobantes_cuentas_corrientes__saldo', '<>', 0)
        ->orderBy('comprobantes_cuentas_corrientes__fecha_emision', 'asc')
        ->get();
        
        $positivos = [];
        $negativos = [];
        
        $balance = 0;
        
        foreach($comprobantes as $comprobante){
            if($comprobante->Comprobante->comprobante__signo == '-'){
                $negativos[] = $comprobante;
                $balance -= $comprobante->comprobantes_cuentas_corrientes__saldo;
            }else if ($comprobante->Comprobante->comprobante__signo == '+'){
                $positivos[] = $comprobante;
                $balance += $comprobante->comprobantes_cuentas_corrientes__saldo;
            }
        }
        
        while(count($positivos)>0 && count($negativos)>0){
            $comprobantePositivo = $positivos[0];
            $comprobanteNegativo = $negativos[0];
            
            $cancelacion =
            CancelacionDeComprobante
            ::cancelarComprobantes($comprobantePositivo, $comprobanteNegativo, Cleopatra::now());
            
            if($comprobantePositivo->comprobantes_cuentas_corrientes__saldo == 0){
                array_shift($positivos);
            }
            
            if($comprobanteNegativo->comprobantes_cuentas_corrientes__saldo == 0){
                array_shift($negativos);
            }
        }
        
        /**/
        $comprobantes =
        ComprobanteCuentaCorriente
        ::with(['Comprobante'])
        ->where('cuenta_corriente__id', $this->cuenta_corriente__id)
        ->where('comprobantes_cuentas_corrientes__saldo', '<>', 0)
        ->orderBy('comprobantes_cuentas_corrientes__fecha_emision', 'asc')
        ->get();
        
        $balance = 0;
        
        foreach($comprobantes as $comprobante){
            if($comprobante->Comprobante->comprobante__signo == '-'){
                $balance -= $comprobante->comprobantes_cuentas_corrientes__saldo;
            }else if ($comprobante->Comprobante->comprobante__signo == '+'){
                $balance += $comprobante->comprobantes_cuentas_corrientes__saldo;
            }
        }
        
        return $balance;
        
    }
}