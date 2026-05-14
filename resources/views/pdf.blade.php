<!-- pdf.blade.php -->

<!DOCTYPE html>
<html>
	<head>
	<meta charset="utf-8">
		<title></title>
		<link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
		<link href="{{ asset('css/main.css') }}" rel="stylesheet">
 		</head>
 	<body>
 	
 				<div class="watermarkeuropa">
				<img src="{{asset('img/europa_chico.png')}}" width="200px">
			</div>
 		
 		<table border="0">
 			<tr>
 				<td>
 					<img src="{{asset('img/logo_chico.png')}}" width="100px">
 				</td>
 				<td>
 					<h2>{{ $comprobante->TipoDeComprobante->tipo_de_comprobante__nombre_largo }} {{ $comprobante->comprobante__id}}</h2>
 				</td>
 			</tr>
 		</table>
		
		<br>

		
		<h4>Detalle</h4>
		<table class="table table-bordered table-striped">
			<colgroup>
    	    	<col class="col-xs-2">
	        	<col class="col-xs-10">
			</colgroup>
		
			<tbody>
    			<tr>
					<td><b>Fecha emision:</b></td><td>{{ $comprobante->comprobante__fecha_emision }}</td>
    			</tr>
        		<tr>
        			<td><b>Tipo de comprobante:</b></td><td>{{ $comprobante->TipoDeComprobante->tipo_de_comprobante__nombre_largo }}</td>
        		</tr>
    
        		<tr>
        			<td><b>Cliente:</b></td>
        			<td>
        				@if ($comprobante->Cliente)
        					{{ $comprobante->Cliente->entidad__apellido }} {{ $comprobante->Cliente->entidad__nombre }}
        				@else
        					Sin cliente registrado
        				@endif
        			</td>
        		</tr>
        		
        		<tr>
        			<td><b>Total:</b></td>
        			<td>
						<b>$ {{ number_format ( $comprobante->comprobante__neto , 2 , ',' , '.' ) }}</b>
        			</td>
        		</tr>
    			
                 @foreach ($comprobante->MediosDePago as $medioPago)
                <tr>
        			<td><b>{{ $medioPago->MedioDePago->medio_de_pago__nombre }}:</b></td>
        			<td>$ {{ number_format ( $medioPago->medios_de_pago_comprobantes__monto , 2 , ',' , '.' ) }}</td>
        		</tr>
        		@endforeach
			</tbody>
		</table>

		<hr>

		<h4>Articulos</h4>
        <table class="table">
        	<thead>
        		<tr>
        			<th>Articulo</th>
        			<th>Precio unitario</th>
        			<th>Cantidad</th>
        			<th>Total</th>
        		</tr>
        	</thead>
        	<tbody>
        		@foreach ($comprobante->Detalles as $detalle)
        		<tr>	
        			<td>{{ $detalle->comprobante_detalle__observacion}}</td>
        			<td>$ {{ number_format ( $detalle->comprobante_detalle__precio_unitario , 2 , ',' , '.' )}}</td>
        			<td>{{ $detalle->comprobante_detalle__cantidad}}</td>
        			<td>$ {{ number_format ( $detalle->comprobante_detalle__precio_total , 2 , ',' , '.' )}}</td>
        		</tr>
        		@endforeach
        		<tr>
        			<td>&nbsp;</td>
        			<td>&nbsp;</td>
        			<td>&nbsp;</td>
        			<td>&nbsp;</td>
        		</tr>
        		<tr>
        			<td><b>Total:</b></td>
        			<td>&nbsp;</td>
        			<td>&nbsp;</td>
        			<td><b>$ {{ number_format ( $comprobante->comprobante__neto , 2 , ',' , '.' ) }}</b></td>
        		</tr>						
        	</tbody>
    	</table>
	</body>
</html>