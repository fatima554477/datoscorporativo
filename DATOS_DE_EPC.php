<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar1" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar1" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;DATOS DE LA EMPRESA</p><div  id="mensajeDATOSCORP"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWDATOSEMPRESA; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWDATOSEMPRESA; ?>%</div>
								</div></div></strong>
	        <div id="target1" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
	<form class="row g-3 needs-validation was-validated" novalidate="" id="DATOSCORP1form" method="post" action="<?php echo $_SERVER['PHSELF']; ?>" >
 
              <table class="table mb-0 table-striped">

                <tr>
            
                <th style="text-align:center" scope="col">  DATOS DE LA EMPRESA</th>
                 </tr></table>

                            
                            
                 
 
 
           
                              <table><tr>
                               <th style="text-align:center" scope="col"></th>
                               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
                       
                           
                               </tr>
                
                               <tr>
                    <th style="background:#ebf8fa;width: 500px; text-align:left" scope="col">NOMBRE FISCAL O RAZÓN SOCIAL DE LA EMPRESA:</th>
                    <td  style="background:#ebf8fa;width: 500px"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NFE_INFORMACION; ?>" name="NFE_INFORMACION"></td>
       
                    </tr>

               
                    <tr>
                    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE COMERCIAL DE LA EMPRESA:</th>
                    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NCE_INFORMACION; ?>" name="NCE_INFORMACION"></td>

                    </tr>
                    
                    <tr>
                    <th style="background:#ebf8fa; text-align:left" scope="col">INICIALES DE LA EMPRESA:</th>
                    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NCE_OBSERVACIONES; ?>" name="NCE_OBSERVACIONES"></td>

                    </tr>
                    <tr>
                    <th style="background:#ebf8fa; text-align:left" scope="col">RFC:</th>
                    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $RFC_INFORMACION; ?>" name="RFC_INFORMACION"></td>

                    </tr>
          
                    <tr>
                    <th style="background:#ebf8fa; text-align:left" scope="col">GIRO DE LA EMPRESA:</th>
                    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $GDE_INFORMACION; ?>" name="GDE_INFORMACION"></td>

                    </tr>
                            
		<tr>
	                        <div class="col-md-4"style="background:#fbeee6">
                         <th style="background:#ebf8fa"> <strong><label for="validationCustom02" class="form-label">PERSONA FISICA O MORAL:</label></strong></th>
                         <td style="background:#ebf8fa"> <select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="FISICA_MORAL">
                         <option selected="">SELECCIONA UNA OPCION</option>
                         <option style="background:#CEF6EC" <?php if($FISICA_MORAL=='FISICA'){echo "selected";} ?> value="FISICA">FISICA</option>
                         <option style="background:#BDBDBD" <?php if($FISICA_MORAL=='MORAL'){echo "selected";} ?>  value="MORAL">MORAL</option>
                         </select> </td></tr>
                          <div class="valid-feedback">Bien!</div>
                          </div>

	
         <tr>
    	  <div class="col-md-4"style="background:##ebf8fa">
                          <th  style="background:#ebf8fa"><strong><label for="validationCustom02" class="form-label">RÉGIMEN FISCAL :</label></strong></th>
                         <td  style="background:#ebf8fa"> <select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="REGIMEN_FISCAL_MTDP"> >
                         <option selected="">SELECCIONA UNA OPCION</option>
                         <option style="background:#d9fbfc" <?php if($REGIMEN_FISCAL_MTDP=='601'){echo "selected";} ?> value="601"> 601 GENERAL DE LEY PERSONAS MORALES</option>
                         <option style="background:#fcdcd9" <?php if($REGIMEN_FISCAL_MTDP=='603'){echo "selected";} ?> value="603">603 PERSONAS MORALES CON FINES NO LUCRATIVOS</option>
                         <option style="background:#e0fcd9" <?php if($REGIMEN_FISCAL_MTDP=='605'){echo "selected";} ?> value="605"> 605 SUELDOS Y SALARIOS E INGRESOS ASIMILADOS A SALARIOS</option>
						             <option style="background:#d9fcf3" <?php if($REGIMEN_FISCAL_MTDP=='606'){echo "selected";} ?> value="606">  606 ARRENDAMIENTO</option>
                         <option style="background:#fbfcd9" <?php if($REGIMEN_FISCAL_MTDP=='607'){echo "selected";} ?> value="607"> 607 RÉGIMEN DE ENAJENACIÓN O ADQUISICIÓN DE BIENES</option>
                         <option style="background:#d9e3fc" <?php if($REGIMEN_FISCAL_MTDP=='608'){echo "selected";} ?> value="608">608 DEMÁS INGRESOS</option>
						             <option style="background:#fcd9fb" <?php if($REGIMEN_FISCAL_MTDP=='610'){echo "selected";} ?> value="610"> 610 RESIDENTES EN EL EXTRANJERO SIN ESTABLECIMIENTO PERMANENTE EN MÉXICO</option>
                         <option style="background:#fcd9eb" <?php if($REGIMEN_FISCAL_MTDP=='611'){echo "selected";} ?> value="611"> 611 INGRESOS POR DIVIDENDOS (SOCIOS Y ACCIONISTAS)</option>
                         <option style="background:#fcfad9" <?php if($REGIMEN_FISCAL_MTDP=='612'){echo "selected";} ?> value="612"> 612 PERSONAS FÍSICAS CON ACTIVIDADES EMPRESARIALES Y PROFESIONALES</option>
						             <option style="background:#d9fce0" <?php if($REGIMEN_FISCAL_MTDP=='614'){echo "selected";} ?> value="614"> 614 INGRESOS POR INTERESES</option>
                         <option style="background:#d9fcf6" <?php if($REGIMEN_FISCAL_MTDP=='615'){echo "selected";} ?> value="615"> 615 RÉGIMEN DE LOS INGRESOS POR OBTENCIÓN DE PREMIOS</option>
                         <option style="background:#e2fcd9" <?php if($REGIMEN_FISCAL_MTDP=='620'){echo "selected";} ?> value="620"> 605 SUELDOS Y SALARIOS E INGRESOS ASIMILADOS A SALARIOS</option>
						             <option style="background:#d9fcf1" <?php if($REGIMEN_FISCAL_MTDP=='621'){echo "selected";} ?> value="621">621 INCORPORACIÓN FISCAL</option>
                         <option style="background:#dad9fc" <?php if($REGIMEN_FISCAL_MTDP=='622'){echo "selected";} ?> value="622">622 ACTIVIDADES AGRÍCOLAS, GANADERAS, SILVÍCOLAS Y PESQUERAS</option>
                         <option style="background:#e4d9fc" <?php if($REGIMEN_FISCAL_MTDP=='623'){echo "selected";} ?> value="623">623 OPCIONAL PARA GRUPOS DE SOCIEDADES</option>
						             <option style="background:#f4d9fc" <?php if($REGIMEN_FISCAL_MTDP=='624'){echo "selected";} ?> value="624 COORDINADOS">624 COORDINADOS</option>
                         <option style="background:#fcd9ec" <?php if($REGIMEN_FISCAL_MTDP=='625'){echo "selected";} ?> value="625"> 625 RÉGIMEN DE LAS ACTIVIDADES EMPRESARIALES CON INGRESOS A TRAVÉS DE PLATAFORMAS TECNOLÓGICAS</option>
                         <option style="background:#fcd9e1" <?php if($REGIMEN_FISCAL_MTDP=='626'){echo "selected";} ?> value="626">626 RÉGIMEN SIMPLIFICADO DE CONFIANZA</option>
                         </select> </td>
                          <div class="valid-feedback">Bien!</div>
                          </div>   
						  
						  

	<tr>
	                        <div class="col-md-4"style="background:#fbeee6">
                         <th style="background:#ebf8fa"> <strong><label for="validationCustom02" class="form-label">METODO DE PAGO:</label></strong></th>
                         <td style="background:#ebf8fa"> <select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="METODO_DE_PAGO">
                         <option selected="">SELECCIONA UNA OPCION</option>
                         <option style="background:#CEF6EC" <?php if($METODO_DE_PAGO=='PUE'){echo "selected";} ?> value="PUE">PUE</option>
                         <option style="background:#BDBDBD" <?php if($METODO_DE_PAGO=='PPD'){echo "selected";} ?>  value="PPD">PPD</option>
                         </select> </td></tr>
                          <div class="valid-feedback">Bien!</div>
                          </div>
						  
						  <tr>
						  
						                            <div class="col-md-4">
                          <th style="background:#ebf8fa"><strong><label for="validationCustom02" class="form-label">FORMA DE PAGO:</label></strong></th>
                          <td style="background:#ebf8fa"><select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="FORMADE_PAGO"> >
                         <option selected="">SELECCIONA UNA OPCION</option>
						      <option style="background:#f2b4f5" <?php if($FORMADE_PAGO=='EFECTIVO'){echo "selected";} ?> value="EFECTIVO">01 EFECTIVO</option>
                         <option style="background:#CEF6EC" <?php if($FORMADE_PAGO=='TRANSFERENCIA'){echo "selected";} ?> value="TRANSFERENCIA">O3 TRANSFERENCIA</option>
                         <option style="background:#BDBDBD" <?php if($FORMADE_PAGO=='TARJETA'){echo "selected";} ?> value="TARJETA DE CREDITO">04 TARJETA DE CREDITO</option>
						 <option style="background:#f8dbd9" <?php if($FORMADE_PAGO=='TARJETA'){echo "selected";} ?> value="TARJETA DE CREDITO">28 TARJETA DE DEBITO</option>
						<option style="background:#ecd9f8" <?php if($FORMADE_PAGO=='TARJETA'){echo "selected";} ?> value="TARJETA DE CREDITO">99 POR DEFINIR</option>
                    
                         </select> </td>
                          <div class="valid-feedback">Bien!</div>
                          </div></tr>
						  <tr>
						                            <div class="col-md-4"style="background:#d4f6c8">
                          <th style="background:#ebf8fa"><strong><label for="validationCustom02" class="form-label">USO DE CFDI:</label></strong></th>
                          <td style="background:#ebf8fa"><select class="form-select mb-3" aria-label="Default select example" id="validationCustom02" required="" name="USO_CFDI"> >
                         <option selected="">SELECCIONA UNA OPCION</option>
                         <option style="background:#CEF6EC" <?php if($USO_CFDI=='G01'){echo "selected";} ?>  value="G01">G01	Adquisición de mercancías</option>
                         <option style="background:#BDBDBD" <?php if($USO_CFDI=='G02'){echo "selected";} ?> value="G02">G02	Devoluciones, descuentos o bonificaciones</option>
                         <option style="background:#f6d2f7" <?php if($USO_CFDI=='G03'){echo "selected";} ?> value="G03">G03	Gastos en general</option>
                         <option style="background:#d1c7d1" <?php if($USO_CFDI=='101'){echo "selected";} ?> value="101">I01	Construcciones</option>
                         <option style="background:#c3f2f1" <?php if($USO_CFDI=='102'){echo "selected";} ?> value="102">I02	Mobiliario y equipo de oficina por inversiones</option>
                         <option style="background:#b6f6de" <?php if($USO_CFDI=='103'){echo "selected";} ?> value="103">I03	Equipo de transporte</option>
                         <option style="background:#bdf6b6" <?php if($USO_CFDI=='104'){echo "selected";} ?> value="104">I04	Equipo de cómputo y accesorios</option>
                         <option style="background:#f2f6b6" <?php if($USO_CFDI=='105'){echo "selected";} ?> value="105">I05	Dados, troqueles, moldes, matrices y herramental</option>
                         <option style="background:#f3cbc9" <?php if($USO_CFDI=='106'){echo "selected";} ?> value="106">I06 Comunicaciones telefónicas</option>
                         <option style="background:#e5c9f3" <?php if($USO_CFDI=='107'){echo "selected";} ?> value="107">I07	Comunicaciones satelitales</option>
                         <option style="background:#c9d7f3" <?php if($USO_CFDI=='108'){echo "selected";} ?> value="108">I08 Otra maquinaria y equipo</option>
                         <option style="background:#c9f3ea" <?php if($USO_CFDI=='D01'){echo "selected";} ?> value="D01">D01	Honorarios médicos, dentales y gastos hospitalarios.</option>
                         <option style="background:#d8f3c9" <?php if($USO_CFDI=='D02'){echo "selected";} ?> value="D02">D02	Gastos médicos por incapacidad o discapacidad</option>
                         <option style="background:#ebf994" <?php if($USO_CFDI=='D03'){echo "selected";} ?> value="D03">D03	Gastos funerales.</option>
                         <option style="background:#f2dacc" <?php if($USO_CFDI=='D04'){echo "selected";} ?> value="D04">D04 Donativos</option>
                         <option style="background:#dfe0f2" <?php if($USO_CFDI=='D05'){echo "selected";} ?> value="D05">D05	Intereses reales efectivamente pagados por créditos hipotecarios (casa habitación).</option>
                         <option style="background:#bdfab4" <?php if($USO_CFDI=='D06'){echo "selected";} ?> value="D06">D06	Aportaciones voluntarias al SAR. </option>
                         <option style="background:#f3d9f7" <?php if($USO_CFDI=='D07'){echo "selected";} ?> value="D07">D07	Primas por seguros de gastos médicos. </option>
                         <option style="background:#f7e8d9" <?php if($USO_CFDI=='D08'){echo "selected";} ?> value="D08">D08 Gastos de transportación escolar obligatoria.</option>
                         <option style="background:#ddd9f7" <?php if($USO_CFDI=='D09'){echo "selected";} ?> value="D09">D09	Depósitos en cuentas para el ahorro, primas que tengan como base planes de pensiones.</option>
                         <option style="background:#d9f7f4" <?php if($USO_CFDI=='D10'){echo "selected";} ?> value="D10">D10	Pagos por servicios educativos (colegiaturas)</option>
                         <option style="background:#e0f7d9" <?php if($USO_CFDI=='CP01'){echo "selected";} ?> value="CP01">CP01	Pagos</option>
                         <option style="background:#f7dfd9" <?php if($USO_CFDI=='CN01'){echo "selected";} ?> value="CN01">CN01	Nómina</option>
                         <option style="background:#e7d551" <?php if($USO_CFDI=='S01'){echo "selected";} ?> value="S01">S01	Sin Efectos Fiscales</option>
                         </select> </td>
                          <div class="valid-feedback">Bien!</div>
                          </div>
						  </tr>
  
      <tr>
      <th style="text-align:center;background:#ebf8fa" scope="col"></th>
          
               <th style="text-align:center;background:#ebf8fa" scope="col">DIRECCIÓN FISCAL</th>
           
               </tr>
  

    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">EDIFICIO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $ED_INFORMACION; ?>" name="ED_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">CALLE:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CA_INFORMACION; ?>" name="CA_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO EXTERIOR:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NE_INFORMACION; ?>" name="NE_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO INTERIOR:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NI_INFORMACION; ?>" name="NI_INFORMACION"></td>
    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE OFICINA:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NDO_INFORMACION; ?>" name="NDO_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">COLONIA:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $COL_INFORMACION; ?>" name="COL_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">ALCALDÍA:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $AL_INFORMACION; ?>" name="AL_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">C.P:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CP_INFORMACION; ?>" name="CP_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">CIUDAD:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CIU_INFORMACION; ?>" name="CIU_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">ESTADO:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $ES_INFORMACION; ?>" name="ES_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">PAÍS:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PA_INFORMACION; ?>" name="PA_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">UBICACIÓN EN EL MAPA (COPÍA EL LINK)  <a href="https://www.google.com.gt/maps/@<?php echo $valor1 ?>,<?php echo $valor2 ?>,15z" target="_blank">(GOOGLE MAPS)</a></th>
    <td  style="background:#ebf8fa"> <input type= text id="search_location" class="form-control" placeholder="Search location"  name="UBICACION_MAPA_EPC" value="<?php echo $UBICACION_MAPA_EPC; ?>"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">TELÉFONO 1:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $TEL_INFORMACION; ?>" name="TEL_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">TELÉFONO 2:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $TEL2_INFORMACION; ?>" name="TEL2_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">WHATSAPP:</th>
    <td  style="background:#ebf8fa"><input type="text" maxlength="20" class="form-control formato-numero" id="validationCustom03" required=""  value="<?php echo $WHA_INFORMACION; ?>" name="WHA_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">PÁGINA WEB:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $PAG_INFORMACION; ?>" name="PAG_INFORMACION"></td>

    </tr>
    <tr>
    <th style="background:#ebf8fa; text-align:left" scope="col">E-MAIL:</th>
    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NAP_INFORMACION; ?>" name="NAP_INFORMACION"></td>

    </tr>


    </table>
    <table class="table mb-0 table-striped">
<tr style="background:#fefac0;">
<th style="text-align:center" scope="col">OBSERVACIONES</th>
<td ><textarea style="width:400px;" name="NFE_OBSERVACIONES" class="form-control" aria-label="With textarea"><?php echo $NFE_OBSERVACIONES; ?></textarea></td><br></br>
           <th style="text-align:center;background:#faebee;" scope="col">FECHA DE ÚLTIMA CARGA</th>   
           <td  style="background:#faebee;width: 30%px">
           <strong >
           <?php echo date('Y-m-d'); ?>
           </strong>
           <input type="hidden"  class="form-control" id="validationCustom03"   value="<?php echo date('Y-m-d'); ?>" name="NFE_FECHA_ULTIMACARGA">
           
           </td>
           </tr>
          </table> 
    
       <input type="hidden" value="hDatosCorp" name="hDatosCorp"/>
      

        
                 
        
         <table><tr><th>
<?php if($conexion->variablespermisos('','DATOS_DE_EPC','guardar')=='si'){ ?>


<button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardarDATOSCORP">GUARDAR</button><?php } ?></th></tr>   </table>
                  
              
                 
                   <div>
                 
                    <th>
                    <?php if($conexion->variablespermisos('','DATOS_DE_EPC','guardar')=='si'){ ?><textarea placeholder="ESCRIBE AQUÍ TUS CORREOS SEPARADOS POR PUNTO Y COMA EJEMPLO: NOMBRE@CORREO.ES;NOMBRE@CORREO.ES" style="width: 500px;px;" name="DCORENVIAR_IMAIL" id="DCORENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $DCOENVIAR_IMAIL; ?></textarea></th><br>
                   <button  class="btn btn-sm btn-outline-success px-5"  type="button" id="enviarimaildatosempresa">ENVIAR POR EMAIL</button><?php } ?></td>   
             
					</form>
						 
                          </div>
                     
					                
                         </div>
                       
               </div>
              </div>