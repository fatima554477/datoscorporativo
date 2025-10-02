<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar20" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar20" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;PRESENTACIONES</p><div  id="mensajePRESENTACIONES2"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWSERVICIOS; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWSERVICIOS; ?>%</div>
								</div></div></strong>
	        <div id="target20" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
         <?php if($conexion->variablespermisos('','PRESENTACIONES_EPC','guardar')=='si'){ ?>
	<form class="row g-3 needs-validation was-validated" novalidate="" id="PRESENTACIONESform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
              <table class="table mb-0 table-striped">

                <tr>
            
                <th style="text-align:center" scope="col">PRESENTACIONES</th>
                 </tr> </table>
       
                            
          
      <table class="table mb-0 table-striped">
      <tr>
               
               <th style="text-align:center" scope="col"></th>
               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
               </tr>


    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DE LA PRESENTACIÓN:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PRESENTACION_NOMBRE ; ?>" name="PRESENTACION_NOMBRE"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DE LA EMPRESA (CLIENTE):</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PRESENTACION_EMPRESA; ?>" name="PRESENTACION_EMPRESA"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">ADJUNTAR PRESENTACIÓN:</th>
    <td  style="background:#ebf8fa"><input type="file" class="form-control" id="validationCustom03" required=""  value="<?php echo $PRESENTACION_ARCHIVO; ?>" name="PRESENTACION_ARCHIVO"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">FECHA DE ENVIO DE CORREO:</th>
    <td  style="background:#ebf8fa"><input type="date" class="form-control" id="validationCustom03" required=""  value="<?php echo $PRESENTACION_FECHA; ?>" name="PRESENTACION_FECHA"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRES DE LAS PERSONAS A LAS QUE SE LES ENVIO EL CORREO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PRESENTACION_PERSONAS; ?>" name="PRESENTACION_PERSONAS"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">CORREOS A LOS QUE SE LES ENVIO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PRESENTACION_CORREOS; ?>" name="PRESENTACION_CORREOS"></td>

    </tr>
    </table>
    <table class="table mb-0 table-striped">
<tr style="background:#fefac0;">
<th style="text-align:center" scope="col">OBSERVACIONES</th>
<td ><textarea style="width:400px;" name="PRE_OBSERVACIONES" class="form-control" aria-label="With textarea"><?php echo $PRE_OBSERVACIONES; ?></textarea></td><br></br>
           <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>   
           <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="FECHA_ULTIMA_CARGA_PRE">
           
           </td>
           </tr>
         
    <input type="hidden" value="Hpresentacion" name="Hpresentacion"/>     
 
    
  <tr>                                 
<th>
          


<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardapresentacion">GUARDAR</button><div style="
    color: #f5f5f5;
    text-shadow: 1px 1px 1px #919191,
        1px 2px 1px #919191,
        1px 3px 1px #919191,
        1px 4px 1px #919191,
        1px 5px 1px #919191,
        1px 6px 1px #919191,
        1px 7px 1px #919191,
        1px 8px 1px #919191,
        1px 9px 1px #919191,
        1px 10px 1px #919191,
    1px 18px 6px rgba(16,16,16,0.4),
    1px 22px 10px rgba(16,16,16,0.2),
    1px 25px 35px rgba(16,16,16,0.2),
    1px 30px 60px rgba(16,16,16,0.4);
	@keyframes fadeIn {
  0% { opacity: 0; }
  100% { opacity: 100; }
}"


 id="mensajePRESENTACIONES"/>
            
</th><?php } ?></tr>
        
          </table>
           </form>
   <?php if($conexion->variablespermisos('','PRESENTACIONES_EPC','email')=='si'){ ?>
           <form name="form_emai_presentacion" id="form_emai_presentacion">
         
         <tr>
     
         <td ><textarea placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES" style="width:500px;px;" name="presentacion_ENVIAR_IMAIL" id="presentacion_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $presentacion_ENVIAR_IMAIL; ?></textarea></td><br></br>
           <th> <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviar_email_presentacion">ENVIAR POR EMAIL</button></th> <?php } ?>  
      
       </tr>

  
                                      
                      
                      
<?php
$querycontras = $conexion->listado_presentacion();
?>

<br />
<div class='table-responsive'>
<div align='right'>
</div>
<br />
<div id='employee_table'>
<tbody= 'font-style:italic;'>
<table class="table table-striped table-bordered" style="width:100%" id='resetpresentacion' name='resetpresentacion'>
<tr style="text-align:center">
<th width="35%"style="background:#c9e8e8">ENVIAR POR EMAIL</th> 
<th width="20%"style="background:#c9e8e8">NOMBRE DE LA PRESENTACIÓN</th>
<th width="20%"style="background:#c9e8e8">EMPRESA A LA QUE SE LE ENVIA</th>
<th width="20%"style="background:#c9e8e8">ADJUNTAR PRESENTACIÓN</th>
<th width="20%"style="background:#c9e8e8">FECHA DE ENVIO DE CORREO</th>
<th width="20%"style="background:#c9e8e8">NOMBRES DE LAS PERSONAS A LAS <br> QUE SE LES ENVIO EL CORREO</th>
<th width="20%"style="background:#c9e8e8">CORREOS A LOS QUE SE LES ENVIO/th>
<th width="20%"style="background:#c9e8e8">OBSERVACIONES</th>
<th width="20%"style="background:#c9e8e8">FECHA DE ÚLTIMA CARGA</th>
</tr>
<?php
while($row = mysqli_fetch_array($querycontras))
{
			if($row["PRESENTACION_ARCHIVO"]!=""){
$urlPRESENTACION_ARCHIVO = "<a target='_blank'
href='includes/archivos/".$row["PRESENTACION_ARCHIVO"]."'>Visualizar!</a>";
}else{
$urlPRESENTACION_ARCHIVO="";
}
?>
<tr style='background:#f5f9fc;text-align:center'>
<td style="text-align:center" >
<input type="checkbox" style="width:10%" class="form-check-input" name="PRESENTACIONES[]" id="PRESENTACIONES" value="<?php echo $row["id"]; ?>"/> </td>
<td ><?php echo $row["PRESENTACION_NOMBRE"]; ?></td>
<td ><?php echo $row["PRESENTACION_EMPRESA"]; ?></td>
<td ><?php echo $urlPRESENTACION_ARCHIVO; ?></td>
<td ><?php echo $row["PRESENTACION_FECHA"]; ?></td>
<td ><?php echo $row["PRESENTACION_PERSONAS"]; ?></td>
<td ><?php echo $row["PRESENTACION_CORREOS"]; ?></td>
<td ><?php echo $row["PRE_OBSERVACIONES"]; ?></td>
<td ><?php echo $row["FECHA_ULTIMA_CARGA_PRE"]; ?></td>
<?php if($conexion->variablespermisos('','PRESENTACIONES_EPC','modificar')=='si'){ ?>
<td>

<input type="button" name="view" value="MODIFICAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataPRESENTACIONES" /></td><?php } ?>
<?php if($conexion->variablespermisos('','PRESENTACIONES_EPC','borrar')=='si'){ ?>
<td>


<input type="button" name="view2" value="BORRAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataPRESENTACIONESsborrar" /></td><?php } ?>
</tr>
<?php
}
?>
</table>
 </form> 

</tbody>
</div>
</div>
</div> 						 
</form>				 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
						 
                       
               </div>
                </div>