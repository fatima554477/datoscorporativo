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
$queryVISTAPREV = $conexion->Listado_producto_servicios2($identioficador);
 $output .= ' <form  id="PRODSERVform"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {
     $output .= '

<tr>
<td width="30%"><label>CIUDAD DONDE SE OTORGA: </label></td>
<td width="70%"><input type="text" name="CSERV_INFORMACION" value="'.$row["CSERV_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>PAÍS DONDE SE OTORGA: </label></td>
<td width="70%"><input type="text" name="PAIS_OTORGA_INFORMACION_" value="'.$row["PAIS_OTORGA_INFORMACION_"].'"></td>
</tr> <tr>
<td width="30%"><label>PRODUCTO O SERVICIO:</label></td>
<td width="70%"><input type="text" name="PRODUCTO_INFORMACION_" value="'.$row["PRODUCTO_INFORMACION_"].'"></td>
</tr> <tr>
<td width="30%"><label>OBSERVACIONES:</label></td>
<td width="70%"><input type="text" name="CSERV_OBSERVACIONES" value="'.$row["CSERV_OBSERVACIONES"].'"></td>
</tr> <tr>
<td width="30%"><label> FECHA  DE ÚLTIMA CARGA:</label></td>
<td width="70%"><input type=»text» readonly=»readonly» name="CSERV_FECHA_ULTIMA_CARGA" value="'.$row["CSERV_FECHA_ULTIMA_CARGA"].'"></td>
</tr>
	
	
	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickPRODSERV2">GUARDAR</button>
			
			<input type="hidden" value="ENVIARPRODSERV2"  name="ENVIARPRODSERV2"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPPRODSERV2" id="IPPRODSERV2"/>
			</td>  
        </tr>
     ';
    }
    $output .= '</table></div>

	</form>';
    echo $output;
}
//hDatosCorpservicios ENVIARPRODSERV2 IPPRODSERV2
?>

<script>
	$(document).ready(function(){


$("#clickPRODSERV2").click(function(){
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#PRODSERVform').serialize(),
    beforeSend:function(){  
    $('#mensajePRODUCTOSERVICIO').html('cargando'); 
    }, 	
    success:function(data){
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
			$('#dataModal').modal('hide');
			$("#resetProdServ").load(location.href + " #resetProdServ");
			$("#mensajePRODUCTOSERVICIO").html("<span id='ACTUALIZADO' >"+data+"</span>");
			}else{
			$("#mensajePRODUCTOSERVICIO").html(data);
		}
    }  
   });
   
});

		});
		
	</script>