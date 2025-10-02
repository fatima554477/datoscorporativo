<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    }  
//select.php  CONTRASENA_DE1
$identioficador = isset($_POST["personal_id"])?$_POST["personal_id"]:'';
if($identioficador != '')
{
 $output = '';
	require "controladorD.php";

$conexion = NEW accesoclase();//listado_docs_info_fiscal2
$queryVISTAPREV = $conexion->listado_docs_info_fiscal2($identioficador);
 $output .= '<form  id="dirInfoFiscalform"> 
      <div class="table-responsive">  
           <table class="table table-bordered">';
    while($row = mysqli_fetch_array($queryVISTAPREV))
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




$output .= '
<tr>
<td width="30%"><label>OBSERVACIONES</label></td>
<td width="70%"><input type="text" name="ADJUNTAR_LOGO_OBSERVACIONES" value="'.$row["ADJUNTAR_LOGO_OBSERVACIONES"].'"></td>
</tr> <tr>
<td width="30%"><label>FECHA DE ÚLTIMA CARGA</label></td>
<td width="70%"><input type=»text» readonly=»readonly» name="ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA" value="'.$row["ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA"].'"></td>
</tr> ';


     $output .= ' <tr>
<td width="30%"><label>LOGOTIPO:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_LOGO_INFORMACION\');" ondragover="return false" style="width:300px;">  <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_LOGO_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_LOGO_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_LOGO_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_LOGO_INFORMACION" id="nono"/> <div id="2ADJUNTAR_LOGO_INFORMACION"> "'.$urlADJUNTAR_LOGO_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_LOGO_INFORMACION_1" id="ADJUNTAR_LOGO_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div></div> </div></td>	
</tr><tr>
<td width="30%"><label>GALERIA DE FOTOS DE PRODUCTOS O SERVICIOS:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_FOTOS_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_FOTOS_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_FOTOS_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_FOTOS_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_FOTOS_INFORMACION" id="nono"/> <div id="2ADJUNTAR_FOTOS_INFORMACION"> "'.$urlADJUNTAR_FOTOS_INFORMACION.'" </div><input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_FOTOS_INFORMACION_1"  id="ADJUNTAR_FOTOS_INFORMACION_1">&nbsp;&nbsp;ENVIAR POR IMAIL </div> </div></td>
</tr> <tr>
<td width="30%"><label>PRESENTACIÓN:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_PRESENTACION_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_PRESENTACION_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_PRESENTACION_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_PRESENTACION_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_PRESENTACION_INFORMACION" id="nono"/> <div id="2ADJUNTAR_PRESENTACION_INFORMACION"> "'.$urlADJUNTAR_PRESENTACION_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_PRESENTACION_INFORMACION_1"   id="ADJUNTAR_PRESENTACION_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL </div> </div></td>
</tr> <tr>
<td width="30%"><label>LIGA DE FOTOS, VIDEOS Y/O PRESENTACIÓN:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_LIGA_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_LIGA_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_LIGA_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_LIGA_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_LIGA_INFORMACION" id="nono"/> <div id="2ADJUNTAR_LIGA_INFORMACION"> "'.$urlADJUNTAR_LIGA_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_LIGA_INFORMACION_1"  id="ADJUNTAR_LIGA_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>CONTRATO PARA LLENADO DE CLIENTES:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_CONTRATO_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_CONTRATO_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_CONTRATO_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_CONTRATO_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_CONTRATO_INFORMACION" id="nono"/> <div id="2ADJUNTAR_CONTRATO_INFORMACION"> "'.$urlADJUNTAR_CONTRATO_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_CONTRATO_INFORMACION_1"  id="ADJUNTAR_CONTRATO_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>CONTRATO PARA LLENADO DE PROVEEDORES:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_CONTPROV_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_CONTPROV_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_CONTPROV_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_CONTPROV_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_CONTPROV_INFORMACION" id="nono"/> <div id="2ADJUNTAR_CONTPROV_INFORMACION"> "'.$urlADJUNTAR_CONTPROV_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_CONTPROV_INFORMACION_1"  id="ADJUNTAR_CONTPROV_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>CONVENIOS:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_CONVENIOS_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_CONVENIOS_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_CONVENIOS_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_CONVENIOS_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_CONVENIOS_INFORMACION" id="nono"/> <div id="2ADJUNTAR_CONVENIOS_INFORMACION"> "'.$urlADJUNTAR_CONVENIOS_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_CONVENIOS_INFORMACION_1"  id="ADJUNTAR_CONVENIOS_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>CONSTANCIA DE SITUACIÓN FISCAL:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_CONSFISCAL_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_CONSFISCAL_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_CONSFISCAL_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_CONSFISCAL_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_CONSFISCAL_INFORMACION" id="nono"/> <div id="2ADJUNTAR_CONSFISCAL_INFORMACION"> "'.$urlADJUNTAR_CONSFISCAL_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_CONSFISCAL_INFORMACION_1" id="ADJUNTAR_CONSFISCAL_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>OPINIÓN DE CUMPLIMIENTO:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_OPINION_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_OPINION_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_OPINION_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_OPINION_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_OPINION_INFORMACION" id="nono"/> <div id="2ADJUNTAR_OPINION_INFORMACION"> "'.$urlADJUNTAR_OPINION_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_OPINION_INFORMACION_1" id="ADJUNTAR_OPINION_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>RÉGIMEN FISCAL:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_REFISCAL_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_REFISCAL_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_REFISCAL_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_REFISCAL_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_REFISCAL_INFORMACION" id="nono"/> <div id="2ADJUNTAR_REFISCAL_INFORMACION"> "'.$urlADJUNTAR_REFISCAL_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_REFISCAL_INFORMACION_1"  id="ADJUNTAR_REFISCAL_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>COMPROBANTE DE DOMICILIO:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_CDOMICI_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_CDOMICI_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_CDOMICI_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_CDOMICI_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_CDOMICI_INFORMACION" id="nono"/> <div id="2ADJUNTAR_CDOMICI_INFORMACION"> "'.$urlADJUNTAR_CDOMICI_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_CDOMICI_INFORMACION_1" id="ADJUNTAR_CDOMICI_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>ESTADO DE CUENTA BANCARIO:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_ESTCUENTA_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_ESTCUENTA_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_ESTCUENTA_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_ESTCUENTA_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_ESTCUENTA_INFORMACION" id="nono"/> <div id="2ADJUNTAR_ESTCUENTA_INFORMACION"> "'.$urlADJUNTAR_ESTCUENTA_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_ESTCUENTA_INFORMACION_1"  id="ADJUNTAR_ESTCUENTA_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>ACTA CONSTITUTIVA ( PERSONA MORAL)</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_ACTA_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_ACTA_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_ACTA_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_ACTA_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_ACTA_INFORMACION" id="nono"/> <div id="2ADJUNTAR_ACTA_INFORMACION"> "'.$urlADJUNTAR_ACTA_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_ACTA_INFORMACION_1" id="ADJUNTAR_ACTA_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>PODER NOTARIAL DEL REPRESENTANTE LEGAL:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_PNOTARIAL_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_PNOTARIAL_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_PNOTARIAL_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_PNOTARIAL_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_PNOTARIAL_INFORMACION" id="nono"/> <div id="2ADJUNTAR_PNOTARIAL_INFORMACION"> "'.$urlADJUNTAR_PNOTARIAL_INFORMACION.'" </div> <input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_PNOTARIAL_INFORMACION_1"  id="ADJUNTAR_PNOTARIAL_INFORMACION_1"  >&nbsp;&nbsp;ENVIAR POR IMAIL</div> </div></td>
</tr> <tr>
<td width="30%"><label>IDENTIFICACIÓN OFICIAL DEL REPRESENTANTE LEGAL:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_LEGAL_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_LEGAL_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_LEGAL_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_LEGAL_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_LEGAL_INFORMACION" id="nono"/> <div id="2ADJUNTAR_LEGAL_INFORMACION"> "'.$urlADJUNTAR_LEGAL_INFORMACION.'" </div><input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_LEGAL_INFORMACION_1" id="ADJUNTAR_LEGAL_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL </div> </div></td>
</tr> <tr>
<td width="30%"><label>SEGURO DE RESPONSABILIDAD CIVIL:</label></td>
<td width="70%"><div class="col-md-6"> <div id="drop_file_zone" ondrop="upload_file(event, \'ADJUNTAR_SEGURO_INFORMACION\');" ondragover="return false" style="width:300px;"> <p>Suelta aquí o busca tu archivo</p> <p> <input class="form-control form-control-sm" id="ADJUNTAR_SEGURO_INFORMACION" type="text" onkeydown="return false" onclick="file_explorer(\'ADJUNTAR_SEGURO_INFORMACION\');" style="width:250px;" value="'.$row["ADJUNTAR_SEGURO_INFORMACION"].'" required /> </p> <input type="file" name="ADJUNTAR_SEGURO_INFORMACION" id="nono"/> <div id="2ADJUNTAR_SEGURO_INFORMACION"> "'.$urlADJUNTAR_SEGURO_INFORMACION.'" </div><input  class="form-check-input"  type="checkbox" style="width:12%;high:12%" name="ADJUNTAR_SEGURO_INFORMACION_1" id="ADJUNTAR_SEGURO_INFORMACION_1" >&nbsp;&nbsp;ENVIAR POR IMAIL </div> </div></td>
</tr> ';
		


	$output .= ' <tr>  
            <td width="30%"><label>GUARDAR</label></td>  
            <td width="70%"><button class="btn btn-sm btn-outline-success px-5"  type="button" id="clickENVIARInfoFiscal">GUARDAR</button>
			</td></tr>
			<input type="hidden" value="ENVIARInfoFiscal"  name="ENVIARInfoFiscal"/>
			<input type="hidden" value="'.$row["id"].'"  name="IPInfoFiscal" id="IPInfoFiscal"/>
             <tr>
			 <td ><textarea style="width: 400px;px;" 
			 name="infofiscaladj_ENVIAR_IMAIL2" id="infofiscaladj_ENVIAR_IMAIL2" class="form-control" aria-label="With textarea"></textarea></td><br></br>
			 <th> <button class="btn btn-sm btn-outline-success px-5"  type="button" id="enviari_email_infofiscaladj">ENVIAR POR IMAIL</button></th> 
			</td>  
        </tr>
     ';
    }
    $output .= '</table></div>

	</form>
	
	<div id="respuestaemail"></div> 
	
	';
    echo $output;
}
//ENVIARbodegas IPbodegas22 hDatosCorpBODEGAS
?>

<script>


	var fileobj;
	function upload_file(e,name) {
	    e.preventDefault();
	    fileobj = e.dataTransfer.files[0];
	    ajax_file_upload1(fileobj,name);
	}
	 
	function file_explorer(name) {
	    document.getElementsByName(name)[0].click();
	    document.getElementsByName(name)[0].onchange = function() {
	        fileobj = document.getElementsByName(name)[0].files[0];
	        ajax_file_upload1(fileobj,name);
	    };
	}

	function ajax_file_upload1(file_obj,nombre) {
	    if(file_obj != undefined) {
	        var form_data = new FormData();                  
	        form_data.append(nombre, file_obj);
	        form_data.append("IPInfoFiscal",  $("#IPInfoFiscal").val());
	        $.ajax({
	            type: 'POST',
	            url: 'datosEPC/controladorD.php',
				  dataType: "html",
	            contentType: false,
	            processData: false,
	            data: form_data,
 beforeSend: function() {
$('#2'+nombre).html('<p style="color:green;">Cargando archivo!</p>');
$('#respuestaser').html('<p style="color:green;">Actualizado!</p>');
    },				
	            success:function(response) {

if($.trim(response) == 2 ){

$('#2'+nombre).html('<p style="color:red;">Error, archivo diferente a PDF, JPG o GIF.</p>');
$('#'+nombre).val("");
}else{
$('#'+nombre).val(response);
$('#2'+nombre).html('<a target="_blank" href="includes/archivos/'+$.trim(response)+'">Visualizar!</a>');	
}

	            }
	        });
	    }
	}



	$(document).ready(function(){

/*infofiscaladj_ENVIAR_IMAIL*/
$("#clickENVIARInfoFiscal").click(function(){
	
   $.ajax({  
    url:"datosEPC/controladorD.php",
    method:"POST",  
    data:$('#dirInfoFiscalform').serialize(),

    beforeSend:function(){  
    $('#mensajeINFORMACIONFISCAL').html('cargando'); 
    }, 	
	
    success:function(data){
	
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){
				
			$('#dataModal').modal('hide');
			$("#resetdocs_info_fiscal").load(location.href + " #resetdocs_info_fiscal");
			$("#mensajeINFORMACIONFISCAL").html("<span id='ACTUALIZADO' >"+data+"</span>");

			}else{
				
			$("#mensajeINFORMACIONFISCAL").html(data);
			
		}
    }  
   });
   
});


/*    if( $(this).is(':checked') ){
        // Hacer algo si el checkbox ha sido seleccionado
        alert("El checkbox con valor " + $(this).val() + " ha sido seleccionado");
    }*/
//SCRIPT enviar EMAIL
$(document).on('click', '#enviari_email_infofiscaladj', function(){
	
var infofiscaladj_ENVIAR_IMAIL2 = $('#infofiscaladj_ENVIAR_IMAIL2').val();

 if($(ADJUNTAR_FOTOS_INFORMACION_1).is(":checked")){
	 var ADJUNTAR_FOTOS_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_FOTOS_INFORMACION_1 ='0';		 
	 }
	 
 if($('#ADJUNTAR_PRESENTACION_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_PRESENTACION_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_PRESENTACION_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_LIGA_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_LIGA_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_LIGA_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_CONTRATO_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_CONTRATO_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_CONTRATO_INFORMACION_1 ='0';		 
	 }	 
 if($('#ADJUNTAR_CONTPROV_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_CONTPROV_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_CONTPROV_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_CONVENIOS_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_CONVENIOS_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_CONVENIOS_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_CONSFISCAL_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_CONSFISCAL_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_CONSFISCAL_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_OPINION_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_OPINION_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_OPINION_INFORMACION_1 ='0';		 
	 }		 
 if($('#ADJUNTAR_REFISCAL_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_REFISCAL_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_REFISCAL_INFORMACION_1 ='0';		 
	 }	
 if($('#ADJUNTAR_CDOMICI_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_CDOMICI_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_CDOMICI_INFORMACION_1 ='0';		 
	 }	
 if($('#ADJUNTAR_ESTCUENTA_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_ESTCUENTA_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_ESTCUENTA_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_ACTA_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_ACTA_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_ACTA_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_PNOTARIAL_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_PNOTARIAL_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_PNOTARIAL_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_LEGAL_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_LEGAL_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_LEGAL_INFORMACION_1 ='0';		 
	 }
 if($('#ADJUNTAR_SEGURO_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_SEGURO_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_SEGURO_INFORMACION_1 ='0';		 
	 }	 
 if($('#ADJUNTAR_LOGO_INFORMACION_1').is(":checked")){
	 var ADJUNTAR_LOGO_INFORMACION_1 ='1';
	 }else{
	 var ADJUNTAR_LOGO_INFORMACION_1 ='0';		 
	 }
$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
//ADJUNTAR_LOGO_INFORMACION_1
data:{infofiscaladj_ENVIAR_IMAIL2:infofiscaladj_ENVIAR_IMAIL2,ADJUNTAR_SEGURO_INFORMACION_1:ADJUNTAR_SEGURO_INFORMACION_1,ADJUNTAR_FOTOS_INFORMACION_1:ADJUNTAR_FOTOS_INFORMACION_1,ADJUNTAR_PRESENTACION_INFORMACION_1:ADJUNTAR_PRESENTACION_INFORMACION_1,ADJUNTAR_CONTRATO_INFORMACION_1:ADJUNTAR_CONTRATO_INFORMACION_1,ADJUNTAR_LIGA_INFORMACION_1:ADJUNTAR_LIGA_INFORMACION_1,ADJUNTAR_CONTPROV_INFORMACION_1:ADJUNTAR_CONTPROV_INFORMACION_1,ADJUNTAR_CONVENIOS_INFORMACION_1:ADJUNTAR_CONVENIOS_INFORMACION_1,ADJUNTAR_CONSFISCAL_INFORMACION_1:ADJUNTAR_CONSFISCAL_INFORMACION_1,ADJUNTAR_OPINION_INFORMACION_1:ADJUNTAR_OPINION_INFORMACION_1,ADJUNTAR_REFISCAL_INFORMACION_1:ADJUNTAR_REFISCAL_INFORMACION_1,ADJUNTAR_CDOMICI_INFORMACION_1:ADJUNTAR_CDOMICI_INFORMACION_1,ADJUNTAR_ESTCUENTA_INFORMACION_1:ADJUNTAR_ESTCUENTA_INFORMACION_1,ADJUNTAR_ACTA_INFORMACION_1:ADJUNTAR_ACTA_INFORMACION_1,ADJUNTAR_PNOTARIAL_INFORMACION_1:ADJUNTAR_PNOTARIAL_INFORMACION_1,ADJUNTAR_LEGAL_INFORMACION_1:ADJUNTAR_LEGAL_INFORMACION_1,ADJUNTAR_LOGO_INFORMACION_1:ADJUNTAR_LOGO_INFORMACION_1},
beforeSend:function(){
$('#respuestaemail').html('cargando');
},
success:function(data){
$('#respuestaemail').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});












		});
		
	</script>