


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
$queryVISTAPREV = $conexion->listadocontrasenias2($identioficador);
 $output .= ' <form  id="CONTRASENASform2"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
    {
     $output .= '
     <tr>  
            <td width="30%"><label> CONTRASEÑA DE: </label></td>  
            <td width="70%"><input type="text" name="CONTRASENA_DE1" value="'.$row["CONTRASENA_DE1"].'"></td>  
        </tr>
        <tr>  
            <td width="30%"><label>USUARIO:</label></td>  
            <td width="70%"><input type="text" name="C_USUARIO1" value="'.$row["C_USUARIO1"].'"></td>  
        </tr>
        <tr>  
            <td width="30%"><label>CONTRASEÑA:</label></td>  
            <td width="70%"><input type="text" name="CONTRASENA1" value="'.$row["CONTRASENA1"].'"></td>  
        </tr>
        <tr>  
            <td width="30%"><label>OTRO:</label></td>  
            <td width="70%"><input type="text" name="C_OTRO1" value="'.$row["C_OTRO1"].'"></td>  
        </tr>
        <tr>  
            <td width="30%"><label>OBSERVACIONES:</label></td>  
            <td width="70%"><input type="text" name="C_OBSERVACIONES1" value="'.$row["C_OBSERVACIONES1"].'"></td>  
        </tr>
		
        <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviarIMAILCONTRASENAS2">GUARDAR</button>
			<input type="hidden" value="ICONTRASENAS2"  name="ICONTRASENAS2"/>
			<input type="hidden" value="'.$row["id"].'"  name="IpCONTRASENA"/>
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


$("#enviarIMAILCONTRASENAS2").click(function(){
	
   $.ajax({  
    url:"colaboradores/controlador.php",
    method:"POST",  
    data:$('#CONTRASENASform2').serialize(),

    beforeSend:function(){  
    $('#mensajeCONTRASENAS2').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#add_data_Modal').modal('hide');
			$("#reseteate1").load(location.href + " #reseteate1");
			$("#mensajeCONTRASENAS2").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeCONTRASENAS2").html(data);
			
		}
    }  
   });
   
});

		});
		
	</script>