
<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar3" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar3" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;CONTACTOS</p>
<div  id="mensajeCORPCONTACTOS"><div class="progress" style="width: 25%;">

									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWCONTACTOS; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWCONTACTOS; ?>%</div>
									
								</div></div>
								</strong>
	        <div id="target3" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
                      

	<form class="row g-3 needs-validation was-validated" novalidate="" id="CONTACTOSEMPRESAform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
       

    <table class="table mb-0 table-striped">

                        <tr>

                         <th style="text-align:center" scope="col"> CONTACTOS</th>
                        </tr>
                            </table>
                            <?php if($conexion->variablespermisos('','CONTACTOS','guardar')=='si'){ ?>
                            
 
 
              <table class="table mb-0 table-striped">
                    <tr>
                               
                               <th style="text-align:center" scope="col"></th>
                               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
                    
                           
                               </tr>
                

	

	
	
	
<tr style="background:#ebf8fa">
    <th style="text-align:left" scope="col">CONTACTO</th>
    <td>
        <?php
        $encabezadoA = '<select class="form-select mb-3" aria-label="Default select example" 
                        id="NOC_INFORMACION" required name="NOC_INFORMACION" 
                        onchange="getemployee();">
                       <option value="nada" selected>SELECIONA UNA OPCIÓN</option>';

        $queryper = $conexion->lista_colaboradoreventos();
        $fondos = array("fff0df","f4ffdf","dfffed","dffeff","dfe8ff","efdfff","ffdffd","efdfff","ffdfe9");
        $num = 0;
        $option29 = '';
        
        while($row = mysqli_fetch_array($queryper)) {
            $num = ($num == 8) ? 0 : $num + 1;
				$select='';
	        if($select = "selected");
			
			
            $option21 .= '<option style="background: #'.$fondos[$num].'" 
                          value="'.$row['idR'].'^^'.$row['NOMBRE_1'].'^^'.$row['NOMBRE_2'].'^^'.$row['APELLIDO_PATERNO'].'^^'.$row['APELLIDO_MATERNO'].'">
                          '.htmlspecialchars($row['NOMBRE_1'].' '.$row['NOMBRE_2'].' '.$row['APELLIDO_PATERNO'].' '.$row['APELLIDO_MATERNO']).'</option>';
        }
        
        echo $encabezadoA.$option21.'</select>';
        ?>
    </td>
</tr>	
	
	
	
	
	
	
	
	
	
	
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE OFICINA:</th>
    <td  style="background:#ebf8fa" id="obtener_cel">
	
<?php 

$NOC_INFORMACION1= $_SESSION['NOC_INFORMACION1'];
?>
	
	<input type="text"  maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $NCEL_INFORMACION = $conexion->un_solo_colaborador($NOC_INFORMACION1,'01empresa','CORREO_3'); ?>" name="NCEL_INFORMACION">
	
	</td>

    </tr>
	
	
	
	    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE EXTENSIÓN :</th>
    <td  style="background:#ebf8fa" id="obtener_ext">
<?php 

$NOC_INFORMACION1= $_SESSION['NOC_INFORMACION1'];
?>
	<input type="text"class="form-control" id="validationCustom03" required=""  value="<?php echo $NEX_INFORMACION = $conexion->un_solo_colaborador($NOC_INFORMACION1,'01empresa','CORREO_2'); ?>" name="NEX_INFORMACION">  
	
	</td>                            

    </tr>	
	
	    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">EMAIL DE CONTACTO :</th>
    <td  style="background:#ebf8fa" id="obtener_email">
<?php 

$NOC_INFORMACION1= $_SESSION['NOC_INFORMACION1'];
?>
	<input type="text"class="form-control" id="validationCustom03" required=""  value="<?php echo $MAIL_INFORMACION = $conexion->un_solo_colaborador($NOC_INFORMACION1,'01empresa','CORREO_1'); ?>" name="MAIL_INFORMACION"> 
		  

	
	</td>                             

    </tr>

       <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">TARJETA DE PRESENTACIÓN:</th>
    <td  style="background:#ebf8fa"><input type="file"class="form-control" id="validationCustom03" required=""  value="<?php echo $TARJETA_PRE; ?>" name="TARJETA_PRE"></td>

    </tr> 

       


                     </table>
                            
         
                     <table class="table mb-0 table-striped">
<tr style="background:#fefac0;">
<th style="text-align:center" scope="col">OBSERVACIONES</th>
<td ><textarea style="width:400px;" name="NOC_OBSERVACI0NES" class="form-control" aria-label="With textarea"><?php echo $NOC_OBSERVACI0NES; ?></textarea></td><br></br>
           <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>   
           <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="NOC_FECHA_ULTIMA_CARGA">
           
           </td>
           </tr>
          </table>  
  
     
                     <input type="hidden" value="hDatosCorpCONTACTOS" name="hDatosCorpCONTACTOS"/>


<table>
  <tr>       
<th>


<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardarDATOSCONTACTOS">GUARDAR</button><?php } ?>
</th></tr>
           </tr>

            </table>
          
  </form>
  </div>
  </div>

<?php if($conexion->variablespermisos('','CONTACTOS','email')=='si'){ ?>
<form name="form_emai_contacto" id="form_emai_contacto">
<textarea  placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES"   style="width: 500px;" name="CONTACTOS_ENVIAR_IMAIL" id="CONTACTOS_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $DCORCONT_ENVIAR_IMAIL; ?></textarea><br><button  class="btn btn-sm btn-outline-success px-5"  type="button" id="enviarimailCONTACTOS">ENVIAR POR EMAIL</button><?php } ?>



 <?php 

$querycontras = $conexion->listadoempresascontactos();
?>

   <br />  
   <div class="table-responsive">
    <div align="right">
    </div>
    <br />
    <div id="employee_table">
    <tbody= "font-style:italic;">
  
  
    <table class="table table-striped table-bordered" style="width:100%"  id="reseteate1CONTACTO" name="reseteate1CONTACTO">
      <tr style="text-align:center">
      <th width="35%"style="background:#c9e8e8">ENVIAR POR EMAIL</th>  
       <th width="35%"style="background:#c9e8e8">INFORMACIÓN DEL CONTACTO</th>  
      <th width="35%"style="background:#c9e8e8">TELÉFONO DIRECTO</th>
       <th width="35%"style="background:#c9e8e8">NÚMERO DE EXTENSIÓN</th> 	  
       <th width="35%"style="background:#c9e8e8">EMAIL DE CONTACTO</th> 
       <th width="20%"style="background:#c9e8e8">TARJETA DE PRESENTACIÓN</th>
       <th width="35%"style="background:#c9e8e8">OBSERVACI0NES DEL CONTACTO</th>  
       <th width="35%"style="background:#c9e8e8">FECHA DE ÚLTIMA CARGA</th> 
       </tr>
<?php
$urlTARJETA_PRE ='';
while($row = mysqli_fetch_array($querycontras))
{	
	$urlTARJETA_PRE = $conexion->descargararchivo($row["TARJETA_PRE"]);
?> 
       <tr style="background:#f5f9fc;text-align:center">
       <td style="text-align:center" >
	   
	   <input type="checkbox" style="width:26%" class="form-check-input" name="contactos[]" id="contactos" value="<?php echo $row["id"]; ?>"/> </td>
	   
	  
          <td >
		  <?php echo $conexion->un_solo_colaborador_nombre($row["NOC_INFORMACION"],'01informacionpersonal','NOMBRE_1'); ?>
		  </td>
	   
	   
           <td ><?php echo $conexion->un_solo_colaborador($row["NOC_INFORMACION"],'01empresa','CORREO_3'); ?>
           </td>  
		   <td ><?php echo $conexion->un_solo_colaborador($row["NOC_INFORMACION"],'01empresa','CORREO_2'); ?>
           </td>
           <td ><?php echo $conexion->un_solo_colaborador($row["NOC_INFORMACION"],'01empresa','CORREO_1'); ?>
           </td>

       <td><?php echo $urlTARJETA_PRE; ?></td>
       <td><?php echo $row["NOC_OBSERVACI0NES"]; ?></td>
       <td><?php echo $row["NOC_FECHA_ULTIMA_CARGA"]; ?></td>
       

	   
	   
       <td><?php if($conexion->variablespermisos('','CONTACTOS','modificar')=='si'){ ?>

<input type="button" name="view" value="MODIFICAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_datadecontacto" />
<?php } ?></td>
	   
	   
       <td>
<?php if($conexion->variablespermisos('','CONTACTOS','borrar')=='si'){ ?>


<input type="button" name="view2" value="BORRAR" id="<?php echo $row["id"]; ?>" class="btn btn-info btn-xs view_datadecontactoborrar" /><?php } ?></td>
	   
	   
      </tr>
      <?php
      }
      ?>
      </form>
     </table>
     </tbody>
    </div>
   </div>  
  </div>			   
  </div>  
  </div>	

<!--aquí empieza formulario para email-->

			   
              </div>
<?php //$_SESSION['NOC_INFORMACION1']=''; ?>

