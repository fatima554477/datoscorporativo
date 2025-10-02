<?php   if($_SESSION['oculto']=='si'){?>

<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar10" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar10" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;ADJUNTAR INFORMACIÓN Y DOCUMENTOS CLASIFICADOS</p><div  id="mensajeDOCUCLASIF"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWDOCUCLASIF; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWDOCUCLASIF; ?>%</div>
								</div></div></strong>
	        <div id="target10" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
	<form class="row g-3 needs-validation was-validated" novalidate="" id="DOCUCLASIFform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
              <table class="table mb-0 table-striped">

                <tr>
            
                <th style="text-align:center" scope="col">ADJUNTAR INFORMACIÓN Y DOCUMENTOS CLASIFICADOS</th>
                 </tr>



      <table class="table mb-0 table-striped">
      <tr>
               
               <th style="text-align:center" scope="col">NOMBRE DEL DOCUMENTO</th>
               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
               <th style="text-align:center" scope="col">OBSERVACIONES</th>
               <th style="text-align:center" scope="col">FECHA DE ÚLTIMA CARGA</th>
           
               </tr>


    <tr>
    <th  style="background:#ebf8fa"><input type="text"  style="width: 450px" class="form-control" id="validationCustom03" required=""  value="<?php echo $NOMBRE_DOCUMENTO_CALSIF; ?>" name="NOMBRE_DOCUMENTO_CALSIF"></th>
    <td  style="background:#ebf8fa"><input type="file" class="form-control" id="validationCustom03" required=""  value="<?php echo $INFORMACION_DOCUMEBTO_CLASIFICADO; ?>" name="INFORMACION_DOCUMEBTO_CLASIFICADO"></td>
    <td style="background:#fefac0"><input type="text" style="width: 400px" class="form-control" id="validationCustom03" required=""  value="<?php echo $OBSERVACIONES_DOCUMENTO_CLASI ?>" name="OBSERVACIONES_DOCUMENTO_CLASI"></td>
    <td  style="background:#faebee">
           <strong>
          <center> <?php echo date('Y-m-d'); ?></center>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="FECHA_ULTIMA_DOCUMENTO">
           
           </td>
    </tr>
     <tr>
     
    <input type="hidden" value="hDatosCorpDOCUCLASIF" name="hDatosCorpDOCUCLASIF"/>     
 
    
  <tr>       
<th>
          

<?php if($conexion->variablespermisos('','DOCUMENTOS_CLASIFICADOS','guardar')=='si'){ ?>

<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardardatosclasificados">GUARDAR</button><?php } ?></th></tr>
           </tr>
         </table>
          </form>

            <tr>
            <form name="form_emai_documentosclasi" id="form_emai_documentosclasi">

            <td ><textarea placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES"  style="width: 500px;" name="docuclasif_ENVIAR_IMAIL" id="docuclasif_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $BODEGAS_ENVIAR_IMAIL; ?></textarea></td><br></br>
              <th> <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviar_email_docuclasif">ENVIAR POR EMAIL</button></th>   
         
          </tr>

						 
		 
						 
						 
<?php
$querycontras = $conexion->listado_docuclasificados1();
?>

<br />
<div class='table-responsive'>
<div align='right'>
</div>
<br />
<div id='employee_table'>
<tbody= 'font-style:italic;'>
<table class="table table-striped table-bordered" style="width:100%"  id='resetDOCUCLASIF' name='resetDOCUCLASIF'>
<tr style="text-align:center">
<th width="35%"style="background:#c9e8e8">ENVIAR POR EMAIL</th>  
<th width="20%"style="background:#c9e8e8">NOMBRE DEL DOCUMENTO</th>
<th width="20%"style="background:#c9e8e8">INFORMACIÓN</th>
<th width="20%"style="background:#c9e8e8">OBSERVACIONES</th>
<th width="20%"style="background:#c9e8e8">FECHA DE ÚLTIMA CARGA</th>

</tr>
<?php
while($row = mysqli_fetch_array($querycontras))
{
			if($row["INFORMACION_DOCUMEBTO_CLASIFICADO"]!=""){
$urlINFORMACION_DOCUMEBTO_CLASIFICADO = "<a target='_blank'
href='includes/archivos/".$row["INFORMACION_DOCUMEBTO_CLASIFICADO"]."'>Visualizar!</a>";
}else{
$urlINFORMACION_DOCUMEBTO_CLASIFICADO="";
}
?>
<tr style='background:#f5f9fc;text-align:center'>
<td style="text-align:center" >
<input type="checkbox" style="width:17%" class="form-check-input" name="documentosclasi[]" id="documentosclasi" value="<?php echo $row["id"]; ?>"/> </td>
<td ><?php echo $row["NOMBRE_DOCUMENTO_CALSIF"]; ?></td>
<td ><?php echo $urlINFORMACION_DOCUMEBTO_CLASIFICADO; ?></td>
<td ><?php echo $row["OBSERVACIONES_DOCUMENTO_CLASI"]; ?></td>
<td ><?php echo $row["FECHA_ULTIMA_DOCUMENTO"]; ?></td>

<td>
<?php if($conexion->variablespermisos('','DOCUMENTOS_CLASIFICADOS','modificar')=='si'){ ?>

<input type="button" name="view" value="MODIFICAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_datadocuclasificadosmodifica" /><?php } ?></td>
<td>
<?php if($conexion->variablespermisos('','DOCUMENTOS_CLASIFICADOS','borrar')=='si'){ ?>

<input type="button" name="view2" value="BORRAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_datadocuclasificadosborrar" />

<?php } ?></td>
</tr>
<?php
}
?>
</table>
</tbody>
</div>
</div>
</div> 
						 
		 
                       
               </div>
                </div>
   
				
				
<?php } ?>



</form>