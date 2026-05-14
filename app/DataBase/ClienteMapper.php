<?php

namespace App\DataBase;

class ClienteMapper
{
    
    public function createNew(){
        return new \App\Model\Cliente();
    }
    
    public function findById(int $id)
    {
        $entidad = \App\DataBase\Entidad::where('entidad__id', $id)->where('tipo_de_entidad__id', 1)->get();
        
        if(count($entidad) == 0){
            return null;
        }else if(count($entidad)>1){
            throw new \Exception("No existe un cliente unico");
        }
        
        $entidad = $entidad[0];
        
        return $this->mapRow([
            'id'=>$entidad->entidad__id,
            'nombre'=>$entidad->entidad__nombre,
            'apellido'=>$entidad->entidad__apellido
        ]);
    }
    
    public function save($cliente){
        if($cliente->getId()){
            $entidad = \App\DataBase\Entidad::where('entidad__id', $cliente->getId())->where('tipo_de_entidad__id', 1)->get();
            
            if(count($entidad) == 0){
                throw new \Exception("No existe el cliente indicado");
            }else if(count($entidad)>1){
                throw new \Exception("No existe un cliente unico");
            }
            
            $entidad = $entidad[0];
        }else{
            $entidad = new \App\DataBase\Entidad();
        }
        
        $entidad->entidad__nombre = $cliente->getNombre();
        $entidad->entidad__apellido = $cliente->getApellido();
        $entidad->tipo_de_entidad__id = 1;
        $entidad->save();
        
        $cliente->setId($entidad->entidad__id);
    }
    
    private function mapRow(array $row): \App\Model\Cliente
    {
        return \App\Model\Cliente::fromState($row);
    }
    
}