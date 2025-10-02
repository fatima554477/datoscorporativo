<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar6" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar6" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;CONTACTOS DE OFICINAS, SUCURSALES O BODEGAS</p>
<div  id="mensajeBODEGASCONTACTOS"><div class="progress" style="width: 25%;">

									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWCONTACTOSBODE; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWCONTACTOSBODE; ?>%</div>
									
								</div></div>
								</strong>
	        <div id="target6" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
            

	<form class="row g-3 needs-validation was-validated" novalidate="" id="CONTACTOSBODEEMPRESAform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
       

    <table class="table mb-0 table-striped">

                        <tr>

                         <th style="text-align:center" scope="col">CONTACTOS DE BODEGA Y/O SUCURSALES</th>
                        </tr>
                            </table>
                        
              <table class="table mb-0 table-striped">
                    <tr>  <?php if($conexion->variablespermisos('','CONTACTOS_DE_BODEGAS','guardar')=='si'){ ?>
                               
                               <th style="text-align:center" scope="col"></th>
                               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
                    
                           
                               </tr>
                               <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DE LA OFICINA, SUCURSAL O BODEGA:</th>
    <td  style="background:#ebf8fa" id="resetCATEGORIAS">
	<?php

$combo = $conexion->combobodegas();
	

	?>
	<!--<input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $BODEGA_INFORMACION; ?>" name="BODEGA_INFORMACION">-->

	<select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="BODEGA_INFORMACION"><?php echo $combo; ?></select>
										
	
	</td>

    </tr>            
   
<tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DEL CONTACTO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NOMBODE_INFORMACION; ?>" name="NOMBODE_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">TELÉFONO DIRECTO:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $CELBODE_INFORMACION; ?>" name="CELBODE_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">EMAIL DE CONTACTO :</th>
    <td  style="background:#ebf8fa"><input type="text"class="form-control" id="validationCustom03" required=""  value="<?php echo $MAILBODE_INFORMACION; ?>" name="MAILBODE_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE EXTENSIÓN :</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NEXBODE_INFORMACION; ?>" name="NEXBODE_INFORMACION"></td>

    </tr>
       <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">TARJETA DE PRESENTACIÓN:</th>
    <td  style="background:#ebf8fa"><input type="file"class="form-control" id="validationCustom03" required=""  value="<?php echo $TARJETA_PRE; ?>" name="TARJETA_PRE"></td>

    </tr>
    </table>
       


    <table class="table mb-0 table-striped">
<tr style="background:#fefac0;">
<th style="text-align:center" scope="col">OBSERVACIONES</th>
<td ><textarea style="width:400px;" name="BODECONT_OBSERVACI0NES" class="form-control" aria-label="With textarea"><?php echo $BODECONT_OBSERVACI0NES; ?></textarea></td><br></br>
           <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>   
           <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="BODE_FECHA_ULTIMA_CARGA">
           
           </td>
           </tr>
          </table>  
 
  
     
                     <input type="hidden" value="hDatosBODEGASCONTACTOS" name="hDatosBODEGASCONTACTOS"/>

   <br></br>
<table>
  <tr>       
<th>
         



 <button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardarDATOSCONTACTOSBODE">GUARDAR</button>   <?php } ?></th></tr>
           
           
            </table>
            </form>
			
            <?php if($conexion->variablespermisos('','CONTACTOS_DE_BODEGAS','email')=='si'){ ?>
            <form name="form_emai_contacbodega" id="form_emai_contacbodega">
          
            <tr>
        
            <td ><textarea placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES"  style="width:500px;px;" name="CONTBODE_ENVIAR_IMAIL" id="CONTBODE_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $CONTBODE_ENVIAR_IMAIL; ?></textarea></td><br></br>
              <th> <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviarimailCONTBODEga">ENVIAR POR EMAIL</button><?php } ?></th>   
         
          </tr>
          
       
     
             
			   
<?php
$querycontras = $conexion->listado_DATOSCONTACTOSBODE1();
?>

<br />
<div class='table-responsive'>
<div align='right'>
</div>
<br />
<div id='employee_table'>
<tbody= 'font-style:italic;'>
<table class="table table-striped table-bordered" style="width:100%"  id='resetDATOSCONTACTOSBODE' name='resetDATOSCONTACTOSBODE'>
<tr style="text-align:center">
<th width="35%"style="background:#c9e8e8">ENVIAR POR EMAIL</th>  
<th width="20%"style="background:#c9e8e8">NOMBRE DE LA OFICINA, SUCURSA O BODEGA</th>
<th width="20%"style="background:#c9e8e8">NOMBRE DEL CONTACTO</th>
<th width="20%"style="background:#c9e8e8">TELÉFONO DIRECTO</th>
<th width="20%"style="background:#c9e8e8">EMAIL DE CONTACTO</th>
<th width="20%"style="background:#c9e8e8">NÚMERO DE EXTENSIÓN</th>
<th width="20%"style="background:#c9e8e8">TARJETA DE PRESENTACIÓN</th>
<th width="20%"style="background:#c9e8e8">OBSERVACI0NES</th>
<th width="20%"style="background:#c9e8e8">FECHA DE ÚLTIMA CARGA</th>
</tr>
<?php
while($row = mysqli_fetch_array($querycontras))
{
			if($row["TARJETA_PRE"]!=""){
$urlTARJETA_PRE = "<a target='_blank'
href='includes/archivos/".$row["TARJETA_PRE"]."'>Visualizar!</a>";
}else{
$urlTARJETA_PRE="";
}
?>
<tr style="background:#f5f9fc;text-align:center">
<td style="text-align:center" >
<input type="checkbox" style="width:26%" class="form-check-input" name="contacbodega[]" id="contacbodega" value="<?php echo $row["id"]; ?>"/> </td>
<td ><?php echo $row["BODEGA_INFORMACION"]; ?></td>
<td ><?php echo $row["NOMBODE_INFORMACION"]; ?></td>
<td ><?php echo $row["CELBODE_INFORMACION"]; ?></td>
<td ><?php echo $row["MAILBODE_INFORMACION"]; ?></td>
<td ><?php echo $row["NEXBODE_INFORMACION"]; ?></td>
<td><?php echo $urlTARJETA_PRE; ?></td>
<td ><?php echo $row["BODECONT_OBSERVACI0NES"]; ?></td>
<td ><?php echo $row["BODE_FECHA_ULTIMA_CARGA"]; ?></td> 
              
<td>
<?php if($conexion->variablespermisos('','CONTACTOS_DE_BODEGAS','modificar')=='si'){ ?>

<input type="button" name="view" value="MODIFICAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataDATOSCONTACTOSBODEmodifica" /><?php } ?></td>


<td><?php if($conexion->variablespermisos('','CONTACTOS_DE_BODEGAS','borrar')=='si'){ ?>


<input type="button" name="view2" value="BORRAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataDATOSCONTACTOSBODEborrar" /><?php } ?></td>


</tr>
<?php
}
?>
</table>
</tbody>

</div>
</div>
</div>   
</form>
        </div></div>






















 
 
 
 
 
 
 
 