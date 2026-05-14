<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\ValorAtributo;

class Agenda extends Model
{    
    protected $table = 'agendas';
    
    protected $primaryKey = 'agenda__id';
    
    public static function registrar($nombre, $color){
        $agenda = Agenda::where('agenda__nombre', $nombre)->first();
        if($agenda){
            throw  new \Exception("Ya existe una agenda con ese nombre");
        }
        
        $agenda = new Agenda();
        $agenda->agenda__nombre = $nombre;
        $agenda->agenda__color = $color;
        $agenda->save();
        return $agenda;
    }
    
    public static function searchById($id){
        return Agenda::where('agenda__id', $id)->first();
    }
    
    public function modificar($nombre, $color){
        $agenda = Agenda::where('agenda__nombre', $nombre)->where('agenda__id' <> $this->agenda__id)->first();
        if($agenda){
            throw  new \Exception("Ya existe una agenda con ese nombre");
        }
        
        $this->agenda__nombre = $nombre;
        $this->agenda__color = $color;
        $this->save();
        return $this;
    }
    
    public static function searchByData($data, $like = true){
        $aux = Agenda::with([]);
        return $aux->get();
    }
}