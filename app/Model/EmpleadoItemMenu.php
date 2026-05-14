<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;

class EmpleadoItemMenu extends Model
{    
    protected $table = 'usuarios_items_menu';
    
    protected $primaryKey = 'usuario_item_menu__id';
    
    public static function asociarUsuarioItem($usuario, $item){
        $aux = new EmpleadoItemMenu();
        $aux->usuario__id = $usuario->id;
        $aux->item_menu__id = $item->item_menu__id;
        $aux->save();
        return $aux;
    }

    public static function getIdsItems($usuario){
        $results = EmpleadoItemMenu::where('usuario__id', $usuario->id)->get();
        $idItems = [];
        foreach($results as $result){
            $idItems[] = $result->item_menu__id;
        }
        return $idItems;
    }
    
    public function ItemMenu(){
        return $this->hasOne('App\Model\ItemMenu', 'item_menu__id', 'item_menu__id');
    }
}