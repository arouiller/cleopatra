<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class Cliente extends Model
{    
    protected $table = 'entidades';
    
    protected $primaryKey = 'entidad__id';
    
    protected static function getTipoEntidad(){
        return 1;
    }
    
    public function getId(){
        return $this->entidad__id;
    }
    
    public static function searchById($id){
        return Cliente
                    ::with(['CuentaCorriente'])
                    ->where('entidad__id', $id)
                    ->where('tipo_de_entidad__id', Cliente::getTipoEntidad())
                    ->first();
    }
    
    public static function registrar($data, $conCuentaCorriente){
        /**
         * $data->nombre
         * $data->apellido
         * $data->documento
         * $data->telefono
         * $data->celular
         */
        $aux = new Cliente();
        $aux->entidad__nombre = $data->nombre;
        $aux->entidad__apellido = $data->apellido;
        $aux->entidad__documento = $data->documento;
        $aux->entidad__telefono = $data->telefono;
        $aux->entidad__celular = $data->celular;
        $aux->tipo_de_entidad__id = Cliente::getTipoEntidad();
        $aux->save();
        
        if($conCuentaCorriente){
            $cuenta = CuentaCorriente::crearCuentaCorriente($aux);
        }
        
        return Cliente::searchById($aux->getId());
    }
    
    public function modificar($data){
        /**
         * $data->nombre
         * $data->apellido
         * $data->documento
         * $data->telefono
         * $data->celular
         */
        
        $this->entidad__nombre = $data->nombre;
        $this->entidad__apellido = $data->apellido;
        $this->entidad__documento = $data->documento;
        $this->entidad__telefono = $data->telefono;
        $this->entidad__celular = $data->celular;
        $this->save();
        
        return Cliente::searchById($this->entidad__id);
    }
    
    public function cambiarLimite($limite){
        if($this->CuentaCorriente){
            $this->CuentaCorriente->cambiarLimite($limite);
        }
    }
    
    public static function searchByData($data){
        /**
         * $data->nombre
         * $data->apellido
         */
        $query =
        Cliente::with(['CuentaCorriente'])->where('tipo_de_entidad__id', Cliente::getTipoEntidad());
        
        if(property_exists($data, 'nombre')){
            $query = $query->where('entidad__nombre', 'like', '%'.$data->nombre.'%');
        }
        
        if(property_exists($data, 'apellido')){
            $query = $query->where('entidad__apellido', 'like', '%'.$data->apellido.'%');
        }
        
        return $query->get();    
    }
    
    public function getComprobantes(){
        return Comprobante::getComprobantesDeCliente($this);
    }
    
    public function getPresupuestos(){
        return Comprobante::getPresupuestosDeCliente($this);
    }
    
    public function CuentaCorriente(){
        return $this->hasOne('App\Model\CuentaCorriente', 'entidad__id', 'entidad__id');
    }
}