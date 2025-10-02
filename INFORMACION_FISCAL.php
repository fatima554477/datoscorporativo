<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar8" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar8" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;INFORMACIÓN FISCAL</p><div  id="mensajeINFORMACIONFISCAL"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWINFORMACIONFISCAL; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWINFORMACIONFISCAL; ?>%</div>
								</div></div></strong>
	        <div id="target8" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
	<form class="row g-3 needs-validation was-validated" novalidate="" id="INFORMACIONFISCALform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
              <table class="table mb-0 table-striped">

                <tr>
            
                <th style="text-align:center" scope="col">INFORMACIÓN FISCAL</th>
                 </tr>
                </table>
          
             <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label">  ADJUNTAR LOGO DE LA EMPRESA:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_LOGO_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_LOGO_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_LOGO_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_LOGO_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_LOGO_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_LOGO_INFORMACION">
		<?php
		if($ADJUNTAR_LOGO_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_LOGO_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_LOGO_INFORMACION" id="ADJUNTAR_LOGO_INFORMACION"  >&nbsp;&nbsp;ENVIAR POR IMAIL	</div>	
	</div>


  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label">   ADJUNTAR GALERIA DE FOTOS DE PRODUCTOS O SERVICIOS:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_FOTOS_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_FOTOS_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_FOTOS_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_FOTOS_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_FOTOS_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_FOTOS_INFORMACION">
		<?php
		if($ADJUNTAR_FOTOS_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_FOTOS_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_FOTOS_INFORMACION_1" id="ADJUNTAR_FOTOS_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL	</div>
		
	</div>


  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> ADJUNTAR PRESENTACIÓN:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_PRESENTACION_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_PRESENTACION_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_PRESENTACION_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_PRESENTACION_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_PRESENTACION_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_PRESENTACION_INFORMACION">
		<?php
		if($ADJUNTAR_PRESENTACION_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_PRESENTACION_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_PRESENTACION_INFORMACION_1"   id="ADJUNTAR_PRESENTACION_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL </div>
		
	</div>


  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> LIGA DE FOTOS, VIDEOS Y/O PRESENTACIÓN:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_LIGA_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_LIGA_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_LIGA_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_LIGA_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_LIGA_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_LIGA_INFORMACION">
		<?php
		if($ADJUNTAR_LIGA_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_LIGA_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_LIGA_INFORMACION_1"  id="ADJUNTAR_LIGA_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL</div> 
		
	</div>


  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> CONTRATO PARA LLENADO DE CLIENTES:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_CONTRATO_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_CONTRATO_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_CONTRATO_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_CONTRATO_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_CONTRATO_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_CONTRATO_INFORMACION">
		<?php
		if($ADJUNTAR_CONTRATO_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_CONTRATO_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_CONTRATO_INFORMACION_1"  id="ADJUNTAR_CONTRATO_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL</div> 
	
	</div>  



  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> DESCARGAR CONTRATO PARA LLENADO DE PROVEEDORES:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_CONTPROV_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_CONTPROV_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_CONTPROV_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_CONTPROV_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_CONTPROV_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_CONTPROV_INFORMACION">
		<?php
		if($ADJUNTAR_CONTPROV_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_CONTPROV_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_CONTPROV_INFORMACION_1"  id="ADJUNTAR_CONTPROV_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL</div>
	
	</div>  



  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> DESCARGAR CONVENIOS:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_CONVENIOS_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_CONVENIOS_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_CONVENIOS_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_CONVENIOS_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_CONVENIOS_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_CONVENIOS_INFORMACION">
		<?php
		if($ADJUNTAR_CONVENIOS_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_CONVENIOS_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_CONVENIOS_INFORMACION_1"  id="ADJUNTAR_CONVENIOS_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL</div>
	
	</div>   


  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label">ADJUNTAR CONSTANCIA DE SITUACIÓN FISCAL:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_CONSFISCAL_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_CONSFISCAL_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_CONSFISCAL_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_CONSFISCAL_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_CONSFISCAL_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_CONSFISCAL_INFORMACION">
		<?php
		if($ADJUNTAR_CONSFISCAL_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_CONSFISCAL_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_CONSFISCAL_INFORMACION_1" id="ADJUNTAR_CONSFISCAL_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div>
	
	</div> 




  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label">ADJUNTAR OPINIÓN DE CUMPLIMIENTO:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_OPINION_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_OPINION_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_OPINION_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_OPINION_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_OPINION_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_OPINION_INFORMACION">
		<?php
		if($ADJUNTAR_OPINION_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_OPINION_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_OPINION_INFORMACION_1" id="ADJUNTAR_OPINION_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> 
		
	</div> 


  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label">ADJUNTAR RÉGIMEN FISCAL:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_REFISCAL_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_REFISCAL_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_REFISCAL_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_REFISCAL_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_REFISCAL_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_REFISCAL_INFORMACION">
		<?php
		if($ADJUNTAR_REFISCAL_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_REFISCAL_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_REFISCAL_INFORMACION_1"  id="ADJUNTAR_REFISCAL_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> 
		
	</div>
               
                <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> ADJUNTAR COMPROBANTE DE DOMICILIO:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_CDOMICI_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_CDOMICI_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_CDOMICI_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_CDOMICI_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_CDOMICI_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_CDOMICI_INFORMACION">
		<?php
		if($ADJUNTAR_CDOMICI_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_CDOMICI_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_CDOMICI_INFORMACION_1" id="ADJUNTAR_CDOMICI_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div>
		
	</div>        
    
    
  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> ESTADO DE CUENTA BANCARIO:</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_ESTCUENTA_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_ESTCUENTA_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_ESTCUENTA_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_ESTCUENTA_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_ESTCUENTA_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_ESTCUENTA_INFORMACION">
		<?php
		if($ADJUNTAR_ESTCUENTA_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_ESTCUENTA_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_ESTCUENTA_INFORMACION_1"  id="ADJUNTAR_ESTCUENTA_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> 
		
	</div>          



  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> ADJUNTAR ACTA CONSTITUTIVA ( PERSONA MORAL): </label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_ACTA_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_ACTA_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_ACTA_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_ACTA_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_ACTA_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_ACTA_INFORMACION">
		<?php
		if($ADJUNTAR_ACTA_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_ACTA_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_ACTA_INFORMACION_1" id="ADJUNTAR_ACTA_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div>
		
	</div>  
                               


                           <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> ADJUNTAR PODER NOTARIAL DEL REPRESENTANTE LEGAL:   </label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_PNOTARIAL_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_PNOTARIAL_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_PNOTARIAL_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_PNOTARIAL_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_PNOTARIAL_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_PNOTARIAL_INFORMACION">
		<?php
		if($ADJUNTAR_PNOTARIAL_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_PNOTARIAL_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_PNOTARIAL_INFORMACION_1"  id="ADJUNTAR_PNOTARIAL_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div>
	
	</div>     



  
  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label"> ADJUNTAR IDENTIFICACIÓN OFICIAL DEL REPRESENTANTE LEGAL: </label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_LEGAL_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_LEGAL_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_LEGAL_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_LEGAL_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_LEGAL_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_LEGAL_INFORMACION">
		<?php
		if($ADJUNTAR_LEGAL_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_LEGAL_INFORMACION."'>Visualizar!</a>"; 
		}?> </div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_LEGAL_INFORMACION_1" id="ADJUNTAR_LEGAL_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL </div>
		
	</div>     

 
  <div class="col-md-6">
	<strong>	<label for="formFileSm" class="form-label">  ADJUNTAR SEGURO DE RESPONSABILIDAD CIVIL:  </label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'ADJUNTAR_SEGURO_INFORMACION')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="ADJUNTAR_SEGURO_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer('ADJUNTAR_SEGURO_INFORMACION');" style="width:300px;" VALUE="<?php echo $ADJUNTAR_SEGURO_INFORMACION; ?>" required /></p>
		<input type="file" name="ADJUNTAR_SEGURO_INFORMACION" id="nono"/>
		<div id="1ADJUNTAR_SEGURO_INFORMACION">
		<?php
		if($ADJUNTAR_SEGURO_INFORMACION!=""){echo "<a target='_blank' href='includes/archivos/".$ADJUNTAR_SEGURO_INFORMACION."'>Visualizar!</a>"; 
		}?></div><br><input  class="form-check-input"  type="checkbox" style="width:7%" name="ADJUNTAR_SEGURO_INFORMACION_1" id="ADJUNTAR_SEGURO_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL </div> 
		
	</div>
    </table>
    <table  class="table mb-0 table-striped">
<tr style="background:#fefac0;">
<th style="text-align:center" scope="col">OBSERVACIONES</th>
<td ><textarea style="width:400px;" name="ADJUNTAR_LOGO_OBSERVACIONES" class="form-control" aria-label="With textarea"><?php echo $ADJUNTAR_LOGO_OBSERVACIONES; ?></textarea></td><br></br>
           <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>   
           <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA">
           
           </td>
           </tr>
          </table>  
            
    <input type="hidden" value="hDatosCorpinfofiscal" name="hDatosCorpinfofiscal"/>     
 
    <table>
  <tr>       
<th>
          
<?php if($conexion->variablespermisos('','INFORMACION_FISCAL','guardar')=='si'){ ?>

<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardarinformacionfiscal">GUARDAR</button><?php } ?></th>
           </tr></table>

         <table>
            <tr>
        
            <th><?php if($conexion->variablespermisos('','INFORMACION_FISCAL','email')=='si'){ ?><textarea placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES"  style="width: 500px;" name="infofiscaladj_ENVIAR_IMAIL" id="infofiscaladj_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $BODEGAS_ENVIAR_IMAIL; ?></textarea><br></br>
               <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviari_email_infofiscaladj">ENVIAR POR EMAIL</button><?php } ?></th>   
         
          </tr>
            </table>
  </form>
     
                         </div>






<!--



<?php
//$querycontras = $conexion->listado_docs_info_fiscal1();
?>

<br />
<div class='table-responsive'>
<div align='right'>
</div>
<br />
<div class="card-body">
<tbody= 'font-style:italic;'>
<table class="table table-striped table-bordered" style="width:100%"  id='resetdocs_info_fiscal' name='resetdocs_info_fiscal'>
<tr style="text-align:center">

<th width="20%"style="background:#c9e8e8"> LOGOTIPO</th>
<th width="20%"style="background:#c9e8e8">GALERIA DE FOTOS DE PRODUCTOS O SERVICIOS</th>
<th width="20%"style="background:#c9e8e8">PRESENTACIÓN</th>
<th width="20%"style="background:#c9e8e8">LIGA DE FOTOS, VIDEOS Y/O PRESENTACIÓN</th>
<th width="20%"style="background:#c9e8e8">CONTRATO PARA LLENADO DE CLIENTES</th>
<th width="20%"style="background:#c9e8e8"> CONTRATO PARA LLENADO DE PROVEEDORES</th>
<th width="20%"style="background:#c9e8e8">CONVENIOS</th>
<th width="20%"style="background:#c9e8e8">CONSTANCIA DE SITUACIÓN FISCAL</th>
<th width="20%"style="background:#c9e8e8">OPINIÓN DE CUMPLIMIENTO</th>
<th width="20%"style="background:#c9e8e8">RÉGIMEN FISCAL</th>
<th width="20%"style="background:#c9e8e8">COMPROBANTE DE DOMICILIO</th>
<th width="20%"style="background:#c9e8e8">ESTADO DE CUENTA BANCARIO</th>
<th width="20%"style="background:#c9e8e8">ACTA CONSTITUTIVA ( PERSONA MORAL)</th>
<th width="20%"style="background:#c9e8e8">PODER NOTARIAL DEL REPRESENTANTE LEGAL</th>
<th width="20%"style="background:#c9e8e8">IDENTIFICACIÓN OFICIAL DEL REPRESENTANTE LEGAL</th>
<th width="20%"style="background:#c9e8e8">SEGURO DE RESPONSABILIDAD CIVIL</th>
<th width="20%"style="background:#c9e8e8">OBSERVACIONES</th>
<th width="20%"style="background:#c9e8e8">FECHA DE ÚLTIMA CARGA</th>
</tr>
<?php
/*
while($row = mysqli_fetch_array($querycontras))
{
	
	
if($row["ADJUNTAR_LOGO_INFORMACION"]!=""){
$urlADJUNTAR_LOGO_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_LOGO_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_LOGO_INFORMACION="";
}
if($row["ADJUNTAR_FOTOS_INFORMACION"]!=""){
$urlADJUNTAR_FOTOS_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_FOTOS_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_FOTOS_INFORMACION="";
}
if($row["ADJUNTAR_PRESENTACION_INFORMACION"]!=""){
$urlADJUNTAR_PRESENTACION_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_PRESENTACION_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_PRESENTACION_INFORMACION="";
}
if($row["ADJUNTAR_LIGA_INFORMACION"]!=""){
$urlADJUNTAR_LIGA_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_LIGA_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_LIGA_INFORMACION="";
}
if($row["ADJUNTAR_CONTRATO_INFORMACION"]!=""){
$urlADJUNTAR_CONTRATO_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_CONTRATO_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_CONTRATO_INFORMACION="";
}
if($row["ADJUNTAR_CONTPROV_INFORMACION"]!=""){
$urlADJUNTAR_CONTPROV_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_CONTPROV_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_CONTPROV_INFORMACION="";
}
if($row["ADJUNTAR_CONVENIOS_INFORMACION"]!=""){
$urlADJUNTAR_CONVENIOS_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_CONVENIOS_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_CONVENIOS_INFORMACION="";
}
if($row["ADJUNTAR_CONSFISCAL_INFORMACION"]!=""){
$urlADJUNTAR_CONSFISCAL_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_CONSFISCAL_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_CONSFISCAL_INFORMACION="";
}
if($row["ADJUNTAR_OPINION_INFORMACION"]!=""){
$urlADJUNTAR_OPINION_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_OPINION_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_OPINION_INFORMACION="";
}
if($row["ADJUNTAR_REFISCAL_INFORMACION"]!=""){
$urlADJUNTAR_REFISCAL_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_REFISCAL_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_REFISCAL_INFORMACION="";
}
if($row["ADJUNTAR_CDOMICI_INFORMACION"]!=""){
$urlADJUNTAR_CDOMICI_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_CDOMICI_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_CDOMICI_INFORMACION="";
}
if($row["ADJUNTAR_ESTCUENTA_INFORMACION"]!=""){
$urlADJUNTAR_ESTCUENTA_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_ESTCUENTA_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_ESTCUENTA_INFORMACION="";
}
if($row["ADJUNTAR_ACTA_INFORMACION"]!=""){
$urlADJUNTAR_ACTA_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_ACTA_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_ACTA_INFORMACION="";
}
if($row["ADJUNTAR_PNOTARIAL_INFORMACION"]!=""){
$urlADJUNTAR_PNOTARIAL_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_PNOTARIAL_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_PNOTARIAL_INFORMACION="";
}
if($row["ADJUNTAR_LEGAL_INFORMACION"]!=""){
$urlADJUNTAR_LEGAL_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_LEGAL_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_LEGAL_INFORMACION="";
}
if($row["ADJUNTAR_SEGURO_INFORMACION"]!=""){
$urlADJUNTAR_SEGURO_INFORMACION = "<a target='_blank'
href='includes/archivos/".$row["ADJUNTAR_SEGURO_INFORMACION"]."'>Visualizar!</a>";
}else{
$urlADJUNTAR_SEGURO_INFORMACION="";
}	
	
	*/
?>
<tr style='background:#f5f9fc;text-align:center'>

<td ><?php //echo $urlADJUNTAR_LOGO_INFORMACION; ?></td>
<td ><?php //echo $urlADJUNTAR_FOTOS_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_PRESENTACION_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_LIGA_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_CONTRATO_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_CONTPROV_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_CONVENIOS_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_CONSFISCAL_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_OPINION_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_REFISCAL_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_CDOMICI_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_ESTCUENTA_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_ACTA_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_PNOTARIAL_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_LEGAL_INFORMACION; ?></td>
<td ><?php //eecho $urlADJUNTAR_SEGURO_INFORMACION; ?></td>
<td ><?php //eecho $row['ADJUNTAR_LOGO_OBSERVACIONES']; ?></td>
<td ><?php //eecho $row['ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA']; ?></td>
<td><input type="button" name="view" value="MODIFICAR" id="<?php //eecho $row["id"]; ?>" class="btn btn-info btn-xs view_datadocsinfofiscalmodifica" /></td>
<td><input type="button" name="view2" value="BORRAR" id="<?php //eecho $row["id"]; ?>" class="btn btn-info btn-xs view_datadocsinfofiscalborrar" /></td>
</tr>
<?php
//}
?>
</table>
</tbody>
</div>
</div>
</div> -->


















               </div>
                </div>