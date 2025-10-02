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
$queryVISTAPREV = $conexion->listado_DATOSCORPFISCAL2($identioficador);
 $output .= ' <form  id="DatosCorpfiscal22form"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {
     $output .= '
 <tr>
<td width="30%"><label>EDIFICIO:</label></td>
<td width="70%"><input type="text" name="ED_INFORMACION" value="'.$row["ED_INFORMACION"].'"></td>
</tr> 
 <tr>
<td width="30%"><label>CALLE:</label></td>
<td width="70%"><input type="text" name="CA_INFORMACION" value="'.$row["CA_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>NÚMERO EXTERIOR:</label></td>
<td width="70%"><input type="text" name="NE_INFORMACION" value="'.$row["NE_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>NÚMERO INTERIOR:</label></td>
<td width="70%"><input type="text" name="NI_INFORMACION" value="'.$row["NI_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>NÚMERO DE OFICINA:</label></td>
<td width="70%"><input type="text" name="NDO_INFORMACION" value="'.$row["NDO_INFORMACION"].'"></td>
</tr> > <tr>
<td width="30%"><label>COLONIA:</label></td>
<td width="70%"><input type="text" name="COL_INFORMACION" value="'.$row["COL_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>ALCALDÍA:</label></td>
<td width="70%"><input type="text" name="AL_INFORMACION" value="'.$row["AL_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>C.P:</label></td>
<td width="70%"><input type="text" name="CP_INFORMACION" value="'.$row["CP_INFORMACION"].'"></td>
</tr> > <tr>
<td width="30%"><label>CIUDAD:</label></td>
<td width="70%"><input type="text" name="CIU_INFORMACION" value="'.$row["CIU_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>ESTADO:</label></td>
<td width="70%"><input type="text" name="ES_INFORMACION" value="'.$row["ES_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>PAÍS:</label></td>
<td width="70%"><input type="text" name="PA_INFORMACION" value="'.$row["PA_INFORMACION"].'"></td>
</tr> > <tr>
<td width="30%"><label>UBICACIÓN EN EL MAPA: </label></td>
<td width="70%"><input type="text" name="P_UBICACION_MAPA_EPC" value="'.$row["P_UBICACION_MAPA_EPC"].'"></td>
</tr> <tr>
<td width="30%"><label>TELÉFONO 1:</label></td>
<td width="70%"><input type="text" name="TEL_INFORMACION" value="'.$row["TEL_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>TELÉFONO 2:</label></td>
<td width="70%"><input type="text" name="TEL2_INFORMACION" value="'.$row["TEL2_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>WHATSAPP:</label></td>
<td width="70%"><input type="text" name="WHA_INFORMACION" value="'.$row["WHA_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>PÁGINA WEB:</label></td>
<td width="70%"><input type="text" name="PAG_INFORMACION" value="'.$row["PAG_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>NOMBRE DE LA APP:</label></td>
<td width="70%"><input type="text" name="NAP_INFORMACION" value="'.$row["NAP_INFORMACION"].'"></td>
</tr> <tr>
<td width="30%"><label>OBSERVACIONES:</label></td>
<td width="70%"><input type="text" name="ED_OBSERVACIONES" value="'.$row["ED_OBSERVACIONES"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ÚLTIMA CARGA:</label></td>
<td width="70%"><input type=»text» readonly=»readonly» name="ED_FECHA_ULTIMA_CARGA" value="'.$row["ED_FECHA_ULTIMA_CARGA"].'"> </td>
</tr>
	
	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickhhDatosCorpfiscal22">GUARDAR</button>
			
			<input type="hidden" value="ENVIARDatosCorpfiscal22"  name="ENVIARDatosCorpfiscal22"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPDatosCorpfiscal22" id="IPDatosCorpfiscal22"/>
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


$("#clickhhDatosCorpfiscal22").click(function(){
	
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#DatosCorpfiscal22form').serialize(),

    beforeSend:function(){  
    $('#mensajeDEDIRECCIONF').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){

			$('#dataModal').modal('hide');
			$("#resetDATOSCORPFISCAL1").load(location.href + " #resetDATOSCORPFISCAL1");
			$("#mensajeDEDIRECCIONF").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeDEDIRECCIONF").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>