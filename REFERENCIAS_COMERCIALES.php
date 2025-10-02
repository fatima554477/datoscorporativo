<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar13" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar13" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;REFERENCIAS COMERCIALES </p><div  id="mensajeREFERENCIAS"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWREFERENCIAS; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWREFERENCIAS; ?>%</div>
								</div></div></strong>
	        <div id="target13" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
            

	<form class="row g-3 needs-validation was-validated" novalidate="" id="REFERENCIASCform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
       

    <table class="table mb-0 table-striped">

                        <tr>

                         <th style="text-align:center" scope="col"> REFERENCIAS COMERCIALES </th>
                        </tr>
                   </table>                             
                   <?php if($conexion->variablespermisos('','REFERENCIAS_COMERCIALES','guardar')=='si'){ ?>
 
              <table class="table mb-0 table-striped">
                    <tr>                               
                               <th style="text-align:center" scope="col"></th>
                               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
                               </tr>  
<tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DE LA EMPRESA:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NOMBRE_EMPRESA_INFORMACION; ?>" name="NOMBRE_EMPRESA_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DEL CONTACTO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NOMBRE_CONTACTO_INFORMACION; ?>" name="NOMBRE_CONTACTO_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">CELULAR DEL CONTACTO:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $CELULAR_CONTACTO_INFORMACION; ?>" name="CELULAR_CONTACTO_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">TELÉFONO DE LA EMPRESA:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $TELEFONO_EMPRESA_INFORMACION; ?>" name="TELEFONO_EMPRESA_INFORMACION"></td>

    </tr>
    <tr>
<th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE EXTENSIÓN DEL CONTACTO:</th>
<td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NUMERO_EXTENSION_INFORMACION; ?>" name="NUMERO_EXTENSION_INFORMACION"></td>

</tr>
<tr>
<th style="background:#ebf8fa; text-align:left" scope="col">CORREO ELECTRÓNICO:</th>
<td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CORREO_EMPRESA_INFORMACION; ?>" name="CORREO_EMPRESA_INFORMACION"></td>

</tr>
<tr>
<th style="background:#ebf8fa; text-align:left" scope="col">PÁGINA WEB:</th>
<td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PAGINA_EMPRESA_INFORMACION; ?>" name="PAGINA_EMPRESA_INFORMACION"></td>

</tr>

</table>
   
<table class="table mb-0 table-striped">
                    <tr style="background:#fefac0;">
                    <th style="text-align:center" scope="col">OBSERVACIONES</th>
                    <td ><textarea style="width:400px;" name="NOMBRE_EMPRESA_OBSERVACIONES" class="form-control" aria-label="With textarea"><?php echo $NOMBRE_EMPRESA_OBSERVACIONES; ?></textarea></td><br></br>
                               <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>
                               <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="NOMBRE_EMPRESA_ULTIMA_FECHA">
           
           </td>
         
                               </tr>
                          
    <input type="hidden" value="hDatosCorREFERENCIAS" name="hDatosCorREFERENCIAS"/>     
 
  
      
<th>
          

<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardardatosreferencias">GUARDAR</button>    <?php } ?>
</th></tr>
          
                  </table>
                 </form>
             
                 <?php if($conexion->variablespermisos('','REFERENCIAS_COMERCIALES','email')=='si'){ ?>
                 <table>
                 <tr>
              
                 <form name="form_emai_comereferencias" id="form_emai_comereferencias">
            <td ><textarea  placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES" style="width: 500px;" name="referencias_ENVIAR_IMAIL" id="referencias_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $referencias_ENVIAR_IMAIL; ?></textarea></td><br></br>
              <th> <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviar_EMAIL_datosreferencias">ENVIAR POR EMAIL</button>  <?php } ?>  </th>   
         
          </tr>   
     








<?php
$querycontras = $conexion->listado_datosreferencias1();
?>

<br />
<div class='table-responsive'>
<div align='right'>
</div>
<br />
<div id='employee_table'>
<tbody= 'font-style:italic;'>
<table class="table table-striped table-bordered" style="width:100%"  id='resetreferencias' name='resetreferencias'>
<tr style="text-align:center">
<th width="10%"style="background:#c9e8e8">ENVIAR POR EMAIL</th> 
<th width="20%"style="background:#c9e8e8">NOMBRE DE EMPRESA</th>
<th width="20%"style="background:#c9e8e8">NOMBRE DE CONTACTO</th>
<th width="20%"style="background:#c9e8e8">CELULAR</th>
<th width="20%"style="background:#c9e8e8">TELÉFONO</th>
<th width="20%"style="background:#c9e8e8">NÚMERO DE EXTENSIÓN</th>
<th width="20%"style="background:#c9e8e8">CORREO DE LA EMPRESA</th>
<th width="20%"style="background:#c9e8e8">PÁGINA DE LAEMPRESA</th>
<th width="20%"style="background:#c9e8e8">OBSERVACIONES</th>
<th width="30%"style="background:#c9e8e8">FECHA DE ÚLTIMA CARGA</th>

</tr>
<?php
while($row = mysqli_fetch_array($querycontras))
{
?>
<tr style='background:#f5f9fc;text-align:center'>
<td style="text-align:center" >
	   
	   <input type="checkbox" style="width:15%" class="form-check-input" name="comereferencias[]" id="comereferencias" value="<?php echo $row["id"]; ?>"/> </td>
	   
	  
<td ><?php echo $row["NOMBRE_EMPRESA_INFORMACION"]; ?></td>
<td ><?php echo $row["NOMBRE_CONTACTO_INFORMACION"]; ?></td>
<td ><?php echo $row["CELULAR_CONTACTO_INFORMACION"]; ?></td>
<td ><?php echo $row["TELEFONO_EMPRESA_INFORMACION"]; ?></td>
<td ><?php echo $row["NUMERO_EXTENSION_INFORMACION"]; ?></td>
<td ><?php echo $row["CORREO_EMPRESA_INFORMACION"]; ?></td>
<td ><?php echo $row["PAGINA_EMPRESA_INFORMACION"]; ?></td>
<td ><?php echo $row["NOMBRE_EMPRESA_OBSERVACIONES"]; ?></td>
<td ><?php echo $row["NOMBRE_EMPRESA_ULTIMA_FECHA"]; ?></td>

<td><?php if($conexion->variablespermisos('','REFERENCIAS_COMERCIALES','modificar')=='si'){ ?>

<input type="button" name="view" value="MODIFICAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_datadatosreferenciasmodifica" /><?php } ?></td>
<td>
<?php if($conexion->variablespermisos('','REFERENCIAS_COMERCIALES','borrar')=='si'){ ?>


<input type="button" name="view2" value="BORRAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_datareferenciasborrar" /><?php } ?></td>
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






























               </div>
                </div>