<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar11" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar11" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;REQUERIMIENTOS DE PAGO</p><div  id="mensajedatoslegales"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWDATOSLEGALES; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWDATOSLEGALES; ?>%</div>
								</div></div></strong>
	        <div id="target11" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
	<form class="row g-3 needs-validation was-validated" novalidate="" id="DATOSLEGALESform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
              <table class="table mb-0 table-striped">

                <tr>
            
                <th style="text-align:center" scope="col">REQUERIMIENTOS DE PAGO DE LA EMPRESA</th>
                 </tr>
                </table>
              
                                   

            
            


      <table class="table mb-0 table-striped">
      <tr>
               
               <th style="text-align:center" scope="col"></th>
               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
         
           
               </tr>

               <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">R.F.C:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $INFORMACION_RFC; ?>" name="INFORMACION_RFC"></td>

    </tr>
    <tr>
   <th> <label for="validationCustom02" class="form-label">METODO DE PAGO:</label></th>
                         <td> <select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="EPC_METODO_DE_PAGO">
                         <option selected="">SELECCIONA UNA OPCION</option>
                         <option style="background:#CEF6EC" <?php if($EPC_METODO_DE_PAGO=='PUE'){echo "selected";} ?> value="PUE">PUE</option>
                         <option style="background:#BDBDBD" <?php if($EPC_METODO_DE_PAGO=='PPD'){echo "selected";} ?>  value="PPD">PPD</option>
                         </select> </td>
    </tr>
   
    <tr>
    <th><label for="validationCustom02" class="form-label">FORMA DE PAGO:</label></th>
                        <td style="width: 45%;">  <select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="EPC_FORMADE_PAGO"> >
                         <option selected="">SELECCIONA UNA OPCION</option>
                         <option style="background:#CEF6EC" <?php if($EPC_FORMADE_PAGO=='04'){echo "selected";} ?> value="04">O4 TRANSFERENCIA</option>
                         <option style="background:#BDBDBD" <?php if($EPC_FORMADE_PAGO=='03'){echo "selected";} ?> value="03">03 TARJETA DE CREDITO</option>
                         <option style="background:#f2b4f5" <?php if($EPC_FORMADE_PAGO=='02'){echo "selected";} ?> value="02">02 EFECTIVO</option>
                         </select> </td>

    </tr>
                         <tr>
                         <th> <label for="validationCustom02" class="form-label">USO DE CFDI:</label></th>
                          <td ><select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="EPC_USO_CFDI"> >
                         <option selected="">SELECCIONA UNA OPCIÓN</option>
                         <option style="background:#CEF6EC" <?php if($EPC_USO_CFDI=='G01'){echo "selected";} ?>  value="G01">G01	Adquisición de mercancías</option>
                         <option style="background:#BDBDBD" <?php if($EPC_USO_CFDI=='G02'){echo "selected";} ?> value="G02">G02	Devoluciones, descuentos o bonificaciones</option>
                         <option style="background:#f6d2f7" <?php if($EPC_USO_CFDI=='G03'){echo "selected";} ?> value="G03">G03	Gastos en general</option>
                         <option style="background:#d1c7d1" <?php if($EPC_USO_CFDI=='101'){echo "selected";} ?> value="101">I01	Construcciones</option>
                         <option style="background:#c3f2f1" <?php if($EPC_USO_CFDI=='102'){echo "selected";} ?> value="102">I02	Mobiliario y equipo de oficina por inversiones</option>
                         <option style="background:#b6f6de" <?php if($EPC_USO_CFDI=='103'){echo "selected";} ?> value="103">I03	Equipo de transporte</option>
                         <option style="background:#bdf6b6" <?php if($EPC_USO_CFDI=='104'){echo "selected";} ?> value="104">I04	Equipo de cómputo y accesorios</option>
                         <option style="background:#f2f6b6" <?php if($EPC_USO_CFDI=='105'){echo "selected";} ?> value="105">I05	Dados, troqueles, moldes, matrices y herramental</option>
                         <option style="background:#f3cbc9" <?php if($EPC_USO_CFDI=='106'){echo "selected";} ?> value="106">I06 Comunicaciones telefónicas</option>
                         <option style="background:#e5c9f3" <?php if($EPC_USO_CFDI=='107'){echo "selected";} ?> value="107">I07	Comunicaciones satelitales</option>
                         <option style="background:#c9d7f3" <?php if($EPC_USO_CFDI=='108'){echo "selected";} ?> value="108">I08 Otra maquinaria y equipo</option>
                         <option style="background:#c9f3ea" <?php if($EPC_USO_CFDI=='D01'){echo "selected";} ?> value="D01">D01	Honorarios médicos, dentales y gastos hospitalarios.</option>
                         <option style="background:#d8f3c9" <?php if($EPC_USO_CFDI=='D02'){echo "selected";} ?> value="D02">D02	Gastos médicos por incapacidad o discapacidad</option>
                         <option style="background:#ebf994" <?php if($EPC_USO_CFDI=='D03'){echo "selected";} ?> value="D03">D03	Gastos funerales.</option>
                         <option style="background:#f2dacc" <?php if($EPC_USO_CFDI=='D04'){echo "selected";} ?> value="D04">D04 Donativos</option>
                         <option style="background:#dfe0f2" <?php if($EPC_USO_CFDI=='D05'){echo "selected";} ?> value="D05">D05	Intereses reales efectivamente pagados por créditos hipotecarios (casa habitación).</option>
                         <option style="background:#bdfab4" <?php if($EPC_USO_CFDI=='D06'){echo "selected";} ?> value="D06">D06	Aportaciones voluntarias al SAR. </option>
                         <option style="background:#f3d9f7" <?php if($EPC_USO_CFDI=='D07'){echo "selected";} ?> value="D07">D07	Primas por seguros de gastos médicos. </option>
                         <option style="background:#f7e8d9" <?php if($EPC_USO_CFDI=='D08'){echo "selected";} ?> value="D08">D08 Gastos de transportación escolar obligatoria.</option>
                         <option style="background:#ddd9f7" <?php if($EPC_USO_CFDI=='D09'){echo "selected";} ?> value="D09">D09	Depósitos en cuentas para el ahorro, primas que tengan como base planes de pensiones.</option>
                         <option style="background:#d9f7f4" <?php if($EPC_USO_CFDI=='D10'){echo "selected";} ?> value="D10">D10	Pagos por servicios educativos (colegiaturas)</option>
                         <option style="background:#e0f7d9" <?php if($EPC_USO_CFDI=='CP01'){echo "selected";} ?> value="CP01">CP01	Pagos</option>
                         <option style="background:#f7dfd9" <?php if($EPC_USO_CFDI=='CN01'){echo "selected";} ?> value="CN01">CN01	Nómina</option>
                         <option style="background:#e7d551" <?php if($EPC_USO_CFDI=='S01'){echo "selected";} ?> value="S01">S01	Sin Efectos Fiscales</option>
                         </select> </td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">CONDICIONES DE PAGO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CONDICIONES_PAGO_INFORMACION; ?>" name="CONDICIONES_PAGO_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">LÍMITE DE CREDITO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $LIMITE_CREDITO_INFORMACION; ?>" name="LIMITE_CREDITO_INFORMACION"></td>

    
    </tr>
    </table>
    <table class="table mb-0 table-striped">
                    <tr style="background:#fefac0;">
                    <th style="text-align:center" scope="col">OBSERVACIONES</th>
                    <td ><textarea style="width:400px;" name="OBSERVACIONES_RFC" class="form-control" aria-label="With textarea"><?php echo $OBSERVACIONES_RFC; ?></textarea></td><br></br>
                               <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>
                               <td  style="background:#faebee">
           <strong>
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden" style="width:200px;"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="FECHA_ULTIMA_CARGA_RFC">
           
           </td>
                               </tr>
                              </table>
    <input type="hidden" value="hDatosCordatoslegales" name="hDatosCordatoslegales"/>     
 
    <table>
  <tr>       
<th>
          

<?php if($conexion->variablespermisos('','DATOS_LEGALES','guardar')=='si'){ ?>

<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardardatoslegales">GUARDAR</button><?php } ?></th></tr>
           </tr>
         <table>
            <tr>
        
            <th ><?php if($conexion->variablespermisos('','OTROS_PRODUCTOS','email')=='si'){ ?><textarea  placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES" style="width: 500px;" name="legales_ENVIAR_IMAIL" id="legales_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $legales_ENVIAR_IMAIL; ?></textarea><br></br>
               <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviar_email_datoslegales">ENVIAR POR EMAIL</button><?php } ?></th>   
         
          </tr>
            </table>
  </form>
     
                         </div>
                       
               </div>
                </div>