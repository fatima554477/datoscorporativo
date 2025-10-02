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
$queryVISTAPREV = $conexion->listado_docuclasificados2($identioficador);
 $output .= ' <form  id="DOCTOCLASIFICADOSform"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {
		if($row["INFORMACION_DOCUMEBTO_CLASIFICADO"]!=""){
$urlINFORMACION_DOCUMEBTO_CLASIFICADO = "<a target='_blank'
href='includes/archivos/".$row["INFORMACION_DOCUMEBTO_CLASIFICADO"]."'>Visualizar!</a>";
}else{
$urlINFORMACION_DOCUMEBTO_CLASIFICADO="";
}
     $output .= '
 <tr>
<td width="30%"><label>NOMBRE DEL DOCUMENTO:</label></td>
<td width="70%"><input type="text" name="NOMBRE_DOCUMENTO_CALSIF" value="'.$row["NOMBRE_DOCUMENTO_CALSIF"].'"></td>
</tr>

<tr>
<td width="30%"><label>DOCUMENTO CLASIFICADO:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'INFORMACION_DOCUMEBTO_CLASIFICADO\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="INFORMACION_DOCUMEBTO_CLASIFICADO" type="text" onkeydown="return false" onclick="file_explorer(\'INFORMACION_DOCUMEBTO_CLASIFICADO\');" style="width:250px;" value="'.$row["INFORMACION_DOCUMEBTO_CLASIFICADO"].'" required /> </p> <input type="file" name="INFORMACION_DOCUMEBTO_CLASIFICADO" id="nono"/> <div id="2INFORMACION_DOCUMEBTO_CLASIFICADO"> '.$urlINFORMACION_DOCUMEBTO_CLASIFICADO.'</div> </div> </div></td>
</tr>
<tr>
<td width="30%"><label>OBSERVACIONES:</label></td>
<td width="70%"><input type="text" name="OBSERVACIONES_DOCUMENTO_CLASI" value="'.$row["OBSERVACIONES_DOCUMENTO_CLASI"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ÚLTIMA CARGA:</label></td>
<td width="70%"><input  type=»text» readonly=»readonly» name="FECHA_ULTIMA_DOCUMENTO" value="'.$row["FECHA_ULTIMA_DOCUMENTO"].'"></td>
</tr>
	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="DOCTOCLASIFICADOS">GUARDAR</button>
			
			<input type="hidden" value="ENVIARclasificados2"  name="ENVIARclasificados2"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPDATOSdoctoClas" id="IPDATOSdoctoClas"/>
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
	        form_data.append("IPDATOSdoctoClas",  $("#IPDATOSdoctoClas").val());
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


$("#DOCTOCLASIFICADOS").click(function(){
	
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#DOCTOCLASIFICADOSform').serialize(),

    beforeSend:function(){  
    $('#mensajeDOCUCLASIF').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#dataModal').modal('hide');
			$("#resetDOCUCLASIF").load(location.href + " #resetDOCUCLASIF");
			$("#mensajeDOCUCLASIF").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeDOCUCLASIF").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>