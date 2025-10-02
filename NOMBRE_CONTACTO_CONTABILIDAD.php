<div id="content">     
			<hr/>
			<strong>  <p class="mb-0 text-uppercase">
<img src="includes/contraer31.png" id="mostrar4" style="cursor:pointer;"/>
<img src="includes/contraer41.png" id="ocultar4" style="cursor:pointer;"/>&nbsp;&nbsp;&nbsp;NOMBRE DEL CONTACTO DE CONTABILIDAD </p><div  id="mensajeCONTABILIDAD"><div class="progress" style="width: 25%;">
									<div class="progress-bar" role="progressbar" style="width: <?php echo $ROWcontactocont; ?>%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?php echo $ROWcontactocont; ?>%</div>
								</div></div></strong>
	        <div id="target4" style="display:block;"  class="content2">
        <div class="card">
          <div class="card-body">
	<form class="row g-3 needs-validation was-validated" novalidate="" id="CONTACTOCONTform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>" >
 
       

    <table class="table mb-0 table-striped">

                        <tr>

                         <th style="text-align:center" scope="col"> NOMBRE DEL CONTACTO DE CONTABILIDAD</th>
                        </tr>
                            
                            
 
 
              <table class="table mb-0 table-striped">
                    <tr>
                               
                               <th style="text-align:center" scope="col"></th>
                               <th style="text-align:center" scope="col">INFORMACIÓN O ARCHIVO</th>
                               <th style="text-align:center" scope="col">OBSERVACIONES</th>
                               <th style="text-align:center" scope="col">FECHA DE ÚLTIMA CARGA</th>
                           
                               </tr>
                
                               <tr>
                    <th style="background:#ebf8fa; text-align:left" scope="col">NOMBRE DEL CONTACTO DE CONTABILIDAD:</th>
                    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CON_INFORMACION; ?>" name="CON_INFORMACION"></td>
                    <td style="background:#fefac0" ><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $CON_OBSERVACIONES; ?>" name="CON_OBSERVACIONES"></td>
                    <td  style="background:#faebee "><input type="date" class="form-control" id="validationCustom03" required=""  value="<?php echo $CON_FECHA_ULTIMA_CARGA; ?>" name="CON_FECHA_ULTIMA_CARGA"></td>
                    </tr>

                    <tr>
                    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE CEL DEL CONTACTO:</th>
                    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NCON_INFORMACION; ?>" name="NCON_INFORMACION"></td>
                    <td style="background:#fefac0" ><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NCON_OBSERVACIONES; ?>" name="NCON_OBSERVACIONES"></td>
                    <td  style="background:#faebee "><input type="date" class="form-control" id="validationCustom03" required=""  value="<?php echo $NCON_FECHA_ULTIMA_CARGA; ?>" name="NCON_FECHA_ULTIMA_CARGA"></td>
                    </tr>
                    <tr>
                    <th style="background:#ebf8fa; text-align:left" scope="col">EMAIL DE CONTACTO: </th>
                    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $ECON_INFORMACION; ?>" name="ECON_INFORMACION"></td>
                    <td style="background:#fefac0" ><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $ECON_OBSERVACIONES; ?>" name="ECON_OBSERVACIONES"></td>
                    <td  style="background:#faebee "><input type="date" class="form-control" id="validationCustom03" required=""  value="<?php echo $ECON_FECHA_ULTIMA_CARGA; ?>" name="ECON_FECHA_ULTIMA_CARGA"></td>
                    </tr>
                    <tr>
                    <th style="background:#ebf8fa; text-align:left" scope="col">NÚMERO DE EXTENSIÓN: </th>
                    <td  style="background:#ebf8fa"><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NXCON_INFORMACION; ?>" name="NXCON_INFORMACION"></td>
                    <td style="background:#fefac0" ><input type="text" class="form-control" id="validationCustom03" required=""  value="<?php echo $NXCON_OBSERVACIONES; ?>" name="NXCON_OBSERVACIONES"></td>
                    <td  style="background:#faebee "><input type="date" class="form-control" id="validationCustom03" required=""  value="<?php echo $NXCON_FECHA_ULTIMA_CARGA; ?>" name="NXCON_FECHA_ULTIMA_CARGA"></td>
                    </tr>

       


                     </table>
                     <input type="hidden" value="hDatosCorpCONTABILIDAD" name="hDatosCorpCONTABILIDAD"/>


<table>
  <tr>       
<th>
          <button class="btn btn-sm btn-outline-success px-5"   type="button" id="guardarDATOSCONTABILIDAD">GUARDAR</button></th></tr>
           </tr>
            <tr>
            </table>
           <table>
            <tr>
        
            <td ><textarea style="width: 800px;px;" name="CONTAB_ENVIAR_IMAIL" class="form-control" aria-label="With textarea"><?php echo $CONTAB_ENVIAR_IMAIL; ?></textarea></td><br></br>
              <th> <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviarimailVACACIONES">ENVIAR POR IMAIL</button></th>   
         
          </tr>
            </table>
  </form>
     
                         </div>
                       
               </div>
              </div>