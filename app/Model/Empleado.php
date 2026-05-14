<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use DB;

class Empleado extends Model
{    
    protected $table = 'users';
    
    protected $primaryKey = 'id';
/*    
    public static function get(){
        return Empleado::all();
    }
 */
    
    public static function registrar($nombre, $password){
        $aux = new Empleado();
        $aux->name = $nombre;
        $aux->email = $nombre."@europasoluciones.com.ar";
        $aux->password = Hash::make($password);
        $aux->save();
        return $aux;
    }
    
    public function cambiarPassword($password){
        $this->password = Hash::make($password);
        $this->save();
    }
    
    public function verificarPassword($password){
        return Hash::check($password, $this->password);
    }
    
    public static function getEmpleadoSistema(){
        return Empleado::getEmpleadoByName('SISTEMA'); 
    }
    
    public static function getEmpleadoByName($name){
        return Empleado::where('name', $name)->first();
    }
    
    public static function findById($id){
        return Empleado::where('id', $id)->first();
    }
    
    public function clearLocales(){
        $this->EmpleadoLocal()->delete();
    }
    
    public function addLocal($local){
        return EmpleadoLocal::asociarUsuarioLocal($this, $local);
    }
    
    public function getItemsMenu(){
        $ids = EmpleadoItemMenu::getIdsItems($this);
        return ItemMenu::searchById($ids);
    }
    
    public function clearItemsMenu(){
        $this->EmpleadoItemMenu()->delete();
    }
    
    public function addItemMenu($item){
        return EmpleadoItemMenu::asociarUsuarioItem($this, $item);
    }
    
    public static function getAll(){
        return Empleado::with(['EmpleadoLocal', 'EmpleadoLocal.Local', 'EmpleadoItemMenu', 'EmpleadoItemMenu.ItemMenu'])->get();
    }
    
    public function EmpleadoLocal(){
        return $this->hasMany('App\Model\EmpleadoLocal', 'usuario__id', 'id');
    }
    
    public function EmpleadoItemMenu(){
        return $this->hasMany('App\Model\EmpleadoItemMenu', 'usuario__id', 'id');
    }
   
}