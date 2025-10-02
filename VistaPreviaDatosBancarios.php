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
$queryVISTAPREV = $conexion->listado_datos_bancarios_2($identioficador);
 $output .= '<DIV ID="respuestaser"></DIV> <form  id="DATOSBANCARIOS21aform"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {


        if($row["INSTITUCION_OBSERVACIONES"]!=""){
            $urlINSTITUCION_OBSERVACIONES = "<a target='_blank'
            href='includes/archivos/".$row["INSTITUCION_OBSERVACIONES"]."'>Visualizar!</a>";
            }else{
            $urlINSTITUCION_OBSERVACIONES="";
            }


     $output .= '

     <tr>
<td width="30%"><label>TIPO DE MONEDA:</label></td>
<td width="70%"><input type="text" name="EPC_TIPO_DE_MONEDA" value="'.$row["EPC_TIPO_DE_MONEDA"].'"></td>
</tr> > <tr>
<td width="30%"><label>INSTITUCIÓN FINANCIERA:</label></td>
<td width="70%"><input type="text" name="INSTITUCION_INFORMACION" value="'.$row["INSTITUCION_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>NÚMERO DE CUENTA:</label></td>
<td width="70%"><input type="text" name="NUMEROCUENTA_INFORMACION" value="'.$row["NUMEROCUENTA_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>CLABE:</label></td>
<td width="70%"><input type="text" name="CLABE_INFORMACION" value="'.$row["CLABE_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>IBAN:</label></td>
<td width="70%"><input type="text" name="IBAN_INFORMACION" value="'.$row["IBAN_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>SWIFT:</label></td>
<td width="70%"><input type="text" name="SWIFT_INFORMACION" value="'.$row["SWIFT_INFORMACION"].'"></td>
</tr>  <tr>
<td width="30%"><label>SUCURSAL:</label></td>
<td width="70%"><input type="text" name="SUCURSAL_INFORMACION" value="'.$row["SUCURSAL_INFORMACION"].'"></td>
</tr>
<tr> <td width="30%"><label>ESTADO DE CUENTA:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'INSTITUCION_OBSERVACIONES\');" ondragover="return false" style="width:300px;">  <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="INSTITUCION_OBSERVACIONES" type="text" onkeydown="return false" onclick="file_explorer(\'INSTITUCION_OBSERVACIONES\');" style="width:250px;" value="'.$row["INSTITUCION_OBSERVACIONES"].'" required /> </p> <input type="file" name="INSTITUCION_OBSERVACIONES" id="nono"/> <div id="2INSTITUCION_OBSERVACIONES"> "'.$urlINSTITUCION_OBSERVACIONES.'" </div> </div></td>	
</tr>
<tr>
<td width="30%"><label>OBSERVACIONES:</label></td>
<td width="70%"><input type="text" name="EPC_TIPO_DE_MONEDA_OBSERVACIONES" value="'.$row["EPC_TIPO_DE_MONEDA_OBSERVACIONES"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ÚLTIMA CARGA:</label></td>
<td width="70%"><input  type=»text» readonly=»readonly» name="EPC_TIPO_DE_MONEDA_FECHA_ULTIMA" value="'.$row["EPC_TIPO_DE_MONEDA_FECHA_ULTIMA"].'"></td>
</tr>
	
	 <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickDATOSBANCARIOS">GUARDAR</button>
			
			<input type="hidden" value="ENVIARDATOSBANCARIOS2"  name="ENVIARDATOSBANCARIOS2"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPDATOSBANCARIOS" id="IPDATOSBANCARIOS"/>
			</td>  
        </tr>
     ';
    }
    $output .= '</table></div>

	</form>';
    echo $output;
}
//hDatosbancarios IPDATOSBANCARIOS ENVIARDATOSBANCARIOS2
/*( [EPC_TIPO_DE_MONEDA_OBSERVACIONES] => bs [EPC_TIPO_DE_MONEDA_FECHA_ULTIMA] => 2023-05-03 [EPC_TIPO_DE_MONEDA] => SELECCIONA UNA OPCION [INSTITUCION_INFORMACION] => fgbbg [NUMEROCUENTA_INFORMACION] => fbg [CLABE_INFORMACION] => sb [IBAN_INFORMACION] => sbg [SWIFT_INFORMACION] => sb [SUCURSAL_INFORMACION] => werwerew [hDatosbancarios] => hDatosbancarios [bancarios_ENVIAR_IMAIL] => ) creando insert into
*/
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
	        form_data.append("IPDATOSBANCARIOS",  $("#IPDATOSBANCARIOS").val());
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


$("#clickDATOSBANCARIOS").click(function(){
	
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#DATOSBANCARIOS21aform').serialize(),

    beforeSend:function(){  
    $('#mensajeDATOSBANCARIOS').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#dataModal').modal('hide');
			$("#resetDatosBancarios").load(location.href + " #resetDatosBancarios");
			$("#mensajeDATOSBANCARIOS").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeDATOSBANCARIOS").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>