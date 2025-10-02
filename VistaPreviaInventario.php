<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    }  
//select.php  CONTRASENA_DE1
$identioficador = isset($_POST["personal_id"])?$_POST["personal_id"]:'';
if($identioficador != '')
{
 $output = '';
	require "controlador.php";

$conexion = NEW inventario();
$queryVISTAPREV = $conexion->listadoINVENTARIO2($identioficador);
 $output .= ' 
 <div id="respuestaser"></div>
 <form  id="INVENTARIOform2" > 
      <div class="table-responsive">  
           <table class="table table-bordered">';
		   while($row = mysqli_fetch_array($queryVISTAPREV))
		   {
			   
			   if($row["I_FOTOS"]!=""){$urlI_FOTOS =  "<a target='_blank' href='includes/archivos/".$row["I_FOTOS"]."'>Visualizar!</a>"; 
			   }	else{
				   
				   $urlI_FOTOS = "";
				   
			   }
			   
			   
				   if($row["CODIGO_QR"]!=""){$urlCODIGO_QR =  "<a target='_blank' href='includes/archivos/".$row["CODIGO_QR"]."'>Visualizar!</a>"; 
			   }	else{
				   
				   $URLCODIGO_QR= "";
				   
			   }
			   if($row["I_FACTURA1"]!=""){$URLI_FACTURA1 =  "<a target='_blank' href='includes/archivos/".$row["I_FACTURA1"]."'>Visualizar!</a>"; 
			   }	else{
				   
				   $URLI_FACTURA1 = "";
				   
			   }
	   
			$output .= '
	 
<tr>
<td width="30%"><label>NUMERO</label></td>
<td width="70%"><input type="text" name="I_NUMERO" value="'.$row["I_NUMERO"].'"></td>
</tr> <tr>
<td width="30%"><label>CATEGORIA</label></td>
<td width="70%"><input type="text" name="I_CATEGORIA" value="'.$row["I_CATEGORIA"].'"></td>
</tr> <tr>
<tr>  
<td width="30%"><label>FOTOS</label></td>  
<td width="70%">


<div class="col-md-6">

<div id="drop_file_zone" ondrop="upload_file(event,\'I_FOTOS\')" ondragover="return false" style="width:300px;">
<p>Suelta aquí o busca tu archivo</p>
<p><input class="form-control form-control-sm" id="I_FOTOS" type="text" onkeydown="return false" onclick="file_explorer(\'I_FOTOS\');" style="width:250px;" VALUE="'.$row["I_FOTOS"] .' " required /></p>
<input type="file" name="I_FOTOS" id="nono"/>
<div id="2I_FOTOS">
'.$urlI_FOTOS.'

</div>
</div>	
</div>

</td>  
</tr>
<td width="30%"><label>CODIGO QR</label></td>  
<td width="70%">


<div class="col-md-6">

<div id="drop_file_zone" ondrop="upload_file(event,\'CODIGO_QR\')" ondragover="return false" style="width:300px;">
<p>Suelta aquí o busca tu archivo</p>
<p><input class="form-control form-control-sm" id="CODIGO_QR" type="text" onkeydown="return false" onclick="file_explorer(\'CODIGO_QR\');" style="width:250px;" VALUE="'.$row["CODIGO_QR"] .' " required /></p>
<input type="file" name="CODIGO_QR" id="nono"/>
<div id="2CODIGO_QR">
'.$urlCODIGO_QR.'

</div>
</div>	
</div>

</td>  
</tr>
<td width="30%"><label>ARTICULO</label></td>
<td width="70%"><input type="text" name="I_ARTICULO" value="'.$row["I_ARTICULO"].'"></td>
</tr> <tr>
<td width="30%"><label>METROS</label></td>
<td width="70%"><input type="text" name="I_METROS" value="'.$row["I_METROS"].'"></td>
</tr> <tr>
<td width="30%"><label>PIEZAS</label></td>
<td width="70%"><input type="text" name="I_PIEZAS" value="'.$row["I_PIEZAS"].'"></td>
</tr> <tr>
<td width="30%"><label>LITROS</label></td>
<td width="70%"><input type="text" name="I_LITROS" value="'.$row["I_LITROS"].'"></td>
</tr> <tr>
<td width="30%"><label>COLOR</label></td>
<td width="70%"><input type="text" name="I_COLOR" value="'.$row["I_COLOR"].'"></td>
</tr> <tr>
<td width="30%"><label>MARCA</label></td>
<td width="70%"><input type="text" name="I_MARCA" value="'.$row["I_MARCA"].'"></td>
</tr> <tr>
<td width="30%"><label>SUB MARCA</label></td>
<td width="70%"><input type="text" name="I_SUB_MARCA" value="'.$row["I_SUB_MARCA"].'"></td>
</tr> <tr>
<td width="30%"><label>MODELO</label></td>
<td width="70%"><input type="text" name="I_MODELO" value="'.$row["I_MODELO"].'"></td>
</tr> <tr>
<td width="30%"><label>NUMERO DE SERIE</label></td>
<td width="70%"><input type="text" name="I_NUMERO_SERIE" value="'.$row["I_NUMERO_SERIE"].'"></td>
</tr> <tr>
<td width="30%"><label>CARACTERISTICAS 1</label></td>
<td width="70%"><input type="text" name="I_CARACTERISTICAS1" value="'.$row["I_CARACTERISTICAS1"].'"></td>
</tr> <tr>
<td width="30%"><label>CARACTERISTICAS 2</label></td>
<td width="70%"><input type="text" name="I_CARACTERISTICAS2" value="'.$row["I_CARACTERISTICAS2"].'"></td>
</tr> <tr>
<td width="30%"><label>CARACTERISTICAS 3</label></td>
<td width="70%"><input type="text" name="I_CARACTERISTICAS3" value="'.$row["I_CARACTERISTICAS3"].'"></td>
</tr> <tr>
<td width="30%"><label>CARACTERISTICAS 4</label></td>
<td width="70%"><input type="text" name="I_CARACTERISTICAS4" value="'.$row["I_CARACTERISTICAS4"].'"></td>
</tr> <tr>
<td width="30%"><label>CARACTERISTICAS 5</label></td>
<td width="70%"><input type="text" name="I_CARACTERISTICAS5" value="'.$row["I_CARACTERISTICAS5"].'"></td>
</tr> <tr>
<td width="30%"><label>OBSERVACIONES</label></td>
<td width="70%"><input type="text" name="I_OBSERVACIONES" value="'.$row["I_OBSERVACIONES"].'"></td>
</tr> <tr>
<td width="30%"><label>STATUS</label></td>
<td width="70%"><input type="text" name="I_STATUS" value="'.$row["I_STATUS"].'"></td>
</tr> <tr>
<td width="30%"><label>SE VE?</label></td>
<td width="70%"><input type="text" name="I_SEVE" value="'.$row["I_SEVE"].'"></td>
</tr> <tr>
<td width="30%"><label>NO SE VE?</label></td>
<td width="70%"><input type="text" name="I_NOSEVE" value="'.$row["I_NOSEVE"].'"></td>
</tr> <tr>
<td width="30%"><label>BODEGA</label></td>
<td width="70%"><input type="text" name="I_BODEGA" value="'.$row["I_BODEGA"].'"></td>
</tr> <tr>
<td width="30%"><label>CANTIDAD EN BODEGA</label></td>
<td width="70%"><input type="text" name="I_CANTIDAD_BODEGA" value="'.$row["I_CANTIDAD_BODEGA"].'"></td>
</tr> <tr>
<td width="30%"><label>CANTIDAD REQUERIDA</label></td>
<td width="70%"><input type="text" name="I_CANTIDAD_REQUERIDA" value="'.$row["I_CANTIDAD_REQUERIDA"].'"></td>
</tr> <tr>
<td width="30%"><label>CANTIDAD DESPUES DE SALIDA</label></td>
<td width="70%"><input type="text" name="I_CANTIDAD_DESPUES_SALIDA" value="'.$row["I_CANTIDAD_DESPUES_SALIDA"].'"></td>
</tr> <tr>
<td width="30%"><label>SOLICITANTE</label></td>
<td width="70%"><input type="text" name="I_SOLICITANTE" value="'.$row["I_SOLICITANTE"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE SOLICITUD</label></td>
<td width="70%"><input type="date" name="I_FECHA_DE_SOLICITUD" value="'.$row["I_FECHA_DE_SOLICITUD"].'"></td>
</tr> <tr>
<td width="30%"><label>QUIEN ENTREGA</label></td>
<td width="70%"><input type="text" name="I_QUIEN_ENTREGA" value="'.$row["I_QUIEN_ENTREGA"].'"></td>
</tr> <tr>
<td width="30%"><label>QUIEN RECIBE</label></td>
<td width="70%"><input type="text" name="I_QUIEN_RECIBE2" value="'.$row["I_QUIEN_RECIBE2"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA ENTREGA</label></td>
<td width="70%"><input type="date" name="I_FECHA_ENTREGA" value="'.$row["I_FECHA_ENTREGA"].'"></td>
</tr> <tr>
<td width="30%"><label>HORA ENTREGA</label></td>
<td width="70%"><input type="time" name="I_HORA_ENTREGA" value="'.$row["I_HORA_ENTREGA"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DEVOLUCION</label></td>
<td width="70%"><input type="date" name="I_FECHA_DEVOLUCION" value="'.$row["I_FECHA_DEVOLUCION"].'"></td>
</tr> <tr>
<td width="30%"><label>HORA DEVOLUCION</label></td>
<td width="70%"><input type="time" name="I_HORA_DEVOLUCION" value="'.$row["I_HORA_DEVOLUCION"].'"></td>
</tr> <tr>
<td width="30%"><label>QUIEN DEVUELVE</label></td>
<td width="70%"><input type="text" name="I_QUIEN_DEVUELVE" value="'.$row["I_QUIEN_DEVUELVE"].'"></td>
</tr> <tr>
<td width="30%"><label>QUIEN RECIBE</label></td>
<td width="70%"><input type="text" name="I_QUIEN_RECIBE" value="'.$row["I_QUIEN_RECIBE"].'"></td>
</tr> <tr>
<td width="30%"><label>NUMERO EVENTO</label></td>
<td width="70%"><input type="text" name="I_NUMERO_EVENTO" value="'.$row["I_NUMERO_EVENTO"].'"></td>
</tr> <tr>
<td width="30%"><label>TOTAL DIAS</label></td>
<td width="70%"><input type="text" name="I_TOTAL_DIAS" value="'.$row["I_TOTAL_DIAS"].'"></td>
</tr> <tr>
<td width="30%"><label>RAZON_SOCIAL PROVEEDOR</label></td>
<td width="70%"><input type="text" name="I_RAZON_SOCIAL_PROVEEDOR" value="'.$row["I_RAZON_SOCIAL_PROVEEDOR"].'"></td>
</tr> <tr>
<td width="30%"><label>NOMBRE PROVEEDOR</label></td>
<td width="70%"><input type="text" name="I_NOMBRE_PROVEEDOR" value="'.$row["I_NOMBRE_PROVEEDOR"].'"></td>
</tr> <tr>
<td width="30%"><label>TELEFONO DE PROVEEDOR</label></td>
<td width="70%"><input type="text" name="I_TEL_PROVEEDOR" value="'.$row["I_TEL_PROVEEDOR"].'"></td>
</tr> <tr>
<td width="30%"><label>CEL PROVEEDOR</label></td>
<td width="70%"><input type="text" name="I_CEL_PROVEEDOR" value="'.$row["I_CEL_PROVEEDOR"].'"></td>
</tr> <tr>
<td width="30%"><label>DIRECCION PROVEEDOR</label></td>
<td width="70%"><input type="text" name="I_DIRECCION_PROVEEDOR" value="'.$row["I_DIRECCION_PROVEEDOR"].'"></td>
</tr> <tr>
<td width="30%"><label>PRECIO</label></td>
<td width="70%"><input type="text" name="I_PRECIO1" value="'.$row["I_PRECIO1"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA COMPRA</label></td>
<td width="70%"><input type="date" name="I_FECHA_COMPRA" value="'.$row["I_FECHA_COMPRA"].'"></td>
</tr> <tr>
<td width="30%"><label>FACTURA</label></td>  
<td width="70%">


<div class="col-md-6">

<div id="drop_file_zone" ondrop="upload_file(event,\'I_FACTURA1\')" ondragover="return false" style="width:300px;">
<p>Suelta aquí o busca tu archivo</p>
<p><input class="form-control form-control-sm" id="I_FACTURA1" type="text" onkeydown="return false" onclick="file_explorer(\'I_FACTURA1uuuuuuut\');" style="width:250px;" VALUE="'.$row["I_FACTURA1"] .' " required /></p>
<input type="file" name="I_FACTURA1" id="nono"/>
<div id="2I_FACTURA1">
'.$urlI_FACTURA1.'

</div>
</div>	
</div>

</td>  
</tr>
<td width="30%"><label>PAGADO CON</label></td>
<td width="70%"><input type="text" name="I_PAGADO_CON" value="'.$row["I_PAGADO_CON"].'"></td>
</tr> <tr>
<td width="30%"><label>FACTURA A NOMBRE DE</label></td>
<td width="70%"><input type="text" name="I_FACTURA_A_NOMBRE" value="'.$row["I_FACTURA_A_NOMBRE"].'"></td>



		
        <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviarINVENTARIO2">GUARDAR</button>
			
			<input type="hidden" value="IINVENTARIO2"  name="IINVENTARIO2"/>
			<input type="hidden" value="'.$row["id"].'"  name="IpINVENTARIO" id="IpINVENTARIO"/>
			</td>  
        </tr>		
		
     ';
    }
    $output .= '</table></div>

	</form>';
    echo $output;
}
?>

  
<script>

	var fileobj;
	function upload_file(e,name) {
	    e.preventDefault();
	    fileobj = e.dataTransfer.files[0];
	    ajax_file_upload1(fileobj,name);
	}
	 
	function file_explorer(name) {
	    document.getElementsByName(name)[0].click();
	    document.getElementsByName(name)[0].onchange = function() {
	        fileobj = document.getElementsByName(name)[0].files[0];
	        ajax_file_upload1(fileobj,name);
	    };
	}

	function ajax_file_upload1(file_obj,nombre) {  
	    if(file_obj != undefined) {
	        var form_data = new FormData();                  
	        form_data.append(nombre, file_obj);
	        form_data.append("IpMATERIAL",  $("#IpMATERIAL").val());
	        $.ajax({
	            type: 'POST',
	            url: 'colaboradores/controlador.php',
				  dataType: "html",
	            contentType: false,
	            processData: false,
	            data: form_data,
 beforeSend: function() {
$('#2'+nombre).html('<p style="color:green;">Cargando archivo!</p>');
$('#mensajeMEASIGNADO12').html('<p style="color:green;">Actualizado!</p>');
    },				
	            success:function(response) {

if($.trim(response) == 2 ){

$('#2'+nombre).html('<p style="color:red;">Error, archivo diferente a PDF, JPG o GIF.</p>');
$('#'+nombre).val("");
}else{
$('#'+nombre).val(response);
$('#2'+nombre).html('<a target="_blank" href="includes/archivos/'+$.trim(response)+'">Visualizar!</a>');	
}

	            }
	        });
	    }
	}







	$(document).ready(function(){


$("#enviarINVENTARIO2").click(function(){
	
   $.ajax({  
    url:"colaboradores/controlador.php",
    method:"POST",  
    data:$('#INVENTARIOform2').serialize(),

    beforeSend:function(){  
    $('#mensajeINVENTARIOG').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#dataModal').modal('hide');
			$("#reseteateINVENTARIO").load(location.href + " #reseteateINVENTARIO");
			$("#mensajeINVENTARIOG").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeINVENTARIOG").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>