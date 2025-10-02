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

$conexion = NEW accesoclase();
$queryVISTAPREV = $conexion->listado_presentacion2($identioficador);
 $output .= ' <form  id="PRESENTACIONESform33"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {
		if($row["PRESENTACION_ARCHIVO"]!=""){
$urlPRESENTACION_ARCHIVO = "<a target='_blank'
href='includes/archivos/".$row["PRESENTACION_ARCHIVO"]."'>Visualizar!</a>";
}else{
$urlPRESENTACION_ARCHIVO="";
}
     $output .= '
 <tr>
<td width="30%"><label>NOMBRE DE LA PRESENTACIÓN:</label></td>
<td width="70%"><input type="text" name="PRESENTACION_NOMBRE" value="'.$row["PRESENTACION_NOMBRE"].'"></td>
</tr>
<tr>
<td width="30%"><label>EMPRESA A LA QUE SE LE ENVÍA:</label></td>
<td width="70%"><input type="text" name="PRESENTACION_EMPRESA" value="'.$row["PRESENTACION_EMPRESA"].'"></td>
</tr>
<tr>
<td width="30%"><label>PRESENTACION:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'PRESENTACION_ARCHIVO\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="PRESENTACION_ARCHIVO" type="text" onkeydown="return false" onclick="file_explorer(\'PRESENTACION_ARCHIVO\');" style="width:250px;" value="'.$row["PRESENTACION_ARCHIVO"].'" required /> </p> <input type="file" name="PRESENTACION_ARCHIVO" id="nono"/> <div id="2PRESENTACION_ARCHIVO"> '.$urlPRESENTACION_ARCHIVO.'</div> </div> </div></td>
</tr>
<tr>
<td width="30%"><label>FECHA DE ENVIO DE CORREO:</label></td>
<td width="70%"><input type="text" name="PRESENTACION_FECHA" value="'.$row["PRESENTACION_FECHA"].'"></td>
</tr>
<tr>
<td width="30%"><label>NOMBRES DE LAS PERSONAS A LAS <br> QUE SE LES ENVIO EL CORREO:</label></td>
<td width="70%"><input type="text" name="PRESENTACION_PERSONAS" value="'.$row["PRESENTACION_PERSONAS"].'"></td>
</tr>

<tr>
<td width="30%"><label>CORREOS A LOS QUE SE LES ENVIO:</label></td>
<td width="70%"><input type="text" name="PRESENTACION_CORREOS" value="'.$row["PRESENTACION_CORREOS"].'"></td>
</tr>

<tr>
<td width="30%"><label>OBSERVACIONES:</label></td>
<td width="70%"><input type="text" name="PRE_OBSERVACIONES" value="'.$row["PRE_OBSERVACIONES"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ÚLTIMA CARGA:</label></td>
<td width="70%"><input  type=»text» readonly=»readonly» name="FECHA_ULTIMA_CARGA_PRE" value="'.$row["FECHA_ULTIMA_CARGA_PRE"].'"></td>
</tr>
	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickpre">GUARDAR</button>
			
			<input type="hidden" value="ENVIARpresentacion"  name="ENVIARpresentacion"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPpresentaciones" id="IPpresentaciones"/>
			</td>  
        </tr>
     ';
    }
    $output .= '</table></div>

	</form>';
    echo $output;
}
//enviardocuclasif ENVIARDATOSBANCARIOS2 IPDATOSBANCARIOS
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
	        form_data.append("IPpresentaciones",  $("#IPpresentaciones").val());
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


$("#clickpre").click(function(){
	
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#PRESENTACIONESform33').serialize(),

    beforeSend:function(){  
    $('#mensajePRESENTACIONES').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#dataModal').modal('hide');
			$("#resetpresentacion").load(location.href + " #resetpresentacion");
			$("#mensajePRESENTACIONES").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajePRESENTACIONES").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>