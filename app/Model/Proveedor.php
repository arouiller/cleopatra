<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class Proveedor extends Model
{    
    protected $table = 'entidades';
    
    protected $primaryKey = 'entidad__id';
    
    protected static function getTipoEntidad(){
        return 2;
    }
    
    public function getId(){
        return $this->entidad__id;
    }
    
    public static function searchById($id){
        return Proveedor
                    ::with(['CuentaCorriente'])
                    ->where('entidad__id', $id)
                    ->where('tipo_de_entidad__id', Proveedor::getTipoEntidad())
                    ->first();
    }
    
    public static function getProveedorPorDefecto(){
        $entidad_id = Proveedor::where('tipo_de_entidad__id', Proveedor::getTipoEntidad())->min('entidad__id');
        return Proveedor::searchById($entidad_id);
    }
    
    public static function registrar($data, $conCuentaCorriente){
        /**
         * $data->nombre
         * $data->documento
         * $data->telefono
         * $data->celular
         */
        $aux = new Proveedor();
        $aux->entidad__nombre = $data->nombre;
        $aux->entidad__documento = $data->documento;
        $aux->entidad__telefono = $data->telefono;
        $aux->entidad__celular = $data->celular;
        $aux->tipo_de_entidad__id = Proveedor::getTipoEntidad();
        $aux->save();
        
        if($conCuentaCorriente){
            $cuenta = CuentaCorriente::crearCuentaCorriente($aux);
        }
        
        return Proveedor::searchById($aux->getId());
    }
    
    public function modificar($data){
        /**
         * $data->nombre
         * $data->documento
         * $data->telefono
         * $data->celular
         */
        
        $this->entidad__nombre = $data->nombre;
        $this->entidad__documento = $data->documento;
        $this->entidad__telefono = $data->telefono;
        $this->entidad__celular = $data->celular;
        $this->save();
        
        return Proveedor::searchById($this->entidad__id);
    }
    
    public static function searchByData($data){
        /**
         * $data->nombre
         */
        $query =
        Proveedor::with(['CuentaCorriente'])->where('tipo_de_entidad__id', Proveedor::getTipoEntidad());
        
        if(property_exists($data, 'nombre')){
            $query = $query->where('entidad__nombre', 'like', '%'.$data->nombre.'%');
        }
        
        return $query->get();    
    }
    
    public function getComprobantes(){
        return Comprobante::getComprobantesDeCliente($this);
    }
    
    public function CuentaCorriente(){
        return $this->hasOne('App\Model\CuentaCorriente', 'entidad__id', 'entidad__id');
    }
}