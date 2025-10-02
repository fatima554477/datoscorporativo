<?php
if (!isset($_SESSION)) { session_start(); }  
$identioficador = isset($_POST["personal_id"]) ? $_POST["personal_id"] : '';

if ($identioficador != '') {
    require "controladorD.php";
    $conexion = new accesoclase();
    $queryVISTAPREV = $conexion->listadoempresascontactos2($identioficador);

    $output  = '<form id="CONTACTOSDECONTACTOform">';
    $output .= '<div class="table-responsive"><table class="table table-bordered">';

    while ($row = mysqli_fetch_array($queryVISTAPREV, MYSQLI_ASSOC)) {
		
		
if($row["TARJETA_PRE"]!="" && $row["TARJETA_PRE"]!="2"){
    $urlTARJETA_PRE = "<a target='_blank' href='includes/archivos/".$row["TARJETA_PRE"]."'>Visualizar!</a>";
}else{
    $urlTARJETA_PRE = "";
}

		
        $raw = isset($row["NOC_INFORMACION"]) ? $row["NOC_INFORMACION"] : "";
        $partes = explode('^^', (string)$raw);
        if (count($partes) >= 2) {
            $nombre_limpio = trim(implode(' ', array_slice($partes, 1)));
        } else {
            $nombre_limpio = $raw;
        }

        $output .= '
        <tr>
            <td width="30%"><label>CONTACTO:</label></td>
            <td width="70%">
                <input type="text" readonly=»readonly»  style="background:#d7bde2"name="NOC_INFORMACION"
                    value="'.htmlspecialchars($nombre_limpio, ENT_QUOTES, 'UTF-8').'">
                <input type="hidden" name="NOC_INFORMACION_RAW"
                    value="'.htmlspecialchars($raw, ENT_QUOTES, 'UTF-8').'">
            </td>
        </tr>
 


 <tr>
<td width="30%"><label>TELÉFONO DIRECTO:</label></td>
<td width="70%"><input type="text" readonly=»readonly»  style="background:#d7bde2"name="NCEL_INFORMACION" value="'.$row["NCEL_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>IMAIL CONTACTO:</label></td>
<td width="70%"><input type="text" readonly=»readonly»  style="background:#d7bde2"name="MAIL_INFORMACION" value="'.$row["MAIL_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>NÚMERO DE EXTENSIÓN:</label></td>
<td width="70%"><input type="text" readonly=»readonly»  style="background:#d7bde2"name="NEX_INFORMACION" value="'.$row["NEX_INFORMACION"].'"></td>
</tr>    

<tr>
<td width="30%"><label>TARJETA PRESENTACIÓN:</label></td>
<td width="70%"><div class="col-md-6"> 

<div id="drop_file_zone" ondrop="upload_file(event, \'TARJETA_PRE\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="TARJETA_PRE" type="text" onkeydown="return false" onclick="file_explorer(\'TARJETA_PRE\');" style="width:250px;" value="'.$row["TARJETA_PRE"].'" required /> </p> <input type="file" name="TARJETA_PRE" id="nono"/> <div id="TARJETA_PRE"> "'.$urlTARJETA_PRE.'" </div> </div> </div>


</td>
</tr> 


 <tr>
<td width="30%"><label>OBSERVACI0NES:</label></td>
<td width="70%"><input type="text" name="NOC_OBSERVACI0NES" value="'.$row["NOC_OBSERVACI0NES"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ÚLTIMA CARGA:</label></td>
<td width="70%"><input type="text" readonly="readonly" name="NOC_FECHA_ULTIMA_CARGA" value="'.$row["NOC_FECHA_ULTIMA_CARGA"].'"></td>
</tr>
	
	
	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickCONTACTO22">GUARDAR</button>
			
			<input type="hidden" value="ENVIARCONTACTO2"  name="ENVIARCONTACTO2"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPCONTACTO22" id="IPCONTACTO22"/>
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
	        form_data.append("IPCONTACTO22",  $("#IPCONTACTO22").val());
	        $.ajax({
	            type: 'POST',
	      url:"datosEPC/controladorD.php",
				  dataType: "html",
	            contentType: false,
	            processData: false,
	            data: form_data,
 beforeSend: function() {
$('#2'+nombre).html('<p style="color:green;">Cargando archivo!</p>');
$('#respuestaser').html('<p style="color:green;">Actualizado!</p>');
    },				
success:function(response) {
    response = $.trim(response);

    if(response == "2" || response == "" ){
        $('#2'+nombre).html('<p style="color:red;">Error: archivo inválido o vacío.</p>');
        $('#'+nombre).val("");
    } else {
        $('#'+nombre).val(response);
        $('#2'+nombre).html('<a target="_blank" href="includes/archivos/'+response+'">Visualizar!</a>');
    }
}

	        });
	    }
	}


    $(document).ready(function(){

$("#clickCONTACTO22").click(function(){
	
   $.ajax({  
  url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#CONTACTOSDECONTACTOform').serialize(),

    beforeSend:function(){  
    $('#mensajeCORPCONTACTOS').html('cargando'); 
    }, 	
	
    success:function(data){
	
		$("#reseteate1CONTACTO").load(location.href + " #reseteate1CONTACTO");
    $('#mensajeCORPCONTACTOS').html("<span id='ACTUALIZADO' >"+data+"</span>"); 

			$('#dataModal').modal('hide');

    }  
   });
   
});

		});
		
	</script>