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
	require "controladorD.php";

$conexion = NEW accesoclase();//listadoempresascontactos2
$queryVISTAPREV = $conexion->listado_datosreferencias2($identioficador);
 $output .= ' <form  id="ReferenciasComercialesform"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {
     $output .= '

<tr>
<td width="30%"><label>NOMBRE DE LA EMPRESA:</label></td>
<td width="70%"><input type="text" name="NOMBRE_EMPRESA_INFORMACION" value="'.$row["NOMBRE_EMPRESA_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>NOMBRE DE CONTACTO:</label></td>
<td width="70%"><input type="text" name="NOMBRE_CONTACTO_INFORMACION" value="'.$row["NOMBRE_CONTACTO_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>CELULAR:</label></td>
<td width="70%"><input type="text" name="CELULAR_CONTACTO_INFORMACION" value="'.$row["CELULAR_CONTACTO_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>TELÉFONO:</label></td>
<td width="70%"><input type="text" name="TELEFONO_EMPRESA_INFORMACION" value="'.$row["TELEFONO_EMPRESA_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>NÚMERO DE EXTENSIÓN:</label></td>
<td width="70%"><input type="text" name="NUMERO_EXTENSION_INFORMACION" value="'.$row["NUMERO_EXTENSION_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>CORREO DE LA EMPRESA:</label></td>
<td width="70%"><input type="text" name="CORREO_EMPRESA_INFORMACION" value="'.$row["CORREO_EMPRESA_INFORMACION"].'"></td>
</tr> > <tr>
<td width="30%"><label>PÁGINA DE LA EMPRESA:</label></td>
<td width="70%"><input type="text" name="PAGINA_EMPRESA_INFORMACION" value="'.$row["PAGINA_EMPRESA_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>ENVIAR POR IMAIL:</label></td>
<td width="70%"><input type="text" name="referencias_ENVIAR_IMAIL" value="'.$row["referencias_ENVIAR_IMAIL"].'"></td>
</tr> <tr>
<td width="30%"><label>OBSERVACIONES:</label></td>
<td width="70%"><input type="text" name="NOMBRE_EMPRESA_OBSERVACIONES" value="'.$row["NOMBRE_EMPRESA_OBSERVACIONES"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA ÚLTIMA CARGA:</label></td>
<td width="70%"><input  type=»text» readonly=»readonly» name="NOMBRE_EMPRESA_ULTIMA_FECHA" value="'.$row["NOMBRE_EMPRESA_ULTIMA_FECHA"].'"></td>
</tr>
	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickReferenciasComerciales">GUARDAR</button>
			
			<input type="hidden" value="ENVIARReferenciasComerciales"  name="ENVIARReferenciasComerciales"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPReferenciasComerciales" id="IPReferenciasComerciales"/>
			</td>  
        </tr>
     ';
    }
    $output .= '</table></div>

	</form>';
    echo $output;
}
//hDatosCorREFERENCIAS IPReferenciasComerciales ENVIARReferenciasComerciales
?>

<script>
	$(document).ready(function(){


$("#clickReferenciasComerciales").click(function(){
	
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#ReferenciasComercialesform').serialize(),

    beforeSend:function(){  
    $('#mensajeREFERENCIAS').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#dataModal').modal('hide');
			$("#resetreferencias").load(location.href + " #resetreferencias");
			$("#mensajeREFERENCIAS").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeREFERENCIAS").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>