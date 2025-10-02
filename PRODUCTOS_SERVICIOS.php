<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar7" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar7" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;PRODUCTOS Y SERVICIOS</p><div  id="mensajePRODUCTOSERVICIO"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWSERVICIOS; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWSERVICIOS; ?>%</div>
								</div></div></strong>
	        <div id="target7" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
         
	<form class="row g-3 needs-validation was-validated" novalidate="" id="PRODUCTOSERVICIOform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
              <table class="table mb-0 table-striped">

                <tr>
            
                <th style="text-align:center" scope="col">PRODUCTOS Y SERVICIOS </th>
                 </tr> </table>
               <?php if($conexion->variablespermisos('','PRODUCTOS_SERVICIOS','guardar')=='si'){ ?>
                            
          
      <table class="table mb-0 table-striped">
      <tr>
               
               <th style="text-align:center" scope="col"></th>
               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
               </tr>


    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">CIUDAD DONDE OTORGAMOS EL SERVICIO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CSERV_INFORMACION ; ?>" name="CSERV_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">PAÍS DONDE OTORGAMOS EL SERVICIO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PAIS_OTORGA_INFORMACION; ?>" name="PAIS_OTORGA_INFORMACION "></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">PRODUCTO O SERVICIO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PRODUCTO_INFORMACION; ?>" name="PRODUCTO_INFORMACION "></td>

    </tr>

   
    </table>
    <table class="table mb-0 table-striped">
<tr style="background:#fefac0;">
<th style="text-align:center" scope="col">OBSERVACIONES</th>
<td ><textarea style="width:400px;" name="CSERV_OBSERVACIONES" class="form-control" aria-label="With textarea"><?php echo $CSERV_OBSERVACIONES; ?></textarea></td><br></br>
           <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>   
           <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="CSERV_FECHA_ULTIMA_CARGA">
           
           </td>
           </tr>
         
    <input type="hidden" value="hDatosCorpservicios" name="hDatosCorpservicios"/>     
 
    
  <tr>                                 
<th>
          


<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardarserviciosproducto">GUARDAR</button><?php } ?>
            
</th></tr>
        
          </table>
           </form>
           <?php if($conexion->variablespermisos('','PRODUCTOS_SERVICIOS','email')=='si'){ ?>
           <form name="form_emai_serviproduc" id="form_emai_serviproduc">
         
            <tr>
        
            <td ><textarea placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES" style="width:500px;px;" name="pSERVICIOS_ENVIAR_IMAIL" id="pSERVICIOS_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $BODEGAS_ENVIAR_IMAIL; ?></textarea></td><br></br>
              <th> <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviar_email_servicios">ENVIAR POR EMAIL</button><?php } ?></th>   
         
          </tr>
  
     
                        				 
						 
						 
<?php
$querycontras = $conexion->Listado_producto_servicios();
?>

<br />
<div class='table-responsive'>
<div align='right'>
</div>
<br />
<div id='employee_table'>
<tbody= 'font-style:italic;'>
<table class="table table-striped table-bordered" style="width:100%" id='resetProdServ' name='resetProdServ'>
<tr style="text-align:center">
<th width="35%"style="background:#c9e8e8">ENVIAR POR EMAIL</th> 
<th width="20%"style="background:#c9e8e8">PRODUCTO O SERVICIO</th>
<th width="20%"style="background:#c9e8e8">OBSERVACIONES</th>
<th width="20%"style="background:#c9e8e8">FECHA DE ÚLTIMA CARGA</th>
</tr>
<?php
while($row = mysqli_fetch_array($querycontras))
{
?>
<tr style='background:#f5f9fc;text-align:center'>
<td style="text-align:center" >
<input type="checkbox" style="width:10%" class="form-check-input" name="serviproduc[]" id="serviproduc" value="<?php echo $row["id"]; ?>"/> </td>
<td ><?php echo $row["PRODUCTO_INFORMACION_"]; ?></td>
<td ><?php echo $row["CSERV_OBSERVACIONES"]; ?></td>
<td ><?php echo $row["CSERV_FECHA_ULTIMA_CARGA"]; ?></td>

<td><?php if($conexion->variablespermisos('','PRODUCTOS_SERVICIOS','modificar')=='si'){ ?>

<input type="button" name="view" value="MODIFICAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataPSsmodifica" /><?php } ?></td>

<td><?php if($conexion->variablespermisos('','PRODUCTOS_SERVICIOS','borrar')=='si'){ ?>


<input type="button" name="view2" value="BORRAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataPSsborrar" /><?php } ?></td>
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