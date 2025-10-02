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

$conexion = NEW colaboradores();
$queryVISTAPREV = $conexion->listadoCARGAMASIVAM2($identioficador);



 $output .= ' 
 <div id="respuestaser"></div>
 <form  id="CARGAMASIVAform2" > 
      <div class="table-responsive">  
           <table class="table table-bordered">';
		   while($row = mysqli_fetch_array($queryVISTAPREV))
		   {
			   
$querycontrasnombre = $conexion->listadoCARGAMASIVAMnombre($row['CM_NOMBRE']);	$row4 = mysqli_fetch_array($querycontrasnombre);

			   if($row["I_FOTOS"]!=""){$urlI_FOTOS =  "<a target='_blank' href='includes/archivos/".$row["I_FOTOS"]."'>Visualizar!</a>"; 
			   }	else{
				   
				   $urlI_FOTOS = "";
				   
			   }
			   
			$output .= '
			
			

<tr>
<td width="30%"><label>NOMBRE COMPLETO:</label></td>
<td width="70%">'.$row4["NOMBRE_1"].' '.$row4["APELLIDO_PATERNO"].' '.$row4["APELLIDO_MATERNO"].'</td>
</tr> 

<tr>
<td width="30%"><label>DEPARTAMENTO:</label></td>
<td width="70%">'.$row["DEPARTAMENTO"].'</td>
</tr> 

<tr>
<td width="30%"><label>ARTÍCULO:</label></td>
<td width="70%"><input type="text" name="CM_ARTICULO" value="'.$row["CM_ARTICULO"].'"></td>
</tr> <tr>
<td width="30%"><label>CANTIDAD:</label></td>
<td width="70%"><input type="text" name="CM_CANTIDAD" value="'.$row["CM_CANTIDAD"].'"></td>
</tr> <tr>
<td width="30%"><label>MARCA:</label></td>
<td width="70%"><input type="text" name="CM_MARCA" value="'.$row["CM_MARCA"].'"></td>
</tr> <tr>
<td width="30%"><label>MODELO:</label></td>
<td width="70%"><input type="text" name="CM_NODELO" value="'.$row["CM_NODELO"].'"></td>
</tr> <tr>
<td width="30%"><label>NÚMERO DE SERIE:</label></td>
<td width="70%"><input type="text" name="CM_NO_SERIE" value="'.$row["CM_NO_SERIE"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ENTREGA:</label></td>
<td width="70%"><input type="date" name="CM_FECHA_ENTREGA" value="'.$row["CM_FECHA_ENTREGA"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE DEVOLUCIÓN:</label></td>
<td width="70%"><input type="date" name="CM_FECHA_DEVOLUCION" value="'.$row["CM_FECHA_DEVOLUCION"].'"></td>
</tr> <tr>
<td width="30%"><label>OBSERVACIONES:</label></td>
<td width="70%"><input type="text" name="CM_OBSERVACIONES" value="'.$row["CM_OBSERVACIONES"].'"></td>
</tr> 


		
        <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviarCARGAMM22">GUARDAR</button>
			
			<input type="hidden" value="ICARGAMM2"  name="ICARGAMM2"/>
			<input type="hidden" value="'.$row["id"].'"  name="IpCARGAMM2" id="IpCARGAMM2"/>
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

	$(document).ready(function(){


$("#enviarCARGAMM22").click(function(){
	
   $.ajax({  
    url:"colaboradores/controlador.php",
    method:"POST",  
    data:$('#CARGAMASIVAform2').serialize(),

    beforeSend:function(){  
    $('#mensajeINVENTARIOG').html('cargando'); 
    }, 	
    success:function(data){
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
			$('#dataModal').modal('hide');
			$("#reseteateCARGAMM").load(location.href + " #reseteateCARGAMM");
			}else{
			$("#respuestaser").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>