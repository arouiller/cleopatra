<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;

use Carbon\Carbon;

use App\DataBase\TiendaNube;

class TiendaNubeController extends Controller
{
	
	   public function __construct()
   {
   }


public function exportCsv(Request $request)
{
   $fileName = 'export.csv';
   $records = TiendaNube::all();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('Identificador de URL','Nombre','CategorÃ­as','Nombre de propiedad 1','Valor de propiedad 1','Nombre de propiedad 2','Valor de propiedad 2','Nombre de propiedad 3','Valor de propiedad 3','Precio','Precio promocional','Peso (kg)','Stock','SKU','CÃ³digo de barras','Mostrar en tienda','EnvÃ­o sin cargo','DescripciÃ³n','Tags','TÃ­tulo para SEO','DescripciÃ³n para SEO','Marca','Producto FÃ­sico','MPN','Sexo','Rango de edad');

        $callback = function() use($records, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($records as $record) {
                $row['identificador_de_url']  = $record->identificador_de_url;
                $row['nombre']    = $record->nombre;
                $row['categorias']    = $record->categorias;
                $row['nombre_de_propiedad_1']  = $record->nombre_de_propiedad_1;
                $row['valor_de_propiedad_1']  = $record->valor_de_propiedad_1;
                $row['nombre_de_propiedad_2']  = $record->nombre_de_propiedad_2;
                $row['valor_de_propiedad_2']  = $record->valor_de_propiedad_2;
                $row['nombre_de_propiedad_3']  = $record->nombre_de_propiedad_3;
                $row['valor_de_propiedad_3']  = $record->valor_de_propiedad_3;
				$row['precio']  = $record->precio;
				$row['precio_promocional']  = $record->precio_promocional;
				$row['peso_kg']  = $record->peso_kg;
				$row['stock']  = $record->stock;
				$row['sku']  = $record->sku;
				$row['codigo_de_barras']  = $record->codigo_de_barras;
				$row['mostrar_en_tienda']  = $record->mostrar_en_tienda;
				$row['envio_sin_cargo']  = $record->envio_sin_cargo;
				$row['descripcion']  = $record->descripcion;
				$row['tags']  = $record->tags;
				$row['titulo_para_seo']  = $record->titulo_para_seo;
				$row['descripcion_para_seo']  = $record->descripcion_para_seo;
				$row['marca']  = $record->marca;
				$row['producto_fisico']  = $record->producto_fisico;
				$row['mpn']  = $record->mpn;
				$row['sexo']  = $record->sexo;
				$row['rango_de_edad']  = $record->rango_de_edad;

                fputcsv($file, array(
				$row['identificador_de_url'], 
				$row['nombre'], 
				$row['categorias'], 
				$row['nombre_de_propiedad_1'], 
				$row['valor_de_propiedad_1'],
				$row['nombre_de_propiedad_2'], 
				$row['valor_de_propiedad_2'],
				$row['nombre_de_propiedad_3'], 
				$row['valor_de_propiedad_3'],
				$row['precio'],
				$row['precio_promocional'],
				$row['peso_kg'],
				$row['stock'],
				$row['sku'],
				$row['codigo_de_barras'],
				$row['mostrar_en_tienda'],
				$row['envio_sin_cargo'],
				$row['descripcion'],
				$row['tags'],
				$row['titulo_para_seo'],
				$row['descripcion_para_seo'],
				$row['marca'],
				$row['producto_fisico'],
				$row['mpn'],
				$row['sexo'],
				$row['rango_de_edad']
				
				));
            }

            fclose($file);
        };
			
		#return  response()->download('/home/u582091346/public_html/versiones/2.0.8/app/Http/Controllers/VentasController.php', 200, $headers);
        return response()->stream($callback, 200, $headers);
			
    }
}


