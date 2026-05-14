<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\ValorAtributo;

class ItemMenu extends Model
{    
    protected $table = 'items_menu';
    
    protected $primaryKey = 'item_menu__id';
    
    public static function searchById($id){
        if(is_array($id)){
            return ItemMenu::whereIn('item_menu__id', $id)->orderBy('item_menu__id', 'asc')->get();
        }else{
            return ItemMenu::where('item_menu__id', $id)->first();
        }
    }
    
    public static function searchByData($data){
        /**
         * $data->nombre
         */
        $aux = ItemMenu::with([]);
        
        if(property_exists($data, 'nombre')){
            $aux = $aux->where('item_menu__nombre', $data->nombre);
        }
        
        return $aux->get();
    }
}