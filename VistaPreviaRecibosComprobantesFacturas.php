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
$queryVISTAPREV = $conexion->listado_RECIBOS2($identioficador);
 $output .= ' <form  id="RecibosComprobantesFacturasform"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {
if($row["INFORMACION_RECIBOS_CLASIFICADO"]!=""){
$urlINFORMACION_RECIBOS_CLASIFICADO = "<a target='_blank'
href='includes/archivos/".$row["INFORMACION_RECIBOS_CLASIFICADO"]."'>Visualizar!</a>";
}else{
$urlINFORMACION_RECIBOS_CLASIFICADO="";
}		
     $output .= '
     <tr>
<tr>
<td width="30%"><label>NOMBRE DEL DOCUMENTO:</label></td>
<td width="70%"><input type="text" name="NOMBRE_RECIBOS_CALSIF" value="'.$row["NOMBRE_RECIBOS_CALSIF"].'"></td>
</tr>

 <tr>
<td width="30%"><label>INFORMACION RECIBOS,COMPROBANTES O FACTURAS:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'INFORMACION_RECIBOS_CLASIFICADO\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="INFORMACION_RECIBOS_CLASIFICADO" type="text" onkeydown="return false" onclick="file_explorer(\'INFORMACION_RECIBOS_CLASIFICADO\');" style="width:250px;" value="'.$row["INFORMACION_RECIBOS_CLASIFICADO"].'" required /> </p> <input type="file" name="INFORMACION_RECIBOS_CLASIFICADO" id="nono"/> <div id="2INFORMACION_RECIBOS_CLASIFICADO"> "'.$urlINFORMACION_RECIBOS_CLASIFICADO.'" </div> </div> </div></td>
</tr> 
<tr>
<td width="30%"><label>OBSERVACIONES:</label></td>
<td width="70%"><input type="text" name="OBSERVACIONES_RECIBOS_CLASI" value="'.$row["OBSERVACIONES_RECIBOS_CLASI"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ÚLTIMA CARGA:</label></td>
<td width="70%"><input  type=»text» readonly=»readonly» name="FECHA_ULTIMA_RECIBOS" value="'.$row["FECHA_ULTIMA_RECIBOS"].'"></td>
</tr> 
	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickComprobantesFacturasform">GUARDAR</button>
			
			<input type="hidden" value="ENVIARComprobantesFacturas"  name="ENVIARComprobantesFacturas"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPComprobantesFacturas" id="IPComprobantesFacturas"/>
			</td>  
        </tr>
     ';
    }
    $output .= '</table></div>

	</form>';
    echo $output;
}
//hDatosCorRECIBOS ENVIARComprobantesFacturas IPComprobantesFacturas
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
	        form_data.append("IPComprobantesFacturas",  $("#IPComprobantesFacturas").val());
	        $.ajax({
	            type: 'POST',
	            url: 'datosEPC/controladorD.php',
				  dataType: "html",
	            contentType: false,
	            processData: false,
	            data: form_data,
 beforeSend: function() {
$('#2'+nombre).html('<p style="color:green;">Cargando archivo!</p>');
$('#respuestaser').html('<p style="color:green;">Actualizado!</p>');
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


$("#clickComprobantesFacturasform").click(function(){
	
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#RecibosComprobantesFacturasform').serialize(),

    beforeSend:function(){  
    $('#mensajeDOCURECIBOS').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#dataModal').modal('hide');
			$("#resetRECIBOSCYF").load(location.href + " #resetRECIBOSCYF");
			$("#mensajeDOCURECIBOS").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeDOCURECIBOS").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>