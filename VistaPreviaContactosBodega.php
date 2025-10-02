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
$queryVISTAPREV = $conexion->listado_DATOSCONTACTOSBODE2($identioficador);
 $output .= ' <form  id="DATOSCONTACTOSBODEform"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {
     $output .= '
  <tr>
<td width="30%"><label>BODEGA:</label></td>
<td width="70%"><input type="text" name="BODEGA_INFORMACION" value="'.$row["BODEGA_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>NOMBRE:</label></td>
<td width="70%"><input type="text" name="NOMBODE_INFORMACION" value="'.$row["NOMBODE_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>CELULAR:</label></td>
<td width="70%"><input type="text" name="CELBODE_INFORMACION" value="'.$row["CELBODE_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>MAIL:</label></td>
<td width="70%"><input type="text" name="MAILBODE_INFORMACION" value="'.$row["MAILBODE_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>NÚMERO DE EXTENSIÓN:</label></td>
<td width="70%"><input type="text" name="NEXBODE_INFORMACION" value="'.$row["NEXBODE_INFORMACION"].'"></td>
</tr>
<tr>
<td width="30%"><label>OBSERVACI0NES:</label></td>
<td width="70%"><input type="text" name="BODECONT_OBSERVACI0NES" value="'.$row["BODECONT_OBSERVACI0NES"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ÚLTIMA CARGA</label></td>
<td width="70%"><input type=»text» readonly=»readonly» name="BODE_FECHA_ULTIMA_CARGA" value="'.$row["BODE_FECHA_ULTIMA_CARGA"].'"></td>
</tr> 

	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickDATOSCONTACTOSBODE">GUARDAR</button>
			
			<input type="hidden" value="ENVIARDATOSCONTACTOSBODE"  name="ENVIARDATOSCONTACTOSBODE"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPDATOSCONTACTOSBODE" id="IPDATOSCONTACTOSBODE"/>
			</td>  
        </tr>
     ';
    }
//hDatosBODEGASCONTACTOS ENVIARDATOSCONTACTOSBODE IPDATOSCONTACTOSBODE
    $output .= '</table></div>

	</form>';
    echo $output;
}
//hDatosbancarios IPDATOSBANCARIOS ENVIARDATOSBANCARIOS2
/*( [EPC_TIPO_DE_MONEDA_OBSERVACIONES] => bs [EPC_TIPO_DE_MONEDA_FECHA_ULTIMA] => 2023-05-03 [EPC_TIPO_DE_MONEDA] => SELECCIONA UNA OPCION [INSTITUCION_INFORMACION] => fgbbg [NUMEROCUENTA_INFORMACION] => fbg [CLABE_INFORMACION] => sb [IBAN_INFORMACION] => sbg [SWIFT_INFORMACION] => sb [SUCURSAL_INFORMACION] => werwerew [hDatosbancarios] => hDatosbancarios [bancarios_ENVIAR_IMAIL] => ) creando insert into
*/
?>

<script>
	$(document).ready(function(){


$("#clickDATOSCONTACTOSBODE").click(function(){
	
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#DATOSCONTACTOSBODEform').serialize(),

    beforeSend:function(){  
    $('#mensajeBODEGASCONTACTOS').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#dataModal').modal('hide');
			$("#resetDATOSCONTACTOSBODE").load(location.href + " #resetDATOSCONTACTOSBODE");
			$("#mensajeBODEGASCONTACTOS").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeBODEGASCONTACTOS").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>