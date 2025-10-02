<div id="content">     
			<hr/>
	<STRONG>		  <P class="mb-0 text-uppercase" ><img src="includes/contraer31.png" id="mostrar1" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar1" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp; COLABORADORES RH
</P><div  id="mensajeADJUNTOCOL">							                  
						<div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $datoscolaboradorporcentaje ; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $datoscolaboradorporcentaje ; ?>%</div>
								</div>
                               </div></STRONG>
	        <div id="target1" style="display:block;" class="content2">
        <div class="card">
          <div class="card-body">
<?php 
if($fechaIngresocoordina==true){
	echo "<strong>FECHA DE INGRESO: ".$fechaIngresocoordina.'</strong><BR/><BR/>';
}
?>
     		  
	<form class="row g-3 needs-validation was-validated" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" novalidate="" enctype="multipart/form-data" id="DATOSCOLABORADORESform">
	
	

	
	<input type="hidden" name="DATOS_COLABORADORES" value="DATOS_COLABORADORES" />
	
	
    

    
		 
 
 
                     <div class="col-md-6">
					 <strong><label  class="form-label"> ESTATUS ACTUAL</label></strong>
                    <div class="input-group">
                        <select class="form-select" id="inputGroupSelect04" name="ESTATUS_CRM_ACTIVOBAJA" required>

                          <option <?php if($ESTATUS_CRM_ACTIVOBAJA=='ACTIVO'){ echo "selected"; } ?> value="ACTIVO">ACTIVO</option>
                          <option <?php if($ESTATUS_CRM_ACTIVOBAJA=='BAJA'){ echo "selected"; } ?> value="BAJA">BAJA</option>
                        </select>
                        <button class="btn btn-outline-secondary" type="button" >status</button>
                      </div>
                    </div>
 
					 
					 
					 
	<div class="col-md-4">
	<strong><label for="validationCustom02"  class="form-label"> STATUS DE CARGA DE INFORMACION:</label></strong>
	<div class="input-group">
	<select class="form-select" name="STATUS_CARGA_INFORMACION" id="inputGroupSelect04" required="">
	<option ></option>
	<option <?php if($STATUS_CARGA_INFORMACION=='ANIMADOR_COORDINADOR'){ echo "selected"; } ?> value="ANIMADOR_COORDINADOR">ANIMADOR/COORDINADOR</option>
	<option <?php if($STATUS_CARGA_INFORMACION=='COLABORADOR'){ echo "selected"; } ?> value="COLABORADOR">COLABORADOR</option>
	</select>
	</div>
	</div>
                <hr>
								

	

<div class="col-md-6">
	<strong>	<label for="formFileSm"  class="form-label">  SUBIR ACTA NACIMIENTO  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_ACTA_NACIMIENTO')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_ACTA_NACIMIENTO" type="text" onkeydown="return false" onclick="file_explorer('F_ACTA_NACIMIENTO');" style="width:300px;" VALUE="<?php echo $F_ACTA_NACIMIENTO; ?>" required /></p>
		<input type="file" name="F_ACTA_NACIMIENTO" id="nono"/>
		<div id="1F_ACTA_NACIMIENTO">
		<?php
		if($F_ACTA_NACIMIENTO!=""){echo "<a target='_blank' href='includes/archivos/".$F_ACTA_NACIMIENTO."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
	<strong>	<label for="formFileSm"  class="form-label">  SUBIR COMPROBANTE DOMICILIO  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_COMPROBANTE_DOMICILIO')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_COMPROBANTE_DOMICILIO" type="text" onkeydown="return false" onclick="file_explorer('F_COMPROBANTE_DOMICILIO');" style="width:300px;" VALUE="<?php echo $F_COMPROBANTE_DOMICILIO; ?>" required /></p>
		<input type="file" name="F_COMPROBANTE_DOMICILIO" id="nono"/>
		<div id="1F_COMPROBANTE_DOMICILIO">
		<?php
		if($F_COMPROBANTE_DOMICILIO!=""){echo "<a target='_blank' href='includes/archivos/".$F_COMPROBANTE_DOMICILIO."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CONSTANCIA SITUACION FISCAL  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONSTANCIA_SITUACION_FISCAL')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONSTANCIA_SITUACION_FISCAL" type="text" onkeydown="return false" onclick="file_explorer('F_CONSTANCIA_SITUACION_FISCAL');" style="width:300px;" VALUE="<?php echo $F_CONSTANCIA_SITUACION_FISCAL; ?>" required /></p>
		<input type="file" name="F_CONSTANCIA_SITUACION_FISCAL" id="nono"/>
		<div id="1F_CONSTANCIA_SITUACION_FISCAL">
		<?php
		if($F_CONSTANCIA_SITUACION_FISCAL!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONSTANCIA_SITUACION_FISCAL."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR RFC  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_RFC')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_RFC" type="text" onkeydown="return false" onclick="file_explorer('F_RFC');" style="width:300px;" VALUE="<?php echo $F_RFC; ?>" required /></p>
		<input type="file" name="F_RFC" id="nono"/>
		<div id="1F_RFC">
		<?php
		if($F_RFC!=""){echo "<a target='_blank' href='includes/archivos/".$F_RFC."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">   SUBIR CURP  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CURP')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CURP" type="text" onkeydown="return false" onclick="file_explorer('F_CURP');" style="width:300px;" VALUE="<?php echo $F_CURP; ?>" required /></p>
		<input type="file" name="F_CURP" id="nono"/>
		<div id="1F_CURP">
		<?php
		if($F_CURP!=""){echo "<a target='_blank' href='includes/archivos/".$F_CURP."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR ALTA SEGURO SOCIAL  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_ALTA_SEGURO_SOCIAL')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_ALTA_SEGURO_SOCIAL" type="text" onkeydown="return false" onclick="file_explorer('F_ALTA_SEGURO_SOCIAL');" style="width:300px;" VALUE="<?php echo $F_ALTA_SEGURO_SOCIAL; ?>" required /></p>
		<input type="file" name="F_ALTA_SEGURO_SOCIAL" id="nono"/>
		<div id="1F_ALTA_SEGURO_SOCIAL">
		<?php
		if($F_ALTA_SEGURO_SOCIAL!=""){echo "<a target='_blank' href='includes/archivos/".$F_ALTA_SEGURO_SOCIAL."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>

	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label"> SUBIR INE FRENTE  (FORMATO PDF O JPG,JPG)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_INE_FRENTE')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_INE_FRENTE" type="text" onkeydown="return false" onclick="file_explorer('F_INE_FRENTE');" style="width:300px;" VALUE="<?php echo $F_INE_FRENTE; ?>" required /></p>
		<input type="file" name="F_INE_FRENTE" id="nono"/>
		<div id="1F_INE_FRENTE">
		<?php
		if($F_INE_FRENTE!=""){echo "<a target='_blank' href='includes/archivos/".$F_INE_FRENTE."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
	<strong>	<label for="formFileSm"  class="form-label">  SUBIR INE REVERSO  (FORMATO PDF O JPG,JPG)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_INE_REVERSO')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_INE_REVERSO" type="text" onkeydown="return false" onclick="file_explorer('F_INE_REVERSO');" style="width:300px;" VALUE="<?php echo $F_INE_REVERSO; ?>" required /></p>
		<input type="file" name="F_INE_REVERSO" id="nono"/>
		<div id="1F_INE_REVERSO">
		<?php
		if($F_INE_REVERSO!=""){echo "<a target='_blank' href='includes/archivos/".$F_INE_REVERSO."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label"> SUBIR FOTO ESTADO CUENTA BANCARIO  (FORMATO JPG O  PJEG)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_FOTO_ESTADO_CUENTA_BANCARIO')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_FOTO_ESTADO_CUENTA_BANCARIO" type="text" onkeydown="return false" onclick="file_explorer('F_FOTO_ESTADO_CUENTA_BANCARIO');" style="width:300px;" VALUE="<?php echo $F_FOTO_ESTADO_CUENTA_BANCARIO; ?>" required /></p>
		<input type="file" name="F_FOTO_ESTADO_CUENTA_BANCARIO" id="nono"/>
		<div id="1F_FOTO_ESTADO_CUENTA_BANCARIO">
		<?php
		if($F_FOTO_ESTADO_CUENTA_BANCARIO!=""){echo "<a target='_blank' href='includes/archivos/".$F_FOTO_ESTADO_CUENTA_BANCARIO."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR DOCUMENTO CREDITO INFONAVIT  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_DOCUMENTO_CREDITO_INFONAVIT')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_DOCUMENTO_CREDITO_INFONAVIT" type="text" onkeydown="return false" onclick="file_explorer('F_DOCUMENTO_CREDITO_INFONAVIT');" style="width:300px;" VALUE="<?php echo $F_DOCUMENTO_CREDITO_INFONAVIT; ?>" required /></p>
		<input type="file" name="F_DOCUMENTO_CREDITO_INFONAVIT" id="nono"/>
		<div id="1F_DOCUMENTO_CREDITO_INFONAVIT">
		<?php
		if($F_DOCUMENTO_CREDITO_INFONAVIT!=""){echo "<a target='_blank' href='includes/archivos/".$F_DOCUMENTO_CREDITO_INFONAVIT."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CARTA DE RECOMENDACION 1  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CARTA_DE_RECOMENDACION_1')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CARTA_DE_RECOMENDACION_1" type="text" onkeydown="return false" onclick="file_explorer('F_CARTA_DE_RECOMENDACION_1');" style="width:300px;" VALUE="<?php echo $F_CARTA_DE_RECOMENDACION_1; ?>" required /></p>
		<input type="file" name="F_CARTA_DE_RECOMENDACION_1" id="nono"/>
		<div id="1F_CARTA_DE_RECOMENDACION_1">
		<?php
		if($F_CARTA_DE_RECOMENDACION_1!=""){echo "<a target='_blank' href='includes/archivos/".$F_CARTA_DE_RECOMENDACION_1."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CARTA DE RECOMENDACION 2   (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CARTA_DE_RECOMENDACION_2')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CARTA_DE_RECOMENDACION_2" type="text" onkeydown="return false" onclick="file_explorer('F_CARTA_DE_RECOMENDACION_2');" style="width:300px;" VALUE="<?php echo $F_CARTA_DE_RECOMENDACION_2; ?>" required /></p>
		<input type="file" name="F_CARTA_DE_RECOMENDACION_2" id="nono"/>
		<div id="1F_CARTA_DE_RECOMENDACION_2">
		<?php
		if($F_CARTA_DE_RECOMENDACION_2!=""){echo "<a target='_blank' href='includes/archivos/".$F_CARTA_DE_RECOMENDACION_2."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CARTA DE RECOMENDACION 3  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CARTA_DE_RECOMENDACION_3')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CARTA_DE_RECOMENDACION_3" type="text" onkeydown="return false" onclick="file_explorer('F_CARTA_DE_RECOMENDACION_3');" style="width:300px;" VALUE="<?php echo $F_CARTA_DE_RECOMENDACION_3; ?>" required /></p>
		<input type="file" name="F_CARTA_DE_RECOMENDACION_3" id="nono"/>
		<div id="1F_CARTA_DE_RECOMENDACION_3">
		<?php
		if($F_CARTA_DE_RECOMENDACION_3!=""){echo "<a target='_blank' href='includes/archivos/".$F_CARTA_DE_RECOMENDACION_3."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CONSTANCIA DE CURSOS  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONSTANCIA_DE_CURSOS')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONSTANCIA_DE_CURSOS" type="text" onkeydown="return false" onclick="file_explorer('F_CONSTANCIA_DE_CURSOS');" style="width:300px;" VALUE="<?php echo $F_CONSTANCIA_DE_CURSOS; ?>" required /></p>
		<input type="file" name="F_CONSTANCIA_DE_CURSOS" id="nono"/>
		<div id="1F_CONSTANCIA_DE_CURSOS">
		<?php
		if($F_CONSTANCIA_DE_CURSOS!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONSTANCIA_DE_CURSOS."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CONSTANCIA ESTUDIOS  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONSTANCIA_ESTUDIOS')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONSTANCIA_ESTUDIOS" type="text" onkeydown="return false" onclick="file_explorer('F_CONSTANCIA_ESTUDIOS');" style="width:300px;" VALUE="<?php echo $F_CONSTANCIA_ESTUDIOS; ?>" required /></p>
		<input type="file" name="F_CONSTANCIA_ESTUDIOS" id="nono"/>
		<div id="1F_CONSTANCIA_ESTUDIOS">
		<?php
		if($F_CONSTANCIA_ESTUDIOS!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONSTANCIA_ESTUDIOS."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
	<strong>	<label for="formFileSm"  class="form-label">  SUBIR CERTIFICADO VACUNA 1  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CERTIFICADO_VACUNA_1')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CERTIFICADO_VACUNA_1" type="text" onkeydown="return false" onclick="file_explorer('F_CERTIFICADO_VACUNA_1');" style="width:300px;" VALUE="<?php echo $F_CERTIFICADO_VACUNA_1; ?>" required /></p>
		<input type="file" name="F_CERTIFICADO_VACUNA_1" id="nono"/>
		<div id="1F_CERTIFICADO_VACUNA_1">
		<?php
		if($F_CERTIFICADO_VACUNA_1!=""){echo "<a target='_blank' href='includes/archivos/".$F_CERTIFICADO_VACUNA_1."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CERTIFICADO VACUNA 2  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CERTIFICADO_VACUNA_2')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CERTIFICADO_VACUNA_2" type="text" onkeydown="return false" onclick="file_explorer('F_CERTIFICADO_VACUNA_2');" style="width:300px;" VALUE="<?php echo $F_CERTIFICADO_VACUNA_2; ?>" required /></p>
		<input type="file" name="F_CERTIFICADO_VACUNA_2" id="nono"/>
		<div id="1F_CERTIFICADO_VACUNA_2">
		<?php
		if($F_CERTIFICADO_VACUNA_2!=""){echo "<a target='_blank' href='includes/archivos/".$F_CERTIFICADO_VACUNA_2."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CERTIFICADO VACUNA 3  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CERTIFICADO_VACUNA_3')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CERTIFICADO_VACUNA_3" type="text" onkeydown="return false" onclick="file_explorer('F_CERTIFICADO_VACUNA_3');" style="width:300px;" VALUE="<?php echo $F_CERTIFICADO_VACUNA_3; ?>" required /></p>
		<input type="file" name="F_CERTIFICADO_VACUNA_3" id="nono"/>
		<div id="1F_CERTIFICADO_VACUNA_3">
		<?php
		if($F_CERTIFICADO_VACUNA_3!=""){echo "<a target='_blank' href='includes/archivos/".$F_CERTIFICADO_VACUNA_3."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CERTIFICADO VACUNA 4  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CERTIFICADO_VACUNA_4')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CERTIFICADO_VACUNA_4" type="text" onkeydown="return false" onclick="file_explorer('F_CERTIFICADO_VACUNA_4');" style="width:300px;" VALUE="<?php echo $F_CERTIFICADO_VACUNA_4; ?>" required /></p>
		<input type="file" name="F_CERTIFICADO_VACUNA_4" id="nono"/>
		<div id="1F_CERTIFICADO_VACUNA_4">
		<?php
		if($F_CERTIFICADO_VACUNA_4!=""){echo "<a target='_blank' href='includes/archivos/".$F_CERTIFICADO_VACUNA_4."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR CURRICULUM VITAE  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CURRICULUM_VITAE')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CURRICULUM_VITAE" type="text" onkeydown="return false" onclick="file_explorer('F_CURRICULUM_VITAE');" style="width:300px;" VALUE="<?php echo $F_CURRICULUM_VITAE; ?>" required /></p>
		<input type="file" name="F_CURRICULUM_VITAE" id="nono"/>
		<div id="1F_CURRICULUM_VITAE">
		<?php
		if($F_CURRICULUM_VITAE!=""){echo "<a target='_blank' href='includes/archivos/".$F_CURRICULUM_VITAE."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR LICENCIA CONDUCIR DE FRENTE  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_LICENCIA_CONDUCIR')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_LICENCIA_CONDUCIR" type="text" onkeydown="return false" onclick="file_explorer('F_LICENCIA_CONDUCIR');" style="width:300px;" VALUE="<?php echo $F_LICENCIA_CONDUCIR; ?>" required /></p>
		<input type="file" name="F_LICENCIA_CONDUCIR" id="nono"/>
		<div id="1F_LICENCIA_CONDUCIR">
		<?php
		if($F_LICENCIA_CONDUCIR!=""){echo "<a target='_blank' href='includes/archivos/".$F_LICENCIA_CONDUCIR."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR LICENCIA DE CONDUCIR DE REVERSO (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_LICENCIA_DE_CONDUCIR')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_LICENCIA_DE_CONDUCIR" type="text" onkeydown="return false" onclick="file_explorer('F_LICENCIA_DE_CONDUCIR');" style="width:300px;" VALUE="<?php echo $F_LICENCIA_DE_CONDUCIR; ?>" required /></p>
		<input type="file" name="F_LICENCIA_DE_CONDUCIR" id="nono"/>
		<div id="1F_LICENCIA_DE_CONDUCIR">
		<?php
		if($F_LICENCIA_DE_CONDUCIR!=""){echo "<a target='_blank' href='includes/archivos/".$F_LICENCIA_DE_CONDUCIR."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR PASAPORTE  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_PASAPORTE')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_PASAPORTE" type="text" onkeydown="return false" onclick="file_explorer('F_PASAPORTE');" style="width:300px;" VALUE="<?php echo $F_PASAPORTE; ?>" required /></p>
		<input type="file" name="F_PASAPORTE" id="nono"/>
		<div id="1F_PASAPORTE">
		<?php
		if($F_PASAPORTE!=""){echo "<a target='_blank' href='includes/archivos/".$F_PASAPORTE."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR VISA AMERICANA  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_VISA_AMERICANA')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_VISA_AMERICANA" type="text" onkeydown="return false" onclick="file_explorer('F_VISA_AMERICANA');" style="width:300px;" VALUE="<?php echo $F_VISA_AMERICANA; ?>" required /></p>
		<input type="file" name="F_VISA_AMERICANA" id="nono"/>
		<div id="1F_VISA_AMERICANA">
		<?php
		if($F_VISA_AMERICANA!=""){echo "<a target='_blank' href='includes/archivos/".$F_VISA_AMERICANA."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
	
<div class="col-md-6">
		<strong><label for="formFileSm"  class="form-label">  SUBIR FM3 EN CASO DE SER EXTRANJERO  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_FM3_EN_CASO_DE_SER_EXTRANJERO')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_FM3_EN_CASO_DE_SER_EXTRANJERO" type="text" onkeydown="return false" onclick="file_explorer('F_FM3_EN_CASO_DE_SER_EXTRANJERO');" style="width:300px;" VALUE="<?php echo $F_FM3_EN_CASO_DE_SER_EXTRANJERO; ?>" required /></p>
		<input type="file" name="F_FM3_EN_CASO_DE_SER_EXTRANJERO" id="nono"/>
		<div id="1F_FM3_EN_CASO_DE_SER_EXTRANJERO">
		<?php
		if($F_FM3_EN_CASO_DE_SER_EXTRANJERO!=""){echo "<a target='_blank' href='includes/archivos/".$F_FM3_EN_CASO_DE_SER_EXTRANJERO."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
        <strong><label for="formFileSm"  class="form-label">  SUBIR CARTILLA LIBERADA  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CARTILLA_LIBERADA')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CARTILLA_LIBERADA" type="text" onkeydown="return false" onclick="file_explorer('F_CARTILLA_LIBERADA');" style="width:300px;" VALUE="<?php echo $F_CARTILLA_LIBERADA; ?>" required /></p>
		<input type="file" name="F_CARTILLA_LIBERADA" id="nono"/>
		<div id="1F_CARTILLA_LIBERADA">
		<?php
		if($F_CARTILLA_LIBERADA!=""){echo "<a target='_blank' href='includes/archivos/".$F_CARTILLA_LIBERADA."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
      <strong><label for="formFileSm"  class="form-label">SUBIR FOTO ACTUAL (FORMATO JPG O  PJEG) </label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_FOTO_ACTUAL')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_FOTO_ACTUAL" type="text" onkeydown="return false" onclick="file_explorer('F_FOTO_ACTUAL');" style="width:300px;" VALUE="<?php echo $F_FOTO_ACTUAL; ?>" required /></p>
		<input type="file" name="F_FOTO_ACTUAL" id="nono"/>
		<div id="1F_FOTO_ACTUAL">
		<?php
		if($F_FOTO_ACTUAL!=""){echo "<a target='_blank' href='includes/archivos/".$F_FOTO_ACTUAL."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
   <strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO LABORAL 1  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_LABORAL_EPC_1')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_LABORAL_EPC_1" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_LABORAL_EPC_1');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_LABORAL_EPC_1; ?>" required /></p>
		<input type="file" name="F_CONTRATO_LABORAL_EPC_1" id="nono"/>
		<div id="1F_CONTRATO_LABORAL_EPC_1">
		<?php
		if($F_CONTRATO_LABORAL_EPC_1!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_LABORAL_EPC_1."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
     <strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO LABORAL EPC 2  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_LABORAL_EPC_2')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_LABORAL_EPC_2" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_LABORAL_EPC_2');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_LABORAL_EPC_2; ?>" required /></p>
		<input type="file" name="F_CONTRATO_LABORAL_EPC_2" id="nono"/>
		<div id="1F_CONTRATO_LABORAL_EPC_2">
		<?php
		if($F_CONTRATO_LABORAL_EPC_2!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_LABORAL_EPC_2."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO LABORAL EPC 3  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_LABORAL_EPC_3')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_LABORAL_EPC_3" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_LABORAL_EPC_3');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_LABORAL_EPC_3; ?>" required /></p>
		<input type="file" name="F_CONTRATO_LABORAL_EPC_3" id="nono"/>
		<div id="1F_CONTRATO_LABORAL_EPC_3">
		<?php
		if($F_CONTRATO_LABORAL_EPC_3!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_LABORAL_EPC_3."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO LABORAL EPC 4  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_LABORAL_EPC_4')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_LABORAL_EPC_4" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_LABORAL_EPC_4');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_LABORAL_EPC_4; ?>" required /></p>
		<input type="file" name="F_CONTRATO_LABORAL_EPC_4" id="nono"/>
		<div id="1F_CONTRATO_LABORAL_EPC_4">
		<?php
		if($F_CONTRATO_LABORAL_EPC_4!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_LABORAL_EPC_4."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO LABORAL EPC 5  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_LABORAL_EPC_5')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_LABORAL_EPC_5" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_LABORAL_EPC_5');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_LABORAL_EPC_5; ?>" required /></p>
		<input type="file" name="F_CONTRATO_LABORAL_EPC_5" id="nono"/>
		<div id="1F_CONTRATO_LABORAL_EPC_5">
		<?php
		if($F_CONTRATO_LABORAL_EPC_5!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_LABORAL_EPC_5."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO LABORAL EPC 6  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_LABORAL_EPC_6')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_LABORAL_EPC_6" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_LABORAL_EPC_6');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_LABORAL_EPC_6; ?>" required /></p>
		<input type="file" name="F_CONTRATO_LABORAL_EPC_6" id="nono"/>
		<div id="1F_CONTRATO_LABORAL_EPC_6">
		<?php
		if($F_CONTRATO_LABORAL_EPC_6!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_LABORAL_EPC_6."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO LABORAL EPC 7  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_LABORAL_EPC_7')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_LABORAL_EPC_7" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_LABORAL_EPC_7');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_LABORAL_EPC_7; ?>" required /></p>
		<input type="file" name="F_CONTRATO_LABORAL_EPC_7" id="nono"/>
		<div id="1F_CONTRATO_LABORAL_EPC_7">
		<?php
		if($F_CONTRATO_LABORAL_EPC_7!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_LABORAL_EPC_7."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO LABORAL EPC 8  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_LABORAL_EPC_8')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_LABORAL_EPC_8" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_LABORAL_EPC_8');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_LABORAL_EPC_8; ?>" required /></p>
		<input type="file" name="F_CONTRATO_LABORAL_EPC_8" id="nono"/>
		<div id="1F_CONTRATO_LABORAL_EPC_8">
		<?php
		if($F_CONTRATO_LABORAL_EPC_8!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_LABORAL_EPC_8."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO DE CONFIDENCIALIDAD  ENTRADA EPC  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_CONF_ENTRADA_EPC')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_CONF_ENTRADA_EPC" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_CONF_ENTRADA_EPC');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_CONF_ENTRADA_EPC; ?>" required /></p>
		<input type="file" name="F_CONTRATO_CONF_ENTRADA_EPC" id="nono"/>
		<div id="1F_CONTRATO_CONF_ENTRADA_EPC">
		<?php
		if($F_CONTRATO_CONF_ENTRADA_EPC!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_CONF_ENTRADA_EPC."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR REGLAMENTO FIRMADO  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_REGLAMENTO_FIRMADO')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_REGLAMENTO_FIRMADO" type="text" onkeydown="return false" onclick="file_explorer('F_REGLAMENTO_FIRMADO');" style="width:300px;" VALUE="<?php echo $F_REGLAMENTO_FIRMADO; ?>" required /></p>
		<input type="file" name="F_REGLAMENTO_FIRMADO" id="nono"/>
		<div id="1F_REGLAMENTO_FIRMADO">
		<?php
		if($F_REGLAMENTO_FIRMADO!=""){echo "<a target='_blank' href='includes/archivos/".$F_REGLAMENTO_FIRMADO."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CODIGO CONDUCTA FIRMADO  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CODIGO_CONDUCTA_FIRMADO')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CODIGO_CONDUCTA_FIRMADO" type="text" onkeydown="return false" onclick="file_explorer('F_CODIGO_CONDUCTA_FIRMADO');" style="width:300px;" VALUE="<?php echo $F_CODIGO_CONDUCTA_FIRMADO; ?>" required /></p>
		<input type="file" name="F_CODIGO_CONDUCTA_FIRMADO" id="nono"/>
		<div id="1F_CODIGO_CONDUCTA_FIRMADO">
		<?php
		if($F_CODIGO_CONDUCTA_FIRMADO!=""){echo "<a target='_blank' href='includes/archivos/".$F_CODIGO_CONDUCTA_FIRMADO."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR POLITICAS EMPRESA FIRMADO  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_POLITICAS_EMPRESA_FIRMADO')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_POLITICAS_EMPRESA_FIRMADO" type="text" onkeydown="return false" onclick="file_explorer('F_POLITICAS_EMPRESA_FIRMADO');" style="width:300px;" VALUE="<?php echo $F_POLITICAS_EMPRESA_FIRMADO; ?>" required /></p>
		<input type="file" name="F_POLITICAS_EMPRESA_FIRMADO" id="nono"/>
		<div id="1F_POLITICAS_EMPRESA_FIRMADO">
		<?php
		if($F_POLITICAS_EMPRESA_FIRMADO!=""){echo "<a target='_blank' href='includes/archivos/".$F_POLITICAS_EMPRESA_FIRMADO."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CARTA RENUNCIA 1 (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CARTA_RENUNCIA_1')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CARTA_RENUNCIA_1" type="text" onkeydown="return false" onclick="file_explorer('F_CARTA_RENUNCIA_1');" style="width:300px;" VALUE="<?php echo $F_CARTA_RENUNCIA_1; ?>" required /></p>
		<input type="file" name="F_CARTA_RENUNCIA_1" id="nono"/>
		<div id="1F_CARTA_RENUNCIA_1">
		<?php
		if($F_CARTA_RENUNCIA_1!=""){echo "<a target='_blank' href='includes/archivos/".$F_CARTA_RENUNCIA_1."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CARTA RENUNCIA 2  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CARTA_RENUNCIA_2')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CARTA_RENUNCIA_2" type="text" onkeydown="return false" onclick="file_explorer('F_CARTA_RENUNCIA_2');" style="width:300px;" VALUE="<?php echo $F_CARTA_RENUNCIA_2; ?>" required /></p>
		<input type="file" name="F_CARTA_RENUNCIA_2" id="nono"/>
		<div id="1F_CARTA_RENUNCIA_2">
		<?php
		if($F_CARTA_RENUNCIA_2!=""){echo "<a target='_blank' href='includes/archivos/".$F_CARTA_RENUNCIA_2."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CALCULO FINIQUITO 1  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CALCULO_FINIQUITO_1')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CALCULO_FINIQUITO_1" type="text" onkeydown="return false" onclick="file_explorer('F_CALCULO_FINIQUITO_1');" style="width:300px;" VALUE="<?php echo $F_CALCULO_FINIQUITO_1; ?>" required /></p>
		<input type="file" name="F_CALCULO_FINIQUITO_1" id="nono"/>
		<div id="1F_CALCULO_FINIQUITO_1">
		<?php
		if($F_CALCULO_FINIQUITO_1!=""){echo "<a target='_blank' href='includes/archivos/".$F_CALCULO_FINIQUITO_1."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CALCULO FINIQUITO 2  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CALCULO_FINIQUITO_2')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CALCULO_FINIQUITO_2" type="text" onkeydown="return false" onclick="file_explorer('F_CALCULO_FINIQUITO_2');" style="width:300px;" VALUE="<?php echo $F_CALCULO_FINIQUITO_2; ?>" required /></p>
		<input type="file" name="F_CALCULO_FINIQUITO_2" id="nono"/>
		<div id="1F_CALCULO_FINIQUITO_2">
		<?php
		if($F_CALCULO_FINIQUITO_2!=""){echo "<a target='_blank' href='includes/archivos/".$F_CALCULO_FINIQUITO_2."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CALCULO FINIQUITO 3  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CALCULO_FINIQUITO_3')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CALCULO_FINIQUITO_3" type="text" onkeydown="return false" onclick="file_explorer('F_CALCULO_FINIQUITO_3');" style="width:300px;" VALUE="<?php echo $F_CALCULO_FINIQUITO_3; ?>" required /></p>
		<input type="file" name="F_CALCULO_FINIQUITO_3" id="nono"/>
		<div id="1F_CALCULO_FINIQUITO_3">
		<?php
		if($F_CALCULO_FINIQUITO_3!=""){echo "<a target='_blank' href='includes/archivos/".$F_CALCULO_FINIQUITO_3."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR CONTRATO CONF SALIDA  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_CONTRATO_CONF_SALIDA')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_CONTRATO_CONF_SALIDA" type="text" onkeydown="return false" onclick="file_explorer('F_CONTRATO_CONF_SALIDA');" style="width:300px;" VALUE="<?php echo $F_CONTRATO_CONF_SALIDA; ?>" required /></p>
		<input type="file" name="F_CONTRATO_CONF_SALIDA" id="nono"/>
		<div id="1F_CONTRATO_CONF_SALIDA">
		<?php
		if($F_CONTRATO_CONF_SALIDA!=""){echo "<a target='_blank' href='includes/archivos/".$F_CONTRATO_CONF_SALIDA."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR DOCUMENTOS LEGALES 1  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_DOCUMENTOS_LEGALES_1')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_DOCUMENTOS_LEGALES_1" type="text" onkeydown="return false" onclick="file_explorer('F_DOCUMENTOS_LEGALES_1');" style="width:300px;" VALUE="<?php echo $F_DOCUMENTOS_LEGALES_1; ?>" required /></p>
		<input type="file" name="F_DOCUMENTOS_LEGALES_1" id="nono"/>
		<div id="1F_DOCUMENTOS_LEGALES_1">
		<?php
		if($F_DOCUMENTOS_LEGALES_1!=""){echo "<a target='_blank' href='includes/archivos/".$F_DOCUMENTOS_LEGALES_1."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR DOCUMENTOS LEGALES 2  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_DOCUMENTOS_LEGALES_2')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_DOCUMENTOS_LEGALES_2" type="text" onkeydown="return false" onclick="file_explorer('F_DOCUMENTOS_LEGALES_2');" style="width:300px;" VALUE="<?php echo $F_DOCUMENTOS_LEGALES_2; ?>" required /></p>
		<input type="file" name="F_DOCUMENTOS_LEGALES_2" id="nono"/>
		<div id="1F_DOCUMENTOS_LEGALES_2">
		<?php
		if($F_DOCUMENTOS_LEGALES_2!=""){echo "<a target='_blank' href='includes/archivos/".$F_DOCUMENTOS_LEGALES_2."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR DOCUMENTOS LEGALES 3  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_DOCUMENTOS_LEGALES_3')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_DOCUMENTOS_LEGALES_3" type="text" onkeydown="return false" onclick="file_explorer('F_DOCUMENTOS_LEGALES_3');" style="width:300px;" VALUE="<?php echo $F_DOCUMENTOS_LEGALES_3; ?>" required /></p>
		<input type="file" name="F_DOCUMENTOS_LEGALES_3" id="nono"/>
		<div id="1F_DOCUMENTOS_LEGALES_3">
		<?php
		if($F_DOCUMENTOS_LEGALES_3!=""){echo "<a target='_blank' href='includes/archivos/".$F_DOCUMENTOS_LEGALES_3."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR DOCUMENTOS LEGALES 4 (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_DOCUMENTOS_LEGALES_4')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_DOCUMENTOS_LEGALES_4" type="text" onkeydown="return false" onclick="file_explorer('F_DOCUMENTOS_LEGALES_4');" style="width:300px;" VALUE="<?php echo $F_DOCUMENTOS_LEGALES_4; ?>" required /></p>
		<input type="file" name="F_DOCUMENTOS_LEGALES_4" id="nono"/>
		<div id="1F_DOCUMENTOS_LEGALES_4">
		<?php
		if($F_DOCUMENTOS_LEGALES_4!=""){echo "<a target='_blank' href='includes/archivos/".$F_DOCUMENTOS_LEGALES_4."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR OTROS DOCUMENTOS 1 (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_OTROS_DOCUMENTOS_1')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_OTROS_DOCUMENTOS_1" type="text" onkeydown="return false" onclick="file_explorer('F_OTROS_DOCUMENTOS_1');" style="width:300px;" VALUE="<?php echo $F_OTROS_DOCUMENTOS_1; ?>" required /></p>
		<input type="file" name="F_OTROS_DOCUMENTOS_1" id="nono"/>
		<div id="1F_OTROS_DOCUMENTOS_1">
		<?php
		if($F_OTROS_DOCUMENTOS_1!=""){echo "<a target='_blank' href='includes/archivos/".$F_OTROS_DOCUMENTOS_1."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR OTROS DOCUMENTOS 2 (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_OTROS_DOCUMENTOS_2')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_OTROS_DOCUMENTOS_2" type="text" onkeydown="return false" onclick="file_explorer('F_OTROS_DOCUMENTOS_2');" style="width:300px;" VALUE="<?php echo $F_OTROS_DOCUMENTOS_2; ?>" required /></p>
		<input type="file" name="F_OTROS_DOCUMENTOS_2" id="nono"/>
		<div id="1F_OTROS_DOCUMENTOS_2">
		<?php
		if($F_OTROS_DOCUMENTOS_2!=""){echo "<a target='_blank' href='includes/archivos/".$F_OTROS_DOCUMENTOS_2."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR OTROS DOCUMENTOS 3  (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_OTROS_DOCUMENTOS_3')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_OTROS_DOCUMENTOS_3" type="text" onclick="file_explorer('F_OTROS_DOCUMENTOS_3');" style="width:300px;" VALUE="<?php echo $F_OTROS_DOCUMENTOS_3; ?>" required /></p>
		<input type="file" name="F_OTROS_DOCUMENTOS_3" id="nono"/>
		<div id="1F_OTROS_DOCUMENTOS_3">
		<?php
		if($F_OTROS_DOCUMENTOS_3!=""){echo "<a target='_blank' href='includes/archivos/".$F_OTROS_DOCUMENTOS_3."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
	

	
<div class="col-md-6">
<strong><label for="formFileSm"  class="form-label">  SUBIR OTROS DOCUMENTOS 4 (FORMATO PDF)</label></strong>
		<div id="drop_file_zone" ondrop="upload_file(event,'F_OTROS_DOCUMENTOS_4')" ondragover="return false" >
		<p>Suelta aquí o busca tu archivo</p>
		<p><input class="form-control form-control-sm" id="F_OTROS_DOCUMENTOS_4" type="text" onkeydown="return false" onclick="file_explorer('F_OTROS_DOCUMENTOS_4');" style="width:300px;" VALUE="<?php echo $F_OTROS_DOCUMENTOS_4; ?>" required /></p>
		<input type="file" name="F_OTROS_DOCUMENTOS_4" id="nono"/>
		<div id="1F_OTROS_DOCUMENTOS_4">
		<?php
		if($F_OTROS_DOCUMENTOS_4!=""){echo "<a target='_blank' href='includes/archivos/".$F_OTROS_DOCUMENTOS_4."'>Visualizar!</a>"; 
		}?></div>
	</div>	
	</div>
        

 
              <div> 
	<div style="float:left;"border="solid 1px #000;">
	<button class="btn btn-sm btn-outline-success px-5"  id="enviarDATOSCOLABORADORES" type="button">GUARDAR</button>
	</div>
	</div>
                            
 
 
                         </form>   
						 
                          </div>
						   </div>
						 </div>
						 </div>