<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar4" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar4" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;DIRECCIÓN DE OFICINAS, SUCURSALES O BODEGAS</p><div  id="mensajeBODEGAS2"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWempresa; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWempresa; ?>%</div>
								</div></div></strong>
	        <div id="target4" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
        
	<form class="row g-3 needs-validation was-validated" novalidate="" id="BODEGASOFICINASform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
              <table class="table mb-0 table-striped">

                <tr>
            
                <th style="text-align:center" scope="col"> DIRECCIÓN DE OFICINAS, SUCURSALES O BODEGAS: </th>
                 </tr>  <?php if($conexion->variablespermisos('','DIRECCION_BODEGAS','guardar')=='si'){ ?>
      <table class="table mb-0 table-striped">
      <tr>
               
               <th style="text-align:center" scope="col">DIRECCIÓN DE OFICINAS,  SUCURSALES O BODEGAS </th>
               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>

               </tr>
               <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DE LA OFICINA, SUCURSAL O BODEGA:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $BODEGA_INFORMACION; ?>" name="BODEGA_INFORMACION1"></td>

    </tr>

    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">EDIFICIO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $EDIFICIO_INFORMACION; ?>" name="EDIFICIO_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">CALLE:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CALLE_INFORMACION; ?>" name="CALLE_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO EXTERIOR:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NUEX_INFORMACION; ?>" name="NUEX_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO INTERIOR:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NUIN_INFORMACION; ?>" name="NUIN_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE OFICINA:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NUOFI_INFORMACION; ?>" name="NUOFI_INFORMACION"></td>
    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">COLONIA:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $COLONIA_INFORMACION; ?>" name="COLONIA_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">ALCALDÍA:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $ALC_INFORMACION; ?>" name="ALC_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">C.P:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CPB_INFORMACION; ?>" name="CPB_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">CIUDAD:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CIUD_INFORMACION; ?>" name="CIUD_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">ESTADO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $ESB_INFORMACION; ?>" name="ESB_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">PAÍS:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PAIS_INFORMACION; ?>" name="PAIS_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">UBICACIÓN EN EL MAPA (COPÍA EL LINK)  <a href="https://www.google.com.gt/maps/@<?php echo $valor1 ?>,<?php echo $valor2 ?>,15z" target="_blank">(GOOGLE MAPS)</a></th>
    <td  style="background:#ebf8fa"> <input type= text id="search_location" class="form-control" placeholder="Search location"  name="B_UBICACION_MAPA_EPC" value="<?php echo $B_UBICACION_MAPA_EPC; ?>"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">TELEFONO 1:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $TELE_INFORMACION; ?>" name="TELE_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">TELEFONO 2:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $TEL2B_INFORMACION; ?>" name="TEL2B_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">WHATSAPP:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $WHAT_INFORMACION; ?>" name="WHAT_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">PÁGINA WEB:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $WEB_INFORMACION; ?>" name="WEB_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DE LA APP:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $APP_INFORMACION; ?>" name="APP_INFORMACION"></td>

    </tr>
   
    </table>
                            
</div><br></br>
<table class="table mb-0 table-striped">
<tr style="background:#fefac0;">
<th style="text-align:center" scope="col">OBSERVACIONES</th>
<td ><textarea style="width:400px;" name="EDIFICIO_OBSERVACIONES" class="form-control" aria-label="With textarea"><?php echo $EDIFICIO_OBSERVACIONES; ?></textarea></td><br></br>
           <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>   
           <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="EDIFICIO_ULTIMA_CARGA">
           
           </td>
           </tr>
          </table> 
						 
                     
				  <br></br>
          <br></br>
          
              <input type="hidden" value="hDatosCorpBODEGAS" name="hDatosCorpBODEGAS"/>


<table>
  <tr>       
<th>
          



<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardardireccionBODEGAS">GUARDAR</button><div style="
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


 id="mensajeBODEGAS"/>   <?php } ?></th></tr>
          
            </table>
            </form>

            <?php if($conexion->variablespermisos('','DIRECCION_BODEGAS','email')=='si'){ ?>
            <form name="form_email_bodega" id="form_email_bodega">
             
        
            <td ><textarea placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES"  style="width: 500px;px;" name="dirBODEGAS_ENVIAR_IMAIL" id="dirBODEGAS_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $BODEGAS_ENVIAR_IMAIL; ?></textarea><?php } ?></td><br></br>
              <th> <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviarimaildirBODEGAS">ENVIAR POR EMAIL</button></th>   
           
	 
	 <?php
$querycontras = $conexion->listado_direccionBODEGAS1();
?>

<br />
<div class='table-responsive'>
<div align='right'>
</div>
<br />
<div id='employee_table'>
<tbody= 'font-style:italic;'>
<table class="table table-striped table-bordered" style="width:100%" id='resetDirBodega' name='resetDirBodega'>
<tr style="text-align:center">
<th width="35%"style="background:#c9e8e8">ENVIAR POR EMAIL</th>
<th width="35%"style="background:#c9e8e8">NOMBRE DE LA OFICINA, SUCURSAl O BODEGA</th>
<th width="35%"style="background:#c9e8e8">EDIFICIO</th>
<th width="35%"style="background:#c9e8e8">CALLE</th>
<th width="35%"style="background:#c9e8e8">NÚMERO EXTERIOR</th>
<th width="35%"style="background:#c9e8e8">NÚMERO INTERIOR</th>
<th width="35%"style="background:#c9e8e8">NÚMERO DE OFICINA</th>
<th width="35%"style="background:#c9e8e8">COLONIA</th>
<th width="35%"style="background:#c9e8e8">ALCALDÍA</th>
<th width="35%"style="background:#c9e8e8">C.P</th>
<th width="35%"style="background:#c9e8e8">CIUDAD</th>
<th width="35%"style="background:#c9e8e8">ESTADO</th>
<th width="35%"style="background:#c9e8e8">PAÍS</th>
<th width="35%"style="background:#c9e8e8">UBICACIÓN EN EL MAPA</th>
<th width="35%"style="background:#c9e8e8">TELEFONO 1</th>
<th width="35%"style="background:#c9e8e8">TELEFONO 2</th>
<th width="35%"style="background:#c9e8e8">WHATSAPP</th>
<th width="35%"style="background:#c9e8e8">PÁGINA WEB</th>
<th width="35%"style="background:#c9e8e8">NOMBRE DE LA APP</th>
<th width="35%"style="background:#c9e8e8">OBSERVACIONES</th>
<th width="35%"style="background:#c9e8e8">ÚLTIMA CARGA</th>
</tr>
<?php
while($row = mysqli_fetch_array($querycontras))
{
?>
<tr style="background:#f5f9fc;text-align:center;">
<td style="text-align:center" >
	   <input type="checkbox" style="width:26%" class="form-check-input" name="bodega[]" id="bodega" value="<?php echo $row["id"]; ?>"/> </td>
<td ><?php echo $row["BODEGA_INFORMACION"]; ?></td>
<td ><?php echo $row["EDIFICIO_INFORMACION"]; ?></td>
<td ><?php echo $row["CALLE_INFORMACION"]; ?></td>
<td ><?php echo $row["NUEX_INFORMACION"]; ?></td>
<td ><?php echo $row["NUIN_INFORMACION"]; ?></td>
<td ><?php echo $row["NUOFI_INFORMACION"]; ?></td>
<td ><?php echo $row["COLONIA_INFORMACION"]; ?></td>
<td ><?php echo $row["ALC_INFORMACION"]; ?></td>
<td ><?php echo $row["CPB_INFORMACION"]; ?></td>
<td ><?php echo $row["CIUD_INFORMACION"]; ?></td>
<td ><?php echo $row["ESB_INFORMACION"]; ?></td>
<td ><?php echo $row["PAIS_INFORMACION"]; ?></td>
<td ><?php echo $row["B_UBICACION_MAPA_EPC"]; ?></td>
<td ><?php echo $row["TELE_INFORMACION"]; ?></td>
<td ><?php echo $row["TEL2B_INFORMACION"]; ?></td>
<td ><?php echo $row["WHAT_INFORMACION"]; ?></td>
<td ><?php echo $row["WEB_INFORMACION"]; ?></td>                    
<td ><?php echo $row["APP_INFORMACION"]; ?></td>
<td ><?php echo $row["EDIFICIO_OBSERVACIONES"]; ?></td>
<td ><?php echo $row["EDIFICIO_ULTIMA_CARGA"]; ?></td>

<td><?php if($conexion->variablespermisos('','DIRECCION_BODEGAS','modificar')=='si'){ ?>
<input type="button" name="view" value="MODIFICAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataDirBodegamodifica" />
<?php } ?></td>
<td>
<?php if($conexion->variablespermisos('','DIRECCION_BODEGAS','borrar')=='si'){ ?>


<input type="button" name="view2" value="BORRAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataDirBodegaborrar" /><?php } ?></td>
</tr>
<?php
}
?>
</table>
</tbody>
</div>
</div>
</form>
</div> 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
	 
                         </div>
                       
               </div>