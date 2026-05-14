<?php

namespace App\DataBase;

class LocalMapper
{
    
    public function findById(int $id)
    {
        $aux = \App\DataBase\Local::where('local__id', $id)->first();
        
        if(count($aux) == 0){
            return null;
        }
        
        
        return $this->mapRow([
            'id'=>$aux->entidad__id,
            'nombre'=>$aux->entidad__nombre,
        ]);
    }
    
    public function loadCajas($local){
        
    }
    
    private function mapRow(array $row): \App\Model\Local
    {
        return \App\Model\Local::fromState($row);
    }
    
}