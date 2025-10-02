<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar12" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar12" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;DATOS BANCARIOS </p><div  id="mensajeDATOSBANCARIOS2"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWCONVENIOPRESTAMO; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWDATOSBANCARIOS; ?>%</div>
								</div></div></strong>
	        <div id="target12" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">


	<form class="row g-3 needs-validation was-validated" novalidate="" id="DATOSBANCARIOSform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
              <table class="table mb-0 table-striped">

                <tr>
            
                <th style="text-align:center" scope="col">DATOS BANCARIOS </th>
                 </tr></table>
       <?php if($conexion->variablespermisos('','DATOS_BANCARIOS1','guardar')=='si'){ ?>

      <table class="table mb-0 table-striped">
      <tr>
               
               <th style="text-align:center" scope="col"></th>
               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
               </tr>


                         <tr>
                         <th style="background:#ebf8fa" > <label for="validationCustom02" class="form-label">TIPO DE MONEDA:</label></th>
                          <td style="background:#ebf8fa"><select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="EPC_TIPO_DE_MONEDA"> >
                         <option selected="">SELECCIONA UNA OPCIÓN</option>
                         <option style="background: #c9e8e8" value="MXN" <?php if($EPC_TIPO_DE_MONEDA_1=='MXN'){echo "selected";} ?>>MXN (Peso mexicano)</option>
                         <option style="background: #a3e4d7" value="USD" <?php if($EPC_TIPO_DE_MONEDA_1=='USD'){echo "selected";} ?>>USD (Dolar)</option>
                         <option style="background: #e8f6f3" value="EUR" <?php if($EPC_TIPO_DE_MONEDA_1=='EUR'){echo "selected";} ?>>EUR (Euro)</option>
                         <option style="background: #fdf2e9" value="GBP" <?php if($EPC_TIPO_DE_MONEDA_1=='GBP'){echo "selected";} ?>>GBP (Libra esterlina)</option>
                         <option style="background: #eaeded" value="CHF" <?php if($EPC_TIPO_DE_MONEDA_1=='CHF'){echo "selected";} ?>>CHF (Franco suizo)</option>
                         <option style="background: #fdebd0" value="CNY" <?php if($EPC_TIPO_DE_MONEDA_1=='CNY'){echo "selected";} ?>>CNY (Yuan)</option>
                         <option style="background: #ebdef0" value="JPY" <?php if($EPC_TIPO_DE_MONEDA_1=='JPY'){echo "selected";} ?>>JPY (Yen japonés)</option>
                         <option style="background: #d6eaf8" value="HKD" <?php if($EPC_TIPO_DE_MONEDA_1=='HKD'){echo "selected";} ?>>HKD (Dólar hongkonés)</option>
                         <option style="background: #fef5e7" value="CAD" <?php if($EPC_TIPO_DE_MONEDA_1=='CAD'){echo "selected";} ?>>CAD (Dólar canadiense)</option>
                         <option style="background: #ebedef" value="AUD" <?php if($EPC_TIPO_DE_MONEDA_1=='AUD'){echo "selected";} ?>>AUD (Dólar australiano)</option>
                         <option style="background: #fbeee6" value="BRL" <?php if($EPC_TIPO_DE_MONEDA_1=='BRL'){echo "selected";} ?>>BRL (Real brasileño)</option>
                         <option style="background: #e8f6f3" value="RUB" <?php if($EPC_TIPO_DE_MONEDA_1=='RUB'){echo "selected";} ?>>RUB  (Rublo ruso)</option>

                         </select> </td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DE LA INSTITUCIÓN FINANCIERA / BANCO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $INSTITUCION_INFORMACION; ?>" name="INSTITUCION_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE CUENTA: </th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NUMEROCUENTA_INFORMACION; ?>" name="NUMEROCUENTA_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE CUENTA CLABE (18 DIGITOS):</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CLABE_INFORMACION; ?>" name="CLABE_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE IBAN:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $IBAN_INFORMACION; ?>" name="IBAN_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO / CUENTA SWIFT:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $SWIFT_INFORMACION; ?>" name="SWIFT_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE SUCURSAL:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $SUCURSAL_INFORMACION; ?>" name="SUCURSAL_INFORMACION"></td>

    
    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">ESTADO DE CUENTA:</th>
    <td  style="background:#ebf8fa"><input type="file" class="form-control" id="validationCustom03" required=""  value="<?php echo $INSTITUCION_OBSERVACIONES; ?>" name="INSTITUCION_OBSERVACIONES"></td>

    </tr>

    </table>
    <table class="table mb-0 table-striped">
                    <tr style="background:#fefac0;">
                    <th style="text-align:center" scope="col">OBSERVACIONES</th>
                    <td ><textarea style="width:500px;" name="EPC_TIPO_DE_MONEDA_OBSERVACIONES" class="form-control" aria-label="With textarea"><?php echo $EPC_TIPO_DE_MONEDA_OBSERVACIONES; ?></textarea></td><br></br>
                               <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>

                               <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="EPC_TIPO_DE_MONEDA_FECHA_ULTIMA">
           
           </td>
                               </tr></table>
                          
    <input type="hidden" value="hDatosbancarios" name="hDatosbancarios"/>     
 
   <table>
  <tr>  

        <th>
          

<button  class="btn btn-sm btn-outline-success px-5"  type="button" id="guardardatosbancarios">GUARDAR</button> <div style="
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


 id="mensajeDATOSBANCARIOS"/>   </th><?php } ?></tr>
      
                 </form>
       
         
      


          </table>



    <?php if($conexion->variablespermisos('','DATOS_BANCARIOS1','email')=='si'){ ?>
          <table>
    
      
		     <tr>
          
         <td >    <form name="form_emai_bancadatos" id="form_emai_bancadatos"> <textarea  placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES" style="width: 500px;" name="bancarios_ENVIAR_IMAIL" id="bancarios_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $bancarios_ENVIAR_IMAIL; ?></textarea></td><br></br>
           <td> <button class="btn btn-sm btn-outline-success px-5" style="width:250px"  type="button" id="enviar_email_datosbancarios">ENVIAR POR EMAIL</button>

</td> <?php } ?>  
      
       </tr>
 



  
<?php $querycontras = $conexion->listado_datos_bancarios_1(); ?>

<br/>
<div class='table-responsive'>
<div align='right'>
</div>
<br />
<div id='employee_table'>
<tbody= 'font-style:italic;'>
<table class="table table-striped table-bordered" style="width:100%"  id='resetDatosBancarios' name='resetDatosBancarios'>
<tr style="text-align:center">
<th width="10%"style="background:#c9e8e8">ENVIAR POR EMAIL</th> 
<th width="20%"style="background:#c9e8e8">TIPO DE MONEDA</th>
<th width="20%"style="background:#c9e8e8">INSTITUCIÓN FINANCIERA</th>
<th width="20%"style="background:#c9e8e8">NÚMERO DE CUENTA</th>
<th width="20%"style="background:#c9e8e8">CLABE</th>
<th width="20%"style="background:#c9e8e8">IBAN</th>
<th width="20%"style="background:#c9e8e8">SWIFT</th>
<th width="20%"style="background:#c9e8e8">SUCURSAL</th>
<th width="20%"style="background:#c9e8e8">ESTADO DE CUENTA</th>
<th width="20%"style="background:#c9e8e8">OBSERVACIONES</th>
<th width="30%"style="background:#c9e8e8">FECHA DE ÚLTIMA CARGA</th>

</tr>

<?php
while($row = mysqli_fetch_array($querycontras))
{
			if($row["INSTITUCION_OBSERVACIONES"]!=""){
$urlINSTITUCION_OBSERVACIONES = "<a target='_blank'
href='includes/archivos/".$row["INSTITUCION_OBSERVACIONES"]."'>Visualizar!</a>";
}else{
$urlINSTITUCION_OBSERVACIONES="";
}
?>

<tr style='background:#f5f9fc;text-align:center'>
<td style="text-align:center" >
	   
	   <input type="checkbox" style="width:20%" class="form-check-input" name="bancadatos[]" id="bancadatos" value="<?php echo $row["id"]; ?>"/> </td>
	   
<td ><?php echo $row["EPC_TIPO_DE_MONEDA"]; ?></td>
<td ><?php echo $row["INSTITUCION_INFORMACION"]; ?></td>
<td ><?php echo $row["NUMEROCUENTA_INFORMACION"]; ?></td>
<td ><?php echo $row["CLABE_INFORMACION"]; ?></td>
<td ><?php echo $row["IBAN_INFORMACION"]; ?></td>
<td ><?php echo $row["SWIFT_INFORMACION"]; ?></td>
<td ><?php echo $row["SUCURSAL_INFORMACION"]; ?></td>
<td ><?php echo $urlINSTITUCION_OBSERVACIONES; ?></td>
<td ><?php echo $row["EPC_TIPO_DE_MONEDA_OBSERVACIONES"]; ?></td>
<td ><?php echo $row["EPC_TIPO_DE_MONEDA_FECHA_ULTIMA"]; ?></td>  


   
<?php if($conexion->variablespermisos('','DATOS_BANCARIOS1','modificar')=='si'){ ?>
<td>


<input type="button" name="view" value="MODIFICAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataDATOSBanmodifica" /></td><?php } ?>

<?php if($conexion->variablespermisos('','DATOS_BANCARIOS1','borrar')=='si'){ ?>
<td>


<input type="button" name="view2" value="BORRAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_dataDATOSBanborrar" /></td>
</tr><?php } ?>
<?php
}
?>
</table>
</tbody>
     
</form>

</div>
</div>
</div>
</div>





















			   
               </div>
                </div>