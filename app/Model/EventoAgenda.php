<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\ValorAtributo;

class EventoAgenda extends Model
{    
    protected $table = 'agenda_eventos';
    
    protected $primaryKey = 'agenda_evento__id';
    
    public static function deleteById($id){
        $evento = EventoAgenda::searchById($id);
        if($evento){
            $evento->delete();
        }
    }
    
    public function marcarhecho(){
        $this->agenda_eventos__hecho = 'SI';
        $this->save();
    }
    
    public function desmarcarhecho(){
        $this->agenda_eventos__hecho = 'NO';
        $this->save();
    }
    
    public function cambiarhecho(){
        if($this->agenda_eventos__hecho == 'SI'){
            $this->desmarcarhecho();
        }else{
            $this->marcarhecho();
        }
    }
    
    public static function searchById($id){
        return EventoAgenda::where('agenda_evento__id', $id)->first();
    }
    
    public static function buscarEnFecha($fecha){
        /*return EventoAgenda::all();*/
        return EventoAgenda
                ::with(['Contacto', 'Agenda'])
                ->whereYear('agenda_evento__fecha_inicio', '=', $fecha->year)
                ->whereMonth('agenda_evento__fecha_inicio', '=', $fecha->month)
                ->whereDay('agenda_evento__fecha_inicio', '=', $fecha->day)->get();
    }
    
    public static function registrar($agenda, $fecha, $evento, $entidad){
        $aux = new EventoAgenda();
        $aux->agenda_evento__fecha_inicio = $fecha;
        $aux->agenda_evento__fecha_fin = $fecha;
        $aux->agenda_evento__evento = $evento;
        $aux->agenda_eventos__hecho = 'NO';
        $aux->agenda__id = $agenda->agenda__id;
        if($entidad){
            $aux->entidad__id = $entidad->entidad__id;
        }
        $aux->save();
        return $aux;
    }
    
    public static function searchByNombre($nombre){
        return Atributo::where('atributo__nombre', $nombre)->first();
    }
    
    public function getValor($codigo){
        $aux = ValorAtributo::getValorAtributo($this, $codigo);
        if(!$aux){
            $aux = ValorAtributo::crearValor($this, $codigo, $codigo);
        }
        return $aux;
    }
    
    public function Contacto(){
        return $this->hasOne('App\Model\Entidad', 'entidad__id', 'entidad__id');
    }
    
    public function Agenda(){
        return $this->hasOne('App\Model\Agenda', 'agenda__id', 'agenda__id');
    }
}