<?php
namespace App\Http\Controllers;
use IlluminateHttpJsonResponse;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\Model\Agenda;
use App\Model\Cleopatra;
use App\Model\Entidad;
use App\Model\EventoAgenda;


class AgendaController extends Controller
{
    public function registrarAgenda(Request $request){
        $peticion = $this->getPeticion($request);
        
        $nombre = $peticion['nombre'];
        $color = $fecha['color'];
        
        try{
            $agenda = Agenda::registrar($nombre, $color);
            return new \Illuminate\Http\JsonResponse(['agenda'=>$agenda], 200);
        }catch(\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
        
    }
    
    public function modificarAgenda(Request $request){
        $peticion = $this->getPeticion($request);
        
        $nombre = $peticion['nombre'];
        $color = $fecha['color'];
        $id = $fecha['color'];
        
        try{
            $agenda = Agenda::searchById($id);
            $agenda->modificar($nombre, $color);
            return new \Illuminate\Http\JsonResponse(['agenda'=>$agenda], 200);
        }catch(\Exception $e){
            return new \Illuminate\Http\JsonResponse(['error'=>$e->getMessage()], 404);
        }
    }
    
    public function getAgendas(Request $request){
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        $agendas = Agenda::searchByData($data);
        
        return new \Illuminate\Http\JsonResponse(['agendas'=>$agendas], 200);
        
    }
    
    public function eliminarEvento(Request $request){
        $peticion = $this->getPeticion($request);
        
        $id = $peticion['id'];
        $aux = EventoAgenda::deleteById($id);
        
        return new \Illuminate\Http\JsonResponse(['resultado'=>'OK'], 200);
        
    }
    
    public function habilitarDeshabilitar(Request $request){
        $peticion = $this->getPeticion($request);
        
        $id = $peticion['id'];
        $evento = EventoAgenda::searchById($id);
        $evento->cambiarhecho();
        
        $objHora = new \stdClass();
        $aux =  Carbon::parse($evento->agenda_evento__fecha_inicio);
        $objHora->hora = $aux->hour;
        $objHora->min = $aux->minute;
        
        $auxEvento = new \stdClass();
        $auxEvento->descripcion = $evento->agenda_evento__evento;
        $auxEvento->hora = $objHora;
        $auxEvento->evento__id = $evento->agenda_evento__id;
        $auxEvento->hecho = $evento->agenda_eventos__hecho;
        
        return new \Illuminate\Http\JsonResponse(['evento'=>$auxEvento], 200);
    }
    
    public function registrarEvento(Request $request){
        $peticion = $this->getPeticion($request);

        $fecha = $peticion['fecha'];
        $anio = $fecha['anio'];
        $mes = $fecha['mes'];
        $dia = $fecha['dia'];

        $horario = $peticion['hora'];
        $hora = $horario['hora'];
        $minutos = $horario['minutos'];
        
        $fecha = Cleopatra::createDateComplete($anio, $mes, $dia, $hora, $minutos);

        $evento = $peticion['evento'];
        
        $id_agenda = $peticion['agenda']['id'];
        
        $agenda = Agenda::searchById($id_agenda);
        if(!$agenda){
            return new \Illuminate\Http\JsonResponse(['error'=>'No se encontro la agenda buscada'], 404);
        }
        
        $entidad = null;
        if(array_key_exists('entidad', $peticion)){
            $id = $peticion['entidad'];
            $entidad = Entidad::searchById($id);
        }
        
        $aux = EventoAgenda::registrar($agenda, $fecha, $evento, $entidad);
        
        $objHora = new \stdClass();
        $objHora->hora = $hora;
        $objHora->min = $minutos;
        
        $auxEvento = new \stdClass();
        $auxEvento->descripcion = $evento;
        $auxEvento->hora = $objHora;
        $auxEvento->evento__id = $aux->agenda_evento__id;
        $auxEvento->agenda = $agenda;
        if($entidad){
            $auxEvento->contacto = $entidad;
        }
        
        return new \Illuminate\Http\JsonResponse(['evento'=>$auxEvento], 200);
    }

    public function getEventos(Request $request){
        $peticion = $this->getPeticion($request);
        
        $data = new \stdClass();
        if(array_key_exists('fechadesde', $peticion) && array_key_exists('fechahasta', $peticion)){
            $fechaDesde = $peticion['fechadesde'];
            $fechaHasta = $peticion['fechahasta'];
        }
        
        $anio = $fechaDesde['anio'];
        $mes = $fechaDesde['mes'];
        $dia = $fechaDesde['dia'];

        $fechaDesde_ = Cleopatra::createDateComplete($anio, $mes, $dia);
        
        /*return new \Illuminate\Http\JsonResponse(['error'=>[$anio, $mes, $dia, $fechaDesde_]], 404);*/
        
        $aux = Cleopatra::createDateComplete($anio, $mes, $dia);

        $anio = $fechaHasta['anio'];
        $mes = $fechaHasta['mes'];
        $dia = $fechaHasta['dia'];
        
        $fechaHasta_ = Cleopatra::createDateComplete($anio, $mes, $dia);

        $dias = $fechaHasta_->diffInDays($fechaDesde_);
        
        $fechas = [];
        
        for($i = 0; $i<=$dias; $i++){
            $auxDate = new \stdClass();
            $aux = $fechaDesde_->copy()->addDay($i);
            $auxDate->fecha =  new \stdClass();
            $auxDate->fecha->anio = $aux->year;
            $auxDate->fecha->mes = $aux->month;
            $auxDate->fecha->dia = $aux->day;
            $auxDate->eventos = [];
            
            $eventos = EventoAgenda::buscarEnFecha($aux);
            foreach($eventos as $evento){
                $objHora = new \stdClass();
                $aux =  Carbon::parse($evento->agenda_evento__fecha_inicio);
                $objHora->hora = $aux->hour;
                $objHora->min = $aux->minute;
                
                $auxEvento = new \stdClass();
                $auxEvento->descripcion = $evento->agenda_evento__evento;
                $auxEvento->hora = $objHora;
                $auxEvento->evento__id = $evento->agenda_evento__id;
                $auxEvento->hecho = $evento->agenda_eventos__hecho;
                $auxEvento->contacto = $evento->contacto;
                $auxEvento->agenda = $evento->agenda;
                
                $auxDate->eventos[] = $auxEvento;
            }

            $fechas[] = $auxDate;
        }
        
        return new \Illuminate\Http\JsonResponse(['fechas'=>$fechas], 200);
    }

}


