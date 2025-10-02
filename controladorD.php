<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    }

define('__ROOT1__', dirname(dirname(__FILE__)));
include_once (__ROOT1__."/includes/error_reporting.php");
include_once (__ROOT1__."/datosEPC/class.epcinnD.php");

$conexion = NEW accesoclase();
$herramientas = NEW herramientas();


$hDatosCorp = isset($_POST["hDatosCorp"])?$_POST["hDatosCorp"]:"";
$hDatosCorpfiscal = isset($_POST["hDatosCorpfiscal"])?$_POST["hDatosCorpfiscal"]:"";
$hDatosCorpCONTACTOS = isset($_POST["hDatosCorpCONTACTOS"])?$_POST["hDatosCorpCONTACTOS"]:"";
$borracontactosempresa = isset($_POST["borracontactosempresa"])?$_POST["borracontactosempresa"]:"";
$ENVIARCONTACTO2 = isset($_POST["ENVIARCONTACTO2"])?$_POST["ENVIARCONTACTO2"]:"";
$hDatosCorpBODEGAS = isset($_POST["hDatosCorpBODEGAS"])?$_POST["hDatosCorpBODEGAS"]:"";

$hDatosCorpservicios = isset($_POST["hDatosCorpservicios"])?$_POST["hDatosCorpservicios"]:"";
$hDatosCorpinfofiscal = isset($_POST["hDatosCorpinfofiscal"])?$_POST["hDatosCorpinfofiscal"]:"";
$hDatosCorpDOCUCLASIF = isset($_POST["hDatosCorpDOCUCLASIF"])?$_POST["hDatosCorpDOCUCLASIF"]:"";
$hDatosCordatoslegales = isset($_POST["hDatosCordatoslegales"])?$_POST["hDatosCordatoslegales"]:"";
$hDatosbancarios = isset($_POST["hDatosbancarios"])?$_POST["hDatosbancarios"]:"";
$hDatosCorREFERENCIAS = isset($_POST["hDatosCorREFERENCIAS"])?$_POST["hDatosCorREFERENCIAS"]:"";

$borraPRODUCTOSSERV  = isset($_POST["borraPRODUCTOSSERV"])?$_POST["borraPRODUCTOSSERV"]:"";
$borraDatosBan  = isset($_POST["borraDatosBan"])?$_POST["borraDatosBan"]:"";
$borraDATOSCORPFISCAL1 = isset($_POST["borraDATOSCORPFISCAL1"])?$_POST["borraDATOSCORPFISCAL1"]:"";
$borraDirBodegaborrar = isset($_POST["borraDirBodegaborrar"])?$_POST["borraDirBodegaborrar"]:"";
$borrareferencias = isset($_POST["borrareferencias"])?$_POST["borrareferencias"]:"";
$hDatosBODEGASCONTACTOS = isset($_POST["hDatosBODEGASCONTACTOS"])?$_POST["hDatosBODEGASCONTACTOS"]:"";
$hDatosCorRECIBOS = isset($_POST["hDatosCorRECIBOS"])?$_POST["hDatosCorRECIBOS"]:"";

$ENVIARDatosCorpfiscal22=isset($_POST["ENVIARDatosCorpfiscal22"])?$_POST["ENVIARDatosCorpfiscal22"]:"";
$ENVIARbodegas=isset($_POST["ENVIARbodegas"])?$_POST["ENVIARbodegas"]:"";
$ENVIARPRODSERV2=isset($_POST["ENVIARPRODSERV2"])?$_POST["ENVIARPRODSERV2"]:"";
$ENVIARDATOSBANCARIOS2=isset($_POST["ENVIARDATOSBANCARIOS2"])?$_POST["ENVIARDATOSBANCARIOS2"]:"";
$ENVIARReferenciasComerciales=isset($_POST["ENVIARReferenciasComerciales"])?$_POST["ENVIARReferenciasComerciales"]:"";
$borradocuclasificados=isset($_POST["borradocuclasificados"])?$_POST["borradocuclasificados"]:"";
$ENVIARDATOSBANCARIOS2=isset($_POST["ENVIARDATOSBANCARIOS2"])?$_POST["ENVIARDATOSBANCARIOS2"]:"";
$borraRECIBOSCYF=isset($_POST["borraRECIBOSCYF"])?$_POST["borraRECIBOSCYF"]:"";
$ENVIARComprobantesFacturas=isset($_POST["ENVIARComprobantesFacturas"])?$_POST["ENVIARComprobantesFacturas"]:"";
$borraDATOSCONTACTOSBODE=isset($_POST["borraDATOSCONTACTOSBODE"])?$_POST["borraDATOSCONTACTOSBODE"]:"";
$ENVIARDATOSCONTACTOSBODE =isset($_POST["ENVIARDATOSCONTACTOSBODE"])?$_POST["ENVIARDATOSCONTACTOSBODE"]:"";
$ENVIARInfoFiscal =isset($_POST["ENVIARInfoFiscal"])?$_POST["ENVIARInfoFiscal"]:"";
$IPInfoFiscal =isset($_POST["IPInfoFiscal"])?$_POST["IPInfoFiscal"]:"";
$borradocsinfofiscal =isset($_POST["borradocsinfofiscal"])?$_POST["borradocsinfofiscal"]:"";
$listadoEMPRESA = isset($_POST["listadoEMPRESA"])?$_POST["listadoEMPRESA"]:"";
$DCORP_ENVIAR_IMAIL = isset($_POST["DCORP_ENVIAR_IMAIL"])?$_POST["DCORP_ENVIAR_IMAIL"]:"";
$DDirfiscala1_ENVIAR_IMAIL = isset($_POST["DDirfiscala1_ENVIAR_IMAIL"])?$_POST["DDirfiscala1_ENVIAR_IMAIL"]:"";
$CONTACTOS_ENVIAR_IMAIL = isset($_POST["CONTACTOS_ENVIAR_IMAIL"])?$_POST["CONTACTOS_ENVIAR_IMAIL"]:"";
$dirBODEGAS_ENVIAR_IMAIL = isset($_POST["dirBODEGAS_ENVIAR_IMAIL"])?$_POST["dirBODEGAS_ENVIAR_IMAIL"]:"";
$CONTBODE_ENVIAR_IMAIL = isset($_POST["CONTBODE_ENVIAR_IMAIL"])?$_POST["CONTBODE_ENVIAR_IMAIL"]:"";
$pSERVICIOS_ENVIAR_IMAIL = isset($_POST["pSERVICIOS_ENVIAR_IMAIL"])?$_POST["pSERVICIOS_ENVIAR_IMAIL"]:"";
$infofiscaladj_ENVIAR_IMAIL = isset($_POST["infofiscaladj_ENVIAR_IMAIL"])?$_POST["infofiscaladj_ENVIAR_IMAIL"]:"";
$RECIBOScf_ENVIAR_IMAIL = isset($_POST["RECIBOScf_ENVIAR_IMAIL"])?$_POST["RECIBOScf_ENVIAR_IMAIL"]:"";
$docuclasif_ENVIAR_IMAIL = isset($_POST["docuclasif_ENVIAR_IMAIL"])?$_POST["docuclasif_ENVIAR_IMAIL"]:"";
$legales_ENVIAR_IMAIL = isset($_POST["legales_ENVIAR_IMAIL"])?$_POST["legales_ENVIAR_IMAIL"]:"";
$bancarios_ENVIAR_IMAIL = isset($_POST["bancarios_ENVIAR_IMAIL"])?$_POST["bancarios_ENVIAR_IMAIL"]:"";
$referencias_ENVIAR_IMAIL = isset($_POST["referencias_ENVIAR_IMAIL"])?$_POST["referencias_ENVIAR_IMAIL"]:"";
$infofiscaladj_ENVIAR_IMAIL2 = isset($_POST["infofiscaladj_ENVIAR_IMAIL2"])?$_POST["infofiscaladj_ENVIAR_IMAIL2"]:"";
$ENVIARclasificados2 = isset($_POST["ENVIARclasificados2"])?$_POST["ENVIARclasificados2"]:"";
$borra_presentacion = isset($_POST["borra_presentacion"])?$_POST["borra_presentacion"]:"";
$ENVIARpresentacion = isset($_POST["ENVIARpresentacion"])?$_POST["ENVIARpresentacion"]:"";
$Hpresentacion = isset($_POST["Hpresentacion"])?$_POST["Hpresentacion"]:"";
$presentacion_ENVIAR_IMAIL = isset($_POST["presentacion_ENVIAR_IMAIL"])?$_POST["presentacion_ENVIAR_IMAIL"]:"";


$DOCUMENTO_FISCAL = isset($_POST["DOCUMENTO_FISCAL"])?$_POST["DOCUMENTO_FISCAL"]:"";
$enviarnuevo_FISCAL = isset($_POST["enviarnuevo_FISCAL"])?$_POST["enviarnuevo_FISCAL"]:"";
$BORRARNUEVOFISCAL = isset($_POST["BORRARNUEVOFISCAL"])?$_POST["BORRARNUEVOFISCAL"]:"";
$IPnuevodocumento = isset($_POST["IPnuevodocumento"])?$_POST["IPnuevodocumento"]:"";
//enviarnuevo_FISCAL
$validaDOCUMENTOSFISCAL = isset($_POST["validaDOCUMENTOSFISCAL"])?$_POST["validaDOCUMENTOSFISCAL"]:"";
$ENVIAFISCAL = isset($_POST["ENVIAFISCAL"])?$_POST["ENVIAFISCAL"]:"";
$borradocufiscal = isset($_POST["borradocufiscal"])?$_POST["borradocufiscal"]:"";
$ENVIAR_EMAIL_DOCUFISCAL = isset($_POST["ENVIAR_EMAIL_DOCUFISCAL"])?$_POST["ENVIAR_EMAIL_DOCUFISCAL"]:"";

 if($validaDOCUMENTOSFISCAL == 'validaDOCUMENTOSFISCAL' or $ENVIAFISCAL == 'ENVIAFISCAL'){
	 
if( $_FILES["ADJUNTAR_DOCUMENTO_LEGAL"] == true){
$ADJUNTAR_DOCUMENTO_LEGAL = $conexion->solocargar("ADJUNTAR_DOCUMENTO_LEGAL");
}if($ADJUNTAR_DOCUMENTO_LEGAL=='2' or $ADJUNTAR_DOCUMENTO_LEGAL=='' or $ADJUNTAR_DOCUMENTO_LEGAL=='1'){
	$ADJUNTAR_DOCUMENTO_LEGAL1="";
} else{
 $ADJUNTAR_DOCUMENTO_LEGAL1 = $ADJUNTAR_DOCUMENTO_LEGAL;
}	 
	 
$DOCUMENTO_LEGAL = isset($_POST["DOCUMENTO_LEGAL"])?$_POST["DOCUMENTO_LEGAL"]:"";

$ADJUNTAR_DOCUMENTO_OBSERVACIONES = isset($_POST["ADJUNTAR_DOCUMENTO_OBSERVACIONES"])?$_POST["ADJUNTAR_DOCUMENTO_OBSERVACIONES"]:"";
$FECHA_ULTIMA_DOCUMEN = isset($_POST["FECHA_ULTIMA_DOCUMEN"])?$_POST["FECHA_ULTIMA_DOCUMEN"]:"";
$validaDOCUMENTOSFISCAL = isset($_POST["validaDOCUMENTOSFISCAL"])?$_POST["validaDOCUMENTOSFISCAL"]:"";
$IPdocumentosfiscales = isset($_POST["IPdocumentosfiscales"])?$_POST["IPdocumentosfiscales"]:""; 
//ENVIAFISCAL

//print_r($_POST);
	echo $conexion->documentofiscal ($DOCUMENTO_LEGAL ,$ADJUNTAR_DOCUMENTO_LEGAL, $ADJUNTAR_DOCUMENTO_OBSERVACIONES , $FECHA_ULTIMA_DOCUMEN , $validaDOCUMENTOSFISCAL,$IPdocumentosfiscales,$ENVIAFISCAL);
}

elseif($ENVIAR_EMAIL_DOCUFISCAL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($ENVIAR_EMAIL_DOCUFISCAL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['fiscalesdocu'])?$_POST['fiscalesdocu']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}                                                                   
/*nuevo variables_informacionfiscal_logo*/                           



$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('DOCUMENTO_LEGAL,ADJUNTAR_DOCUMENTO_LEGAL,ADJUNTAR_DOCUMENTO_OBSERVACIONES',

'NOMBRE DEL DOCUMENTO , DOCUMENTO, OBSERVACIONES', '03DOCUMENTOSFISCALES',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );

$variables = 'ADJUNTAR_DOCUMENTO_LEGAL, ';
// trim($variables, ',');

 $cadenacompleta =substr($variables, 0, -2);
 
$adjuntos = $conexion->ADJUNTA_IMAGENES_EMAIL($cadenacompleta,'03DOCUMENTOSFISCALES', " where idRelacion = '".$_SESSION['idlc']."' ".$query2 );

$html = $conexion->html2('DOCUMENTOS FISCALES DEL PROVEEDOR',$MANDA_INFORMACION );
//$logo = 'ADJUNTAR_LOGO_INFORMACION_2023_05_31_07_45_49.jpg';
$idlogo = $conexion->variable_comborelacion1a();
$conn = $conexion->db();
	$smtp = $herramientas->array_smtp_ID($conn,$_SESSION['idlc']);//adaptado
$logo = $conexion->variables_informacionfiscal_logo($idlogo);
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject,$smtp);
}

elseif($borradocufiscal == 'borradocufiscal'){
	$borra_id_FISCAL = isset($_POST["borra_id_FISCAL"])?$_POST["borra_id_FISCAL"]:"";
		
	echo $conexion->borradocufiscal($borra_id_FISCAL);
   	//include_once (__ROOT1__."/includes/crea_funciones.php");
} 


if($DOCUMENTO_FISCAL =='DOCUMENTO_FISCAL' or $enviarnuevo_FISCAL == 'enviarnuevo_FISCAL'){
$nuevo_documento = isset($_POST["nuevo_documento"])?$_POST["nuevo_documento"]:"";
$DOCUMENTO_FISCAL = isset($_POST["DOCUMENTO_FISCAL"])?$_POST["DOCUMENTO_FISCAL"]:""; 
$IPnuevodocumento = isset($_POST["IPnuevodocumento"])?$_POST["IPnuevodocumento"]:"";


echo $conexion->nuevodocumento($nuevo_documento , $DOCUMENTO_FISCAL,$enviarnuevo_FISCAL,$IPnuevodocumento);
}

elseif($BORRARNUEVOFISCAL == 'BORRARNUEVOFISCAL'){
	$borra_id_NUEVOD = isset($_POST["borra_id_NUEVOD"])?$_POST["borra_id_NUEVOD"]:"";
		
	echo $conexion->BORRARNUEVOFISCAL($borra_id_NUEVOD);
   	//include_once (__ROOT1__."/includes/crea_funciones.php");


}









 if($Hpresentacion=='Hpresentacion' OR $ENVIARpresentacion =='ENVIARpresentacion'){                         
      if( $_FILES["PRESENTACION_ARCHIVO"] == true){
$PRESENTACION_ARCHIVO = $conexion->solocargar("PRESENTACION_ARCHIVO");
}if($PRESENTACION_ARCHIVO=='2' or $PRESENTACION_ARCHIVO=='' or $PRESENTACION_ARCHIVO=='1'){
 $PRESENTACION_ARCHIVO1 = "";	
}else{
 $PRESENTACION_ARCHIVO1 = $PRESENTACION_ARCHIVO;
}	
	
$PRESENTACION_NOMBRE = isset($_POST["PRESENTACION_NOMBRE"])?$_POST["PRESENTACION_NOMBRE"]:"";
$PRESENTACION_EMPRESA = isset($_POST["PRESENTACION_EMPRESA"])?$_POST["PRESENTACION_EMPRESA"]:"";
$PRESENTACION_FECHA = isset($_POST["PRESENTACION_FECHA"])?$_POST["PRESENTACION_FECHA"]:"";
$PRESENTACION_PERSONAS = isset($_POST["PRESENTACION_PERSONAS"])?$_POST["PRESENTACION_PERSONAS"]:"";
$PRESENTACION_CORREOS = isset($_POST["PRESENTACION_CORREOS"])?$_POST["PRESENTACION_CORREOS"]:"";

$PRE_OBSERVACIONES = isset($_POST["PRE_OBSERVACIONES"])?$_POST["PRE_OBSERVACIONES"]:""; 

$FECHA_ULTIMA_CARGA_PRE = isset($_POST["FECHA_ULTIMA_CARGA_PRE"])?$_POST["FECHA_ULTIMA_CARGA_PRE"]:"";

$Hpresentacion = isset($_POST["Hpresentacion"])?$_POST["Hpresentacion"]:""; 
	
$IPpresentaciones = isset($_POST["IPpresentaciones"])?$_POST["IPpresentaciones"]:""; 	
	
 echo $conexion->presentacion($PRESENTACION_NOMBRE , $PRESENTACION_EMPRESA ,$PRESENTACION_ARCHIVO, $PRESENTACION_FECHA , $PRESENTACION_PERSONAS , $PRESENTACION_CORREOS , $PRE_OBSERVACIONES , $FECHA_ULTIMA_CARGA_PRE , $Hpresentacion,$ENVIARpresentacion,$IPpresentaciones);

}
  
/*PARA ENVIAR EMAIL*/
   elseif($presentacion_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($presentacion_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['PRESENTACIONES'])?$_POST['PRESENTACIONES']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}                                                                   
/*nuevo*/                           



$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('PRESENTACION_NOMBRE,PRESENTACION_EMPRESA,PRESENTACION_ARCHIVO,PRESENTACION_FECHA,PRE_OBSERVACIONES',

'NOMBRE DE LA PRESENTACIÓN,EMPRESA,PRESENTACIÓN,FECHA DE ENVIO,OBSERVACIONES ', '03presentacionepc',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2);

$variables = 'PRESENTACION_ARCHIVO, ';


 $cadenacompleta =substr($variables, 0, -2);
 
$adjuntos = $conexion->ADJUNTA_IMAGENES_EMAIL($cadenacompleta,'03presentacionepc', " where idRelacion = '".$_SESSION['idlc']."' ".$query2 );

$html = $conexion->html2('PRESENTACIONES',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}

  elseif($borra_presentacion == 'borra_presentacion'){
	$borra_id_PRE = isset($_POST["borra_id_PRE"])?$_POST["borra_id_PRE"]:"";
		
	echo $conexion->borra_presentacion($borra_id_PRE);	


}

      //DATOS DE LA EMPRESA-DIRECCION DE LA EMPRESA//
if($hDatosCorp =='hDatosCorp'){
$NFE_INFORMACION = isset($_POST["NFE_INFORMACION"])?$_POST["NFE_INFORMACION"]:"";
$NCE_INFORMACION = isset($_POST["NCE_INFORMACION"])?$_POST["NCE_INFORMACION"]:"";
$NCE_OBSERVACIONES = isset($_POST["NCE_OBSERVACIONES"])?$_POST["NCE_OBSERVACIONES"]:"";
$RFC_INFORMACION = isset($_POST["RFC_INFORMACION"])?$_POST["RFC_INFORMACION"]:"";
$GDE_INFORMACION = isset($_POST["GDE_INFORMACION"])?$_POST["GDE_INFORMACION"]:"";
$ED_INFORMACION = isset($_POST["ED_INFORMACION"])?$_POST["ED_INFORMACION"]:"";
$CA_INFORMACION = isset($_POST["CA_INFORMACION"])?$_POST["CA_INFORMACION"]:"";
$NE_INFORMACION = isset($_POST["NE_INFORMACION"])?$_POST["NE_INFORMACION"]:"";
$NI_INFORMACION = isset($_POST["NI_INFORMACION"])?$_POST["NI_INFORMACION"]:"";
$NDO_INFORMACION = isset($_POST["NDO_INFORMACION"])?$_POST["NDO_INFORMACION"]:"";
$COL_INFORMACION = isset($_POST["COL_INFORMACION"])?$_POST["COL_INFORMACION"]:"";
$AL_INFORMACION = isset($_POST["AL_INFORMACION"])?$_POST["AL_INFORMACION"]:"";
$CP_INFORMACION = isset($_POST["CP_INFORMACION"])?$_POST["CP_INFORMACION"]:"";
$CIU_INFORMACION = isset($_POST["CIU_INFORMACION"])?$_POST["CIU_INFORMACION"]:"";
$ES_INFORMACION = isset($_POST["ES_INFORMACION"])?$_POST["ES_INFORMACION"]:"";
$PA_INFORMACION = isset($_POST["PA_INFORMACION"])?$_POST["PA_INFORMACION"]:"";
$P_UBICACION_MAPA_EPC = isset($_POST["P_UBICACION_MAPA_EPC"])?$_POST["P_UBICACION_MAPA_EPC"]:"";
$TEL_INFORMACION = isset($_POST["TEL_INFORMACION"])?$_POST["TEL_INFORMACION"]:"";
$TEL2_INFORMACION = isset($_POST["TEL2_INFORMACION"])?$_POST["TEL2_INFORMACION"]:"";
$WHA_INFORMACION = isset($_POST["WHA_INFORMACION"])?$_POST["WHA_INFORMACION"]:"";
$PAG_INFORMACION = isset($_POST["PAG_INFORMACION"])?$_POST["PAG_INFORMACION"]:"";
$NAP_INFORMACION = isset($_POST["NAP_INFORMACION"])?$_POST["NAP_INFORMACION"]:"";
$NFE_OBSERVACIONES = isset($_POST["NFE_OBSERVACIONES"])?$_POST["NFE_OBSERVACIONES"]:"";
$NFE_FECHA_ULTIMACARGA = isset($_POST["NFE_FECHA_ULTIMACARGA"])?$_POST["NFE_FECHA_ULTIMACARGA"]:"";

$FISICA_MORAL = isset($_POST["FISICA_MORAL"])?$_POST["FISICA_MORAL"]:"";
$REGIMEN_FISCAL_MTDP = isset($_POST["REGIMEN_FISCAL_MTDP"])?$_POST["REGIMEN_FISCAL_MTDP"]:"";
$METODO_DE_PAGO = isset($_POST["METODO_DE_PAGO"])?$_POST["METODO_DE_PAGO"]:"";
$FORMADE_PAGO = isset($_POST["FORMADE_PAGO"])?$_POST["FORMADE_PAGO"]:"";
$USO_CFDI = isset($_POST["USO_CFDI"])?$_POST["USO_CFDI"]:"";

$hDatosCorp = isset($_POST["hDatosCorp"])?$_POST["hDatosCorp"]:"";
$DCORP_ENVIAR_IMAIL = isset($_POST["DCORP_ENVIAR_IMAIL"])?$_POST["DCORP_ENVIAR_IMAIL"]:"";
   

   echo $conexion->guardarDATOSCORP  ($NFE_INFORMACION , $NCE_INFORMACION , $NCE_OBSERVACIONES , $RFC_INFORMACION , $GDE_INFORMACION , $ED_INFORMACION , $CA_INFORMACION , $NE_INFORMACION , $NI_INFORMACION , $NDO_INFORMACION , $COL_INFORMACION , $AL_INFORMACION , $CP_INFORMACION , $CIU_INFORMACION , $ES_INFORMACION , $PA_INFORMACION , $P_UBICACION_MAPA_EPC , $TEL_INFORMACION , $TEL2_INFORMACION , $WHA_INFORMACION , $PAG_INFORMACION , $NAP_INFORMACION , $NFE_OBSERVACIONES , $NFE_FECHA_ULTIMACARGA , $hDatosCorp ,$FISICA_MORAL,$REGIMEN_FISCAL_MTDP,$METODO_DE_PAGO,$FORMADE_PAGO,$USO_CFDI, $DCORP_ENVIAR_IMAIL);
    //*include_once (__ROOT1__."/includes/crea_funciones.php");/*

}
/*PARA ENVIAR EMAIL*/
elseif($DCORP_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($DCORP_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
//ED_OBSERVACIONES
$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('NFE_INFORMACION,NCE_INFORMACION,NCE_OBSERVACIONES , RFC_INFORMACION , 
GDE_INFORMACION,ED_INFORMACION , CA_INFORMACION , NE_INFORMACION , 
NI_INFORMACION,NDO_INFORMACION , COL_INFORMACION , AL_INFORMACION,CP_INFORMACION,CIU_INFORMACION, ES_INFORMACION , PA_INFORMACION , 
P_UBICACION_MAPA_EPC , TEL_INFORMACION , TEL2_INFORMACION , WHA_INFORMACION , 
PAG_INFORMACION , NAP_INFORMACION , NFE_OBSERVACIONES ',
//CP_INFORMACION
'NOMBRE FISCAL DE LA EMPRESA,
 NOMBRE COMERCIAL DE LA EMPRESA ,
 INICIALES DE LA EMPRESA ,
 RFC , 
 GIRO DE LA EMPRESA,
EDIFICIO,
CALLE,
NÚMERO EXTERIOR,
NÚMERO INTERIOR,
NÚMERO DE OFICINA,
COLONIA,
ALCALDÍA,
C.P.,
CIUDAD,
ESTADO,
PAÍS,
UBICACIÓN EN EL MAPA,
TELÉFONO 1,
TELÉFONO 2,
WHATSAPP,
PÁGINA WEB,
NOMBRE DE LA APP,
OBSERVACIONES',
'03datosdelaempresa', " where id = '".$_SESSION['idlc']."' " );
$html = $conexion->html2('DATOS DE LA EMPRESA',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}



elseif($hDatosCorpCONTACTOS=='hDatosCorpCONTACTOS' OR $ENVIARCONTACTO2 =='ENVIARCONTACTO2'){

	if( $_FILES["TARJETA_PRE"] == true){
$TARJETA_PRE = $conexion->solocargar("TARJETA_PRE");
}if($TARJETA_PRE=='2' or $TARJETA_PRE=='' or $TARJETA_PRE=='1'){
	 $TARJETA_PRE1 = '';
}


$NOC_INFORMACION = isset($_POST["NOC_INFORMACION"])?$_POST["NOC_INFORMACION"]:"";
$NOC_OBSERVACI0NES = isset($_POST["NOC_OBSERVACI0NES"])?$_POST["NOC_OBSERVACI0NES"]:"";
$NOC_FECHA_ULTIMA_CARGA = isset($_POST["NOC_FECHA_ULTIMA_CARGA"])?$_POST["NOC_FECHA_ULTIMA_CARGA"]:"";
$NCEL_INFORMACION = isset($_POST["NCEL_INFORMACION"])?$_POST["NCEL_INFORMACION"]:"";
$NCEL_OBSERVACI0NES = isset($_POST["NCEL_OBSERVACI0NES"])?$_POST["NCEL_OBSERVACI0NES"]:"";
$NCEL_FECHA_ULTIMA_CARGA = isset($_POST["NCEL_FECHA_ULTIMA_CARGA"])?$_POST["NCEL_FECHA_ULTIMA_CARGA"]:"";
$MAIL_INFORMACION = isset($_POST["MAIL_INFORMACION"])?$_POST["MAIL_INFORMACION"]:"";
$MAIL_OBSERVACI0NES = isset($_POST["MAIL_OBSERVACI0NES"])?$_POST["MAIL_OBSERVACI0NES"]:"";
$MAIL_FECHA_ULTIMA_CARGA = isset($_POST["MAIL_FECHA_ULTIMA_CARGA"])?$_POST["MAIL_FECHA_ULTIMA_CARGA"]:"";
$NEX_INFORMACION = isset($_POST["NEX_INFORMACION"])?$_POST["NEX_INFORMACION"]:"";
$NEX_OBSERVACI0NES = isset($_POST["NEX_OBSERVACI0NES"])?$_POST["NEX_OBSERVACI0NES"]:"";
$NEX_FECHA_ULTIMA_CARGA = isset($_POST["NEX_FECHA_ULTIMA_CARGA"])?$_POST["NEX_FECHA_ULTIMA_CARGA"]:"";
$NOC2_INFORMACION = isset($_POST["NOC2_INFORMACION"])?$_POST["NOC2_INFORMACION"]:"";
$NOC2_OBSERVACI0NES = isset($_POST["NOC2_OBSERVACI0NES"])?$_POST["NOC2_OBSERVACI0NES"]:"";
$NOC2_FECHA_ULTIMA_CARGA = isset($_POST["NOC2_FECHA_ULTIMA_CARGA"])?$_POST["NOC2_FECHA_ULTIMA_CARGA"]:"";
$NCEL2_INFORMACION = isset($_POST["NCEL2_INFORMACION"])?$_POST["NCEL2_INFORMACION"]:"";
$NCEL2_OBSERVACI0NES = isset($_POST["NCEL2_OBSERVACI0NES"])?$_POST["NCEL2_OBSERVACI0NES"]:"";
$NCEL2_FECHA_ULTIMA_CARGA = isset($_POST["NCEL2_FECHA_ULTIMA_CARGA"])?$_POST["NCEL2_FECHA_ULTIMA_CARGA"]:"";
$MAIL2_INFORMACION = isset($_POST["MAIL2_INFORMACION"])?$_POST["MAIL2_INFORMACION"]:"";
$MAIL2_OBSERVACI0NES = isset($_POST["MAIL2_OBSERVACI0NES"])?$_POST["MAIL2_OBSERVACI0NES"]:"";
$MAIL2_FECHA_ULTIMA_CARGA = isset($_POST["MAIL2_FECHA_ULTIMA_CARGA"])?$_POST["MAIL2_FECHA_ULTIMA_CARGA"]:"";
$NEX2_INFORMACION = isset($_POST["NEX2_INFORMACION"])?$_POST["NEX2_INFORMACION"]:"";
$NEX2_OBSERVACI0NES = isset($_POST["NEX2_OBSERVACI0NES"])?$_POST["NEX2_OBSERVACI0NES"]:"";
$NEX2_FECHA_ULTIMA_CARGA = isset($_POST["NEX2_FECHA_ULTIMA_CARGA"])?$_POST["NEX2_FECHA_ULTIMA_CARGA"]:"";
$hDatosCorpCONTACTOS = isset($_POST["hDatosCorpCONTACTOS"])?$_POST["hDatosCorpCONTACTOS"]:"";
$DCORCONT_ENVIAR_IMAIL = isset($_POST["DCORCONT_ENVIAR_IMAIL"])?$_POST["DCORCONT_ENVIAR_IMAIL"]:""; 
$borra_id_CE = isset($_POST["borra_id_CE"])?$_POST["borra_id_CE"]:"";
$IPCONTACTO22 = isset($_POST["IPCONTACTO22"])?$_POST["IPCONTACTO22"]:"";


		
		 echo $conexion-> guardarDATOSCONTACTOS ($NOC_INFORMACION , $NOC_OBSERVACI0NES , $NOC_FECHA_ULTIMA_CARGA , $NCEL_INFORMACION , $NCEL_OBSERVACI0NES , $NCEL_FECHA_ULTIMA_CARGA , $MAIL_INFORMACION , $MAIL_OBSERVACI0NES , $MAIL_FECHA_ULTIMA_CARGA , $NEX_INFORMACION , $NEX_OBSERVACI0NES , $NEX_FECHA_ULTIMA_CARGA , $NOC2_INFORMACION , $NOC2_OBSERVACI0NES , $NOC2_FECHA_ULTIMA_CARGA , $NCEL2_INFORMACION , $NCEL2_OBSERVACI0NES , $NCEL2_FECHA_ULTIMA_CARGA , $MAIL2_INFORMACION , $MAIL2_OBSERVACI0NES , $MAIL2_FECHA_ULTIMA_CARGA , $NEX2_INFORMACION , $NEX2_OBSERVACI0NES , $NEX2_FECHA_ULTIMA_CARGA , $hDatosCorpCONTACTOS , $DCORCONT_ENVIAR_IMAIL, $IPCONTACTO22, $ENVIARCONTACTO2,$TARJETA_PRE);
		 	$_SESSION['NOC_INFORMACION1']="";

	//include_once (__ROOT1__."/includes/crea_funciones.php");
  }	
/*PARA ENVIAR EMAIL*/
elseif($CONTACTOS_ENVIAR_IMAIL ==true){

$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($CONTACTOS_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';

/*nuevo*/
$array = isset($_POST['contactos'])?$_POST['contactos']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}
/*nuevo*/

$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('NOC_INFORMACION,NCEL_INFORMACION,MAIL_INFORMACION,NEX_INFORMACION,NOC_OBSERVACI0NES',

'INFORMACIÓN DEL CONTACTO,TELÉFONO DIRECTO,EMAIL DE CONTACTO,NÚMERO DE EXTENSIÓN,OBSERVACI0NES DEL CONTACTO', '03datoscontactosempresa', " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );

$html = $conexion->html2('DATOS DE CONTACTOS',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
//print_r($_POST);


	//include_once (__ROOT1__."/includes/crea_funciones.php");

}  
  
    elseif($borracontactosempresa == 'borracontactosempresa'){
	$borra_id_CE = isset($_POST["borra_id_CE"])?$_POST["borra_id_CE"]:"";
		
	echo $conexion->borracontactosempresa($borra_id_CE);
   	//include_once (__ROOT1__."/includes/crea_funciones.php");
}




$NOC_INFORMACION1 = isset($_POST['NOC_INFORMACION1'])?$_POST['NOC_INFORMACION1']:'';

if($NOC_INFORMACION1==true){
	$NOC_INFORMACION12 = isset($_POST['NOC_INFORMACION12'])?$_POST['NOC_INFORMACION12']:'';
	if($NOC_INFORMACION1=='borra'){
	$_SESSION['NOC_INFORMACION1']="";
	}else{
	$_SESSION['NOC_INFORMACION1']=$NOC_INFORMACION1;		
	}
    echo $NOC_INFORMACION12;
	
}



$NOC_INFORMACION12 = isset($_POST['NOC_INFORMACION12'])?$_POST['NOC_INFORMACION12']:'';

if($NOC_INFORMACION12==true){
	$NOC_INFORMACION22 = isset($_POST['NOC_INFORMACION22'])?$_POST['NOC_INFORMACION22']:'';
	$_SESSION['NOC_INFORMACION21']=$NOC_INFORMACION12;
    echo $NOC_INFORMACION22;
}









   elseif($hDatosCorpBODEGAS=='hDatosCorpBODEGAS' or $ENVIARbodegas=="ENVIARbodegas" /*ENVIARbodegas*/){
		 
$BODEGA_INFORMACION = isset($_POST["BODEGA_INFORMACION1"])?$_POST["BODEGA_INFORMACION1"]:"";
$EDIFICIO_INFORMACION = isset($_POST["EDIFICIO_INFORMACION"])?$_POST["EDIFICIO_INFORMACION"]:"";
$CALLE_INFORMACION = isset($_POST["CALLE_INFORMACION"])?$_POST["CALLE_INFORMACION"]:"";
$NUEX_INFORMACION = isset($_POST["NUEX_INFORMACION"])?$_POST["NUEX_INFORMACION"]:"";
$NUIN_INFORMACION = isset($_POST["NUIN_INFORMACION"])?$_POST["NUIN_INFORMACION"]:"";
$NUOFI_INFORMACION = isset($_POST["NUOFI_INFORMACION"])?$_POST["NUOFI_INFORMACION"]:"";
$COLONIA_INFORMACION = isset($_POST["COLONIA_INFORMACION"])?$_POST["COLONIA_INFORMACION"]:"";
$ALC_INFORMACION = isset($_POST["ALC_INFORMACION"])?$_POST["ALC_INFORMACION"]:"";
$CPB_INFORMACION = isset($_POST["CPB_INFORMACION"])?$_POST["CPB_INFORMACION"]:"";
$CIUD_INFORMACION = isset($_POST["CIUD_INFORMACION"])?$_POST["CIUD_INFORMACION"]:"";
$ESB_INFORMACION = isset($_POST["ESB_INFORMACION"])?$_POST["ESB_INFORMACION"]:"";
$PAIS_INFORMACION = isset($_POST["PAIS_INFORMACION"])?$_POST["PAIS_INFORMACION"]:"";
$B_UBICACION_MAPA_EPC = isset($_POST["B_UBICACION_MAPA_EPC"])?$_POST["B_UBICACION_MAPA_EPC"]:"";
$TELE_INFORMACION = isset($_POST["TELE_INFORMACION"])?$_POST["TELE_INFORMACION"]:"";
$TEL2B_INFORMACION = isset($_POST["TEL2B_INFORMACION"])?$_POST["TEL2B_INFORMACION"]:"";
$WHAT_INFORMACION = isset($_POST["WHAT_INFORMACION"])?$_POST["WHAT_INFORMACION"]:"";
$WEB_INFORMACION = isset($_POST["WEB_INFORMACION"])?$_POST["WEB_INFORMACION"]:"";
$APP_INFORMACION = isset($_POST["APP_INFORMACION"])?$_POST["APP_INFORMACION"]:"";
$EDIFICIO_OBSERVACIONES = isset($_POST["EDIFICIO_OBSERVACIONES"])?$_POST["EDIFICIO_OBSERVACIONES"]:"";
$EDIFICIO_ULTIMA_CARGA = isset($_POST["EDIFICIO_ULTIMA_CARGA"])?$_POST["EDIFICIO_ULTIMA_CARGA"]:"";
$hDatosCorpBODEGAS = isset($_POST["hDatosCorpBODEGAS"])?$_POST["hDatosCorpBODEGAS"]:"";
$IPbodegas22 = isset($_POST["IPbodegas22"])?$_POST["IPbodegas22"]:"";
$dirBODEGAS_ENVIAR_IMAIL = isset($_POST["dirBODEGAS_ENVIAR_IMAIL"])?$_POST["dirBODEGAS_ENVIAR_IMAIL"]:""; 		 		 
	//$ENVIARbodegas $IPbodegas22	 ENVIARbodegas  IPbodegas22
		 
		 echo $conexion-> guardardireccionBODEGAS   ($BODEGA_INFORMACION , $EDIFICIO_INFORMACION , $CALLE_INFORMACION , $NUEX_INFORMACION , $NUIN_INFORMACION , $NUOFI_INFORMACION , $COLONIA_INFORMACION , $ALC_INFORMACION , $CPB_INFORMACION , $CIUD_INFORMACION , $ESB_INFORMACION , $PAIS_INFORMACION , $B_UBICACION_MAPA_EPC , $TELE_INFORMACION , $TEL2B_INFORMACION , $WHAT_INFORMACION , $WEB_INFORMACION , $APP_INFORMACION , $EDIFICIO_OBSERVACIONES , $EDIFICIO_ULTIMA_CARGA , $hDatosCorpBODEGAS , $dirBODEGAS_ENVIAR_IMAIL ,$ENVIARbodegas ,$IPbodegas22);
		 
		 
		 
		 
		//include_once (__ROOT1__."/includes/crea_funciones.php"); 
	
}
/*PARA ENVIAR EMAIL*/
elseif($dirBODEGAS_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($dirBODEGAS_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['bodega'])?$_POST['bodega']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}
/*nuevo*/

$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('BODEGA_INFORMACION,EDIFICIO_INFORMACION,CALLE_INFORMACION,NUEX_INFORMACION,NUIN_INFORMACION,NUOFI_INFORMACION,COLONIA_INFORMACION,ALC_INFORMACION,CPB_INFORMACION,CIUD_INFORMACION,ESB_INFORMACION,PAIS_INFORMACION,B_UBICACION_MAPA_EPC,TELE_INFORMACION,TEL2B_INFORMACION,WHAT_INFORMACION,WEB_INFORMACION,APP_INFORMACION,EDIFICIO_OBSERVACIONES',

'NOMBRE DE LA OFICINA SUCURSAL O BODEGA,EDIFICIO,CALLE,NÚMERO EXTERIOR,NÚMERO INTERIOR,NÚMERO DE OFICINA,COLONIA,ALCALDÍA,C.P,CIUDAD,ESTADO,PAÍS,UBICACIÓN EN EL MAPA,TELEFONO 1,TELEFONO 2,WHATSAPP,PÁGINA WEB,NOMBRE DE LA APP,OBSERVACIONES', '03direcciondebodegas',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );

$html = $conexion->html2('DATOS DE OFICINAS, SUCURSALES O BODEGAS',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
//print_r($_POST);


	//include_once (__ROOT1__."/includes/crea_funciones.php");

}  

elseif($borraDirBodegaborrar=='borraDirBodegaborrar'){
	$borra_id_DirBodega = isset($_POST["borra_id_DirBodega"])?$_POST["borra_id_DirBodega"]:"";
	   echo $conexion->borra_direccionBODEGAS_2($borra_id_DirBodega);
}

elseif($hDatosBODEGASCONTACTOS=='hDatosBODEGASCONTACTOS' or $ENVIARDATOSCONTACTOSBODE == 'ENVIARDATOSCONTACTOSBODE'){
	if( $_FILES["TARJETA_PRE"] == true){
$TARJETA_PRE = $conexion->solocargar("TARJETA_PRE");
}if($TARJETA_PRE=='2' or $TARJETA_PRE=='' or $TARJETA_PRE=='1'){
	 $TARJETA_PRE1 = '';
}	
$BODECONT_OBSERVACI0NES = isset($_POST["BODECONT_OBSERVACI0NES"])?$_POST["BODECONT_OBSERVACI0NES"]:"";
$BODE_FECHA_ULTIMA_CARGA = isset($_POST["BODE_FECHA_ULTIMA_CARGA"])?$_POST["BODE_FECHA_ULTIMA_CARGA"]:"";
$BODEGA_INFORMACION = isset($_POST["BODEGA_INFORMACION"])?$_POST["BODEGA_INFORMACION"]:"";
$NOMBODE_INFORMACION = isset($_POST["NOMBODE_INFORMACION"])?$_POST["NOMBODE_INFORMACION"]:"";
$CELBODE_INFORMACION = isset($_POST["CELBODE_INFORMACION"])?$_POST["CELBODE_INFORMACION"]:"";
$MAILBODE_INFORMACION = isset($_POST["MAILBODE_INFORMACION"])?$_POST["MAILBODE_INFORMACION"]:"";
$NEXBODE_INFORMACION = isset($_POST["NEXBODE_INFORMACION"])?$_POST["NEXBODE_INFORMACION"]:"";
$hDatosBODEGASCONTACTOS = isset($_POST["hDatosBODEGASCONTACTOS"])?$_POST["hDatosBODEGASCONTACTOS"]:"";
$CONTBODE_ENVIAR_IMAIL = isset($_POST["CONTBODE_ENVIAR_IMAIL"])?$_POST["CONTBODE_ENVIAR_IMAIL"]:""; 
$IPDATOSCONTACTOSBODE =isset($_POST["IPDATOSCONTACTOSBODE"])?$_POST["IPDATOSCONTACTOSBODE"]:"";

 	 echo $conexion->guardarDATOSCONTACTOSBODE ($BODECONT_OBSERVACI0NES , $BODE_FECHA_ULTIMA_CARGA , $BODEGA_INFORMACION , $NOMBODE_INFORMACION , $CELBODE_INFORMACION , $MAILBODE_INFORMACION , $NEXBODE_INFORMACION , $hDatosBODEGASCONTACTOS , $CONTBODE_ENVIAR_IMAIL,$TARJETA_PRE,$ENVIARDATOSCONTACTOSBODE, $IPDATOSCONTACTOSBODE);

	
	
//include_once (__ROOT1__."/includes/crea_funciones.php");
}

/*PARA ENVIAR EMAIL*/
elseif($CONTBODE_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($CONTBODE_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['contacbodega'])?$_POST['contacbodega']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}
/*nuevo*/
$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('BODEGA_INFORMACION,NOMBODE_INFORMACION,CELBODE_INFORMACION,MAILBODE_INFORMACION,NEXBODE_INFORMACION,BODECONT_OBSERVACI0NES',
'BODEGA,NOMBRE DEL CONTACTO,TELÉFONO DIRECTO,EMAIL DE CONTACTO,NÚMERO DE EXTENSIÓN,OBSERVACI0NES', '03contactosbodegas',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );
                   
$html = $conexion->html2('DATOS DE CONTACTOS DE OFICINAS, SUCURSALES O BODEGAS',$MANDA_INFORMACION );
//includes/archivos/ADJUNTAR_LOGO_INFORMACION_2023_05_30_05_42_36.png
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
//print_r($_POST);

}


elseif($hDatosCorpservicios=='hDatosCorpservicios' or $ENVIARPRODSERV2=="ENVIARPRODSERV2"){
	
$CSERV_INFORMACION = isset($_POST["CSERV_INFORMACION"])?$_POST["CSERV_INFORMACION"]:"";
$CSERV_OBSERVACIONES = isset($_POST["CSERV_OBSERVACIONES"])?$_POST["CSERV_OBSERVACIONES"]:"";
$CSERV_FECHA_ULTIMA_CARGA = isset($_POST["CSERV_FECHA_ULTIMA_CARGA"])?$_POST["CSERV_FECHA_ULTIMA_CARGA"]:"";
$PAIS_OTORGA_INFORMACION_ = isset($_POST["PAIS_OTORGA_INFORMACION_"])?$_POST["PAIS_OTORGA_INFORMACION_"]:"";
$PAIS_OTORGA_OBSERVACIONES = isset($_POST["PAIS_OTORGA_OBSERVACIONES"])?$_POST["PAIS_OTORGA_OBSERVACIONES"]:"";
$PAIS_OTORGA_ULTIMA_CARGA_ = isset($_POST["PAIS_OTORGA_ULTIMA_CARGA_"])?$_POST["PAIS_OTORGA_ULTIMA_CARGA_"]:"";
$PRODUCTO_INFORMACION_ = isset($_POST["PRODUCTO_INFORMACION_"])?$_POST["PRODUCTO_INFORMACION_"]:"";
$PRODUCTO_OBSERVACIONES = isset($_POST["PRODUCTO_OBSERVACIONES"])?$_POST["PRODUCTO_OBSERVACIONES"]:"";
$PRODUCTO_ULTIMA_CARGA = isset($_POST["PRODUCTO_ULTIMA_CARGA"])?$_POST["PRODUCTO_ULTIMA_CARGA"]:"";
$hDatosCorpservicios = isset($_POST["hDatosCorpservicios"])?$_POST["hDatosCorpservicios"]:"";
$SERVICIOS_ENVIAR_IMAIL = isset($_POST["SERVICIOS_ENVIAR_IMAIL"])?$_POST["SERVICIOS_ENVIAR_IMAIL"]:"";
$IPPRODSERV2 = isset($_POST["IPPRODSERV2"])?$_POST["IPPRODSERV2"]:"";

   echo $conexion->guardarserviciosproducto  ($CSERV_INFORMACION , $CSERV_OBSERVACIONES , $CSERV_FECHA_ULTIMA_CARGA , $PAIS_OTORGA_INFORMACION_ , $PAIS_OTORGA_OBSERVACIONES , $PAIS_OTORGA_ULTIMA_CARGA_ , $PRODUCTO_INFORMACION_ , $PRODUCTO_OBSERVACIONES , $PRODUCTO_ULTIMA_CARGA , $hDatosCorpservicios , $SERVICIOS_ENVIAR_IMAIL, $IPPRODSERV2, $ENVIARPRODSERV2 );
   
   //include_once (__ROOT1__."/includes/crea_funciones.php");
 
}
/*PARA ENVIAR EMAIL*/
elseif($pSERVICIOS_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($pSERVICIOS_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['serviproduc'])?$_POST['serviproduc']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}
/*nuevo*/
$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('PRODUCTO_INFORMACION_,CSERV_OBSERVACIONES',
'PRODUCTO O SERVICIO,OBSERVACIONES', '03serviciosproductos',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );
                   
$html = $conexion->html2('DATOS DE PRODUCTOS Y SERVICIOS',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
//print_r($_POST);
}

elseif($borraPRODUCTOSSERV == 'borraPRODUCTOSSERV'){
	$borra_id_PS = isset($_POST["borra_id_PS"])?$_POST["borra_id_PS"]:"";
echo  $conexion->borra_producto_servicios2($borra_id_PS);
	
}

elseif($hDatosCorpinfofiscal=='hDatosCorpinfofiscal' or $ENVIARInfoFiscal=='ENVIARInfoFiscal'){
	
	


$ADJUNTAR_LOGO_OBSERVACIONES = isset($_POST["ADJUNTAR_LOGO_OBSERVACIONES"])?$_POST["ADJUNTAR_LOGO_OBSERVACIONES"]:"";

$ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA  = isset($_POST["ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA"])?$_POST["ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA"]:"";

  echo $conexion->guardar_docs_info_fiscal($ADJUNTAR_LOGO_INFORMACION1 , $ADJUNTAR_FOTOS_INFORMACION1 , $ADJUNTAR_PRESENTACION_INFORMACION1 , $ADJUNTAR_LIGA_INFORMACION1 , $ADJUNTAR_CONTRATO_INFORMACION1 , $ADJUNTAR_CONTPROV_INFORMACION1 , $ADJUNTAR_CONVENIOS_INFORMACION1 , $ADJUNTAR_CONSFISCAL_INFORMACION1 , $ADJUNTAR_OPINION_INFORMACION1 , $ADJUNTAR_REFISCAL_INFORMACION1 , $ADJUNTAR_CDOMICI_INFORMACION1 , $ADJUNTAR_ESTCUENTA_INFORMACION1 , $ADJUNTAR_ACTA_INFORMACION1 , $ADJUNTAR_PNOTARIAL_INFORMACION1 , $ADJUNTAR_LEGAL_INFORMACION1 , $ADJUNTAR_SEGURO_INFORMACION1 ,$ADJUNTAR_LOGO_OBSERVACIONES,  $ENVIARInfoFiscal,$ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA, $IPInfoFiscal );	


//include_once (__ROOT1__."/includes/crea_funciones.php");
}

elseif($infofiscaladj_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($infofiscaladj_ENVIAR_IMAIL=>$NOMBRE_1);
$iddddd = $_SESSION['idlc'];
$adjuntos = $conexion->ADJUNTA_IMAGENES_EMAIL('
ADJUNTAR_LOGO_INFORMACION,
ADJUNTAR_FOTOS_INFORMACION, 
ADJUNTAR_PRESENTACION_INFORMACION, 
ADJUNTAR_LIGA_INFORMACION, 
ADJUNTAR_CONTRATO_INFORMACION, 
ADJUNTAR_CONTPROV_INFORMACION, 
ADJUNTAR_CONVENIOS_INFORMACION, 
ADJUNTAR_CONSFISCAL_INFORMACION, 
ADJUNTAR_OPINION_INFORMACION, 
ADJUNTAR_REFISCAL_INFORMACION, 
ADJUNTAR_CDOMICI_INFORMACION, 
ADJUNTAR_ESTCUENTA_INFORMACION, 
ADJUNTAR_ACTA_INFORMACION, 
ADJUNTAR_PNOTARIAL_INFORMACION, 
ADJUNTAR_LEGAL_INFORMACION, 
ADJUNTAR_SEGURO_INFORMACION ','03docs_info_fiscal', " where idRelacion = '".$_SESSION['idlc']."' " );



$Subject = 'DATOS SOLICITADOS';
$MANDA_INFORMACION = $conexion->MANDA_INFORMACION(
'ADJUNTAR_LOGO_INFORMACION, 
ADJUNTAR_FOTOS_INFORMACION, 
ADJUNTAR_PRESENTACION_INFORMACION, 
ADJUNTAR_LIGA_INFORMACION, 
ADJUNTAR_CONTRATO_INFORMACION, 
ADJUNTAR_CONTPROV_INFORMACION, 
ADJUNTAR_CONVENIOS_INFORMACION, 
ADJUNTAR_CONSFISCAL_INFORMACION, 
ADJUNTAR_OPINION_INFORMACION, 
ADJUNTAR_REFISCAL_INFORMACION, 
ADJUNTAR_CDOMICI_INFORMACION, 
ADJUNTAR_ESTCUENTA_INFORMACION, 
ADJUNTAR_ACTA_INFORMACION, 
ADJUNTAR_PNOTARIAL_INFORMACION, 
ADJUNTAR_LEGAL_INFORMACION, 
ADJUNTAR_SEGURO_INFORMACION ',
false,
'03docs_info_fiscal', " where idRelacion = '".$_SESSION['idlc']."' ");
//print_r( $adjuntos);

//$adjuntos = array('includes/archivos/ADJUNTAR_ACTA_INFORMACION_2023_05_19_05_46_36.jpg'=>'ADJUNTAR_ACTA_INFORMACION_2023_05_19_05_46_36.jpg');

$html = $conexion->html2('DATOS DE INFORMACIÓN FISCAL',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}
//infofiscaladj_ENVIAR_IMAIL2
elseif($infofiscaladj_ENVIAR_IMAIL2 ==true){
	
$ADJUNTAR_LOGO_INFORMACION_1 = isset($_POST["ADJUNTAR_LOGO_INFORMACION_1"])?$_POST["ADJUNTAR_LOGO_INFORMACION_1"]:"";
$ADJUNTAR_FOTOS_INFORMACION_1 = isset($_POST["ADJUNTAR_FOTOS_INFORMACION_1"])?$_POST["ADJUNTAR_FOTOS_INFORMACION_1"]:"";
$ADJUNTAR_PRESENTACION_INFORMACION_1 = isset($_POST["ADJUNTAR_PRESENTACION_INFORMACION_1"])?$_POST["ADJUNTAR_PRESENTACION_INFORMACION_1"]:"";
$ADJUNTAR_LIGA_INFORMACION_1 = isset($_POST["ADJUNTAR_LIGA_INFORMACION_1"])?$_POST["ADJUNTAR_LIGA_INFORMACION_1"]:"";
$ADJUNTAR_CONTRATO_INFORMACION_1 = isset($_POST["ADJUNTAR_CONTRATO_INFORMACION_1"])?$_POST["ADJUNTAR_CONTRATO_INFORMACION_1"]:"";

$ADJUNTAR_CONTPROV_INFORMACION_1 = isset($_POST["ADJUNTAR_CONTPROV_INFORMACION_1"])?$_POST["ADJUNTAR_CONTPROV_INFORMACION_1"]:"";
$ADJUNTAR_CONVENIOS_INFORMACION_1 = isset($_POST["ADJUNTAR_CONVENIOS_INFORMACION_1"])?$_POST["ADJUNTAR_CONVENIOS_INFORMACION_1"]:"";
$ADJUNTAR_CONSFISCAL_INFORMACION_1 = isset($_POST["ADJUNTAR_CONSFISCAL_INFORMACION_1"])?$_POST["ADJUNTAR_CONSFISCAL_INFORMACION_1"]:"";
$ADJUNTAR_OPINION_INFORMACION_1 = isset($_POST["ADJUNTAR_OPINION_INFORMACION_1"])?$_POST["ADJUNTAR_OPINION_INFORMACION_1"]:"";
$ADJUNTAR_REFISCAL_INFORMACION_1 = isset($_POST["ADJUNTAR_REFISCAL_INFORMACION_1"])?$_POST["ADJUNTAR_REFISCAL_INFORMACION_1"]:"";
$ADJUNTAR_CDOMICI_INFORMACION_1 = isset($_POST["ADJUNTAR_CDOMICI_INFORMACION_1"])?$_POST["ADJUNTAR_CDOMICI_INFORMACION_1"]:"";
$ADJUNTAR_ESTCUENTA_INFORMACION_1 = isset($_POST["ADJUNTAR_ESTCUENTA_INFORMACION_1"])?$_POST["ADJUNTAR_ESTCUENTA_INFORMACION_1"]:"";
$ADJUNTAR_ACTA_INFORMACION_1 = isset($_POST["ADJUNTAR_ACTA_INFORMACION_1"])?$_POST["ADJUNTAR_ACTA_INFORMACION_1"]:"";
$ADJUNTAR_PNOTARIAL_INFORMACION_1 = isset($_POST["ADJUNTAR_PNOTARIAL_INFORMACION_1"])?$_POST["ADJUNTAR_PNOTARIAL_INFORMACION_1"]:"";
$ADJUNTAR_LEGAL_INFORMACION_1 = isset($_POST["ADJUNTAR_LEGAL_INFORMACION_1"])?$_POST["ADJUNTAR_LEGAL_INFORMACION_1"]:"";
$ADJUNTAR_SEGURO_INFORMACION_1 = isset($_POST["ADJUNTAR_SEGURO_INFORMACION_1"])?$_POST["ADJUNTAR_SEGURO_INFORMACION_1"]:"";


	
$variables = '';
$cadenacompleta ='';
if($ADJUNTAR_LOGO_INFORMACION_1 =='1'){
	$ADJUNTAR_LOGO_INFORMACION1 = 'ADJUNTAR_LOGO_INFORMACION, ';
	$ADJUNTAR_LOGO_INFORMACION1t = 'LOGOTIPO, ';
}
if($ADJUNTAR_FOTOS_INFORMACION_1 =='1'){
	$ADJUNTAR_FOTOS_INFORMACION1 = 'ADJUNTAR_FOTOS_INFORMACION, ';
	$ADJUNTAR_FOTOS_INFORMACION1t = 'GALERIA DE FOTOS DE PRODUCTOS O SERVICIOS, ';
}
if($ADJUNTAR_PRESENTACION_INFORMACION_1 =='1'){
	$ADJUNTAR_PRESENTACION_INFORMACION1 = 'ADJUNTAR_PRESENTACION_INFORMACION, ';
	$ADJUNTAR_PRESENTACION_INFORMACION1t = 'PRESENTACIÓN, ';
}

if($ADJUNTAR_LIGA_INFORMACION_1 =='1'){
	$ADJUNTAR_LIGA_INFORMACION1 = 'ADJUNTAR_LIGA_INFORMACION, ';
	$ADJUNTAR_LIGA_INFORMACION1t  = 'LIGA DE FOTOS, VIDEOS Y/O PRESENTACIÓN, ';
}	


if($ADJUNTAR_CONTRATO_INFORMACION_1 =='1'){
	$ADJUNTAR_CONTRATO_INFORMACION1 = 'ADJUNTAR_CONTRATO_INFORMACION, ';
	$ADJUNTAR_CONTRATO_INFORMACION1t = 'CONTRATO PARA LLENADO DE CLIENTES, ';
} 



if($ADJUNTAR_CONTPROV_INFORMACION_1 =='1'){
	$ADJUNTAR_CONTPROV_INFORMACION1 = 'ADJUNTAR_CONTPROV_INFORMACION, ';
	$ADJUNTAR_CONTPROV_INFORMACION1t = 'CONTRATO PARA LLENADO DE PROVEEDORES, ';
}
if($ADJUNTAR_CONVENIOS_INFORMACION_1 =='1'){
	$ADJUNTAR_CONVENIOS_INFORMACION1 = 'ADJUNTAR_CONVENIOS_INFORMACION, ';
	$ADJUNTAR_CONVENIOS_INFORMACION1t = 'CONVENIOS, ';
}
if($ADJUNTAR_CONSFISCAL_INFORMACION_1 =='1'){
	$ADJUNTAR_CONSFISCAL_INFORMACION1 = 'ADJUNTAR_CONSFISCAL_INFORMACION, ';
	$ADJUNTAR_CONSFISCAL_INFORMACION1t = 'CONSTANCIA DE SITUACIÓN FISCAL, ';
}
if($ADJUNTAR_OPINION_INFORMACION_1  =='1'){
	$ADJUNTAR_OPINION_INFORMACION1 = 'ADJUNTAR_OPINION_INFORMACION, ';
	$ADJUNTAR_OPINION_INFORMACION1t = 'OPINIÓN DE CUMPLIMIENTO, ';
}

if( $ADJUNTAR_REFISCAL_INFORMACION_1  =='1'){
	$ADJUNTAR_REFISCAL_INFORMACION1 = 'ADJUNTAR_REFISCAL_INFORMACION, ';
	$ADJUNTAR_REFISCAL_INFORMACION1t = 'RÉGIMEN FISCAL, ';
}
if( $ADJUNTAR_CDOMICI_INFORMACION_1  =='1'){
	$ADJUNTAR_CDOMICI_INFORMACION1 = 'ADJUNTAR_CDOMICI_INFORMACION, ';
	$ADJUNTAR_CDOMICI_INFORMACION1t = 'COMPROBANTE DE DOMICILIO, ';
}
if(  $ADJUNTAR_ESTCUENTA_INFORMACION1  =='1'){
	$ADJUNTAR_ESTCUENTA_INFORMACION1 = 'ADJUNTAR_ESTCUENTA_INFORMACION, ';
	$ADJUNTAR_ESTCUENTA_INFORMACION1t = 'ESTADO DE CUENTA BANCARIO, ';
}

if(  $ADJUNTAR_ACTA_INFORMACION_1  =='1'){
	$ADJUNTAR_ACTA_INFORMACION1 = 'ADJUNTAR_ACTA_INFORMACION, ';
	$ADJUNTAR_ACTA_INFORMACION1t = 'ACTA CONSTITUTIVA ( PERSONA MORAL), ';
}
if( $ADJUNTAR_PNOTARIAL_INFORMACION_1  =='1'){
	$ADJUNTAR_PNOTARIAL_INFORMACION1 = 'ADJUNTAR_PNOTARIAL_INFORMACION, ';
	$ADJUNTAR_PNOTARIAL_INFORMACION1t = 'PODER NOTARIAL DEL REPRESENTANTE LEGAL, ';
}
if( $ADJUNTAR_LEGAL_INFORMACION_1  =='1'){
	$ADJUNTAR_LEGAL_INFORMACION1 = 'ADJUNTAR_LEGAL_INFORMACION, ';
	$ADJUNTAR_LEGAL_INFORMACION1t = 'IDENTIFICACIÓN OFICIAL DEL REPRESENTANTE LEGAL, ';
}
if( $ADJUNTAR_SEGURO_INFORMACION_1  =='1'){
	$ADJUNTAR_SEGURO_INFORMACION1 = 'ADJUNTAR_SEGURO_INFORMACION, ';
	$ADJUNTAR_SEGURO_INFORMACION1t = 'IDENTIFICACIÓN OFICIAL DEL REPRESENTANTE LEGAL, ';
}

$variablesTitulos = $ADJUNTAR_LOGO_INFORMACION1t 
.''. $ADJUNTAR_FOTOS_INFORMACION1t
.''.  $ADJUNTAR_PRESENTACION_INFORMACION1t
.''.  $ADJUNTAR_LIGA_INFORMACION1t 
.''.  $ADJUNTAR_CONTRATO_INFORMACION1t 
.''.  $ADJUNTAR_CONTPROV_INFORMACION1t
.''.  $ADJUNTAR_CONVENIOS_INFORMACION1t
.''.  $ADJUNTAR_CONSFISCAL_INFORMACION1t
.''.  $ADJUNTAR_OPINION_INFORMACION1t 
.''.  $ADJUNTAR_REFISCAL_INFORMACION1t 
.''. $ADJUNTAR_CDOMICI_INFORMACION1t 
.''.  $ADJUNTAR_ESTCUENTA_INFORMACION1t 
.''.  $ADJUNTAR_ACTA_INFORMACION1t 
.''.  $ADJUNTAR_PNOTARIAL_INFORMACION1t
.''.  $ADJUNTAR_LEGAL_INFORMACION1t 
.''.  $ADJUNTAR_SEGURO_INFORMACION1t ;
 $variablesTitulos1 =substr($variablesTitulos, 0, -2);

$variables = $ADJUNTAR_LOGO_INFORMACION1 
.''. $ADJUNTAR_FOTOS_INFORMACION1
.''.  $ADJUNTAR_PRESENTACION_INFORMACION1
.''.  $ADJUNTAR_LIGA_INFORMACION1 
.''. $ADJUNTAR_CONTRATO_INFORMACION1 
.''.  $ADJUNTAR_CONTPROV_INFORMACION1 
.''.  $ADJUNTAR_CONVENIOS_INFORMACION1
.''.  $ADJUNTAR_CONSFISCAL_INFORMACION1
.''.  $ADJUNTAR_OPINION_INFORMACION1 
.''.  $ADJUNTAR_REFISCAL_INFORMACION1 
.''. $ADJUNTAR_CDOMICI_INFORMACION1 
.''.  $ADJUNTAR_ESTCUENTA_INFORMACION1 
.''.  $ADJUNTAR_ACTA_INFORMACION1 
.''.  $ADJUNTAR_PNOTARIAL_INFORMACION1
.''.  $ADJUNTAR_LEGAL_INFORMACION1
.''.  $ADJUNTAR_SEGURO_INFORMACION1 ;
// trim($variables, ',');

 $cadenacompleta =substr($variables, 0, -2);

$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($infofiscaladj_ENVIAR_IMAIL2=>$NOMBRE_1);


if(strlen($variables)>2){
$Subject = 'DATOS SOLICITADOS';
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');

$MANDA_INFORMACION = $conexion->MANDA_INFORMACION($cadenacompleta,
$variablesTitulos1,
'03docs_info_fiscal', " where idRelacion = '".$_SESSION['idlc']."' ");

$html = $conexion->html2('DATOS DE INFORMACIÓN FISCAL',$MANDA_INFORMACION );


$adjuntos = $conexion->ADJUNTA_IMAGENES_EMAIL($cadenacompleta,'03docs_info_fiscal', " where idRelacion = '".$_SESSION['idlc']."' ".$query2 );
	
	echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);

}else{
	echo "SELECCIONA UNA CASILLA PARA ENVIAR EMAIL";
}

}


elseif($borradocsinfofiscal=='borradocsinfofiscal'){
$borra_id_docsinfofiscal = isset($_POST["borra_id_docsinfofiscal"])?$_POST["borra_id_docsinfofiscal"]:""; 	
	echo $conexion->borra_docs_info_fiscal_2($borra_id_docsinfofiscal);
}
elseif($hDatosCorpDOCUCLASIF=='hDatosCorpDOCUCLASIF' or $ENVIARclasificados2=='ENVIARclasificados2'){
if( $_FILES["INFORMACION_DOCUMEBTO_CLASIFICADO"] == true){
$INFORMACION_DOCUMEBTO_CLASIFICADO = $conexion->solocargar("INFORMACION_DOCUMEBTO_CLASIFICADO");
}if($INFORMACION_DOCUMEBTO_CLASIFICADO=='2' or $INFORMACION_DOCUMEBTO_CLASIFICADO=='' or $INFORMACION_DOCUMEBTO_CLASIFICADO=='1'){
}else{
 $INFORMACION_DOCUMEBTO_CLASIFICADO1 = $INFORMACION_DOCUMEBTO_CLASIFICADO;
}
$NOMBRE_DOCUMENTO_CALSIF = isset($_POST["NOMBRE_DOCUMENTO_CALSIF"])?$_POST["NOMBRE_DOCUMENTO_CALSIF"]:"";
$OBSERVACIONES_DOCUMENTO_CLASI = isset($_POST["OBSERVACIONES_DOCUMENTO_CLASI"])?$_POST["OBSERVACIONES_DOCUMENTO_CLASI"]:"";
$FECHA_ULTIMA_DOCUMENTO = isset($_POST["FECHA_ULTIMA_DOCUMENTO"])?$_POST["FECHA_ULTIMA_DOCUMENTO"]:"";
$hDatosCorpDOCUCLASIF = isset($_POST["hDatosCorpDOCUCLASIF"])?$_POST["hDatosCorpDOCUCLASIF"]:"";
$docuclasif_ENVIAR_IMAIL = isset($_POST["docuclasif_ENVIAR_IMAIL"])?$_POST["docuclasif_ENVIAR_IMAIL"]:""; 	
$IPDATOSdoctoClas = isset($_POST["IPDATOSdoctoClas"])?$_POST["IPDATOSdoctoClas"]:"";

	//INFORMACION_DOCUMEBTO_CLASIFICADO IPDATOSdoctoClas
	 echo $conexion->guardardatosclasificados ($INFORMACION_DOCUMEBTO_CLASIFICADO1, $NOMBRE_DOCUMENTO_CALSIF , $OBSERVACIONES_DOCUMENTO_CLASI , $FECHA_ULTIMA_DOCUMENTO , $hDatosCorpDOCUCLASIF , $docuclasif_ENVIAR_IMAIL,$IPDATOSdoctoClas,$ENVIARclasificados2);
	
	
	
	
//include_once (__ROOT1__."/includes/crea_funciones.php");
}
/*PARA ENVIAR EMAIL*/
elseif($docuclasif_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($docuclasif_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['documentosclasi'])?$_POST['documentosclasi']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}                                                                   
/*nuevo*/                           



$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('NOMBRE_DOCUMENTO_CALSIF,OBSERVACIONES_DOCUMENTO_CLASI,FECHA_ULTIMA_DOCUMENTO',

'NOMBRE DEL DOCUMENTO,OBSERVACIONES,FECHA DE ÚLTIMA CARGA', '03documentosclasificados',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );



$variables = 'INFORMACION_DOCUMEBTO_CLASIFICADO, ';
// trim($variables, ',');

 $cadenacompleta =substr($variables, 0, -2);
 
$adjuntos = $conexion->ADJUNTA_IMAGENES_EMAIL($cadenacompleta,'03documentosclasificados', " where idRelacion = '".$_SESSION['idlc']."' ".$query2 );




$html = $conexion->html2('DATOS DE ADJUNTAR INFORMACIÓN Y DOCUMENTOS CLASIFICADOS',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}

elseif($borradocuclasificados=="borradocuclasificados"){
$borra_id_docuclasificados = isset($_POST["borra_id_docuclasificados"])?$_POST["borra_id_docuclasificados"]:""; 	
	echo $conexion->borra_docuclasificados_2($borra_id_docuclasificados);
}
elseif($hDatosCordatoslegales=='hDatosCordatoslegales'){
	
	
$INFORMACION_RFC = isset($_POST["INFORMACION_RFC"])?$_POST["INFORMACION_RFC"]:"";
$OBSERVACIONES_RFC = isset($_POST["OBSERVACIONES_RFC"])?$_POST["OBSERVACIONES_RFC"]:"";
$FECHA_ULTIMA_CARGA_RFC = isset($_POST["FECHA_ULTIMA_CARGA_RFC"])?$_POST["FECHA_ULTIMA_CARGA_RFC"]:"";
$EPC_METODO_DE_PAGO = isset($_POST["EPC_METODO_DE_PAGO"])?$_POST["EPC_METODO_DE_PAGO"]:"";
$EPC_METODO_DE_PAGO_OBSERVACIONES = isset($_POST["EPC_METODO_DE_PAGO_OBSERVACIONES"])?$_POST["EPC_METODO_DE_PAGO_OBSERVACIONES"]:"";
$EPC_METODO_DE_PAGO_FECHA_ULTIMA = isset($_POST["EPC_METODO_DE_PAGO_FECHA_ULTIMA"])?$_POST["EPC_METODO_DE_PAGO_FECHA_ULTIMA"]:"";
$EPC_FORMADE_PAGO = isset($_POST["EPC_FORMADE_PAGO"])?$_POST["EPC_FORMADE_PAGO"]:"";
$EPC_FORMADE_PAGO_OBSERVACIONES = isset($_POST["EPC_FORMADE_PAGO_OBSERVACIONES"])?$_POST["EPC_FORMADE_PAGO_OBSERVACIONES"]:"";
$EPC_FORMADE_PAGO_FECHA_ULTIMA = isset($_POST["EPC_FORMADE_PAGO_FECHA_ULTIMA"])?$_POST["EPC_FORMADE_PAGO_FECHA_ULTIMA"]:"";
$EPC_USO_CFDI = isset($_POST["EPC_USO_CFDI"])?$_POST["EPC_USO_CFDI"]:"";
$EPC_USO_CFDI_OBSERVACIONES = isset($_POST["EPC_USO_CFDI_OBSERVACIONES"])?$_POST["EPC_USO_CFDI_OBSERVACIONES"]:"";
$EPC_USO_CFDI_FECHA_ULTIMA = isset($_POST["EPC_USO_CFDI_FECHA_ULTIMA"])?$_POST["EPC_USO_CFDI_FECHA_ULTIMA"]:"";
$CONDICIONES_PAGO_INFORMACION = isset($_POST["CONDICIONES_PAGO_INFORMACION"])?$_POST["CONDICIONES_PAGO_INFORMACION"]:"";
$CONDICIONES_PAGO_OBSERVAION = isset($_POST["CONDICIONES_PAGO_OBSERVAION"])?$_POST["CONDICIONES_PAGO_OBSERVAION"]:"";
$CONDICIONES_PAGO_FECHA_ULTIMA = isset($_POST["CONDICIONES_PAGO_FECHA_ULTIMA"])?$_POST["CONDICIONES_PAGO_FECHA_ULTIMA"]:"";
$LIMITE_CREDITO_INFORMACION = isset($_POST["LIMITE_CREDITO_INFORMACION"])?$_POST["LIMITE_CREDITO_INFORMACION"]:"";
$LIMITE_CREDITO_OBSERVACIONES = isset($_POST["LIMITE_CREDITO_OBSERVACIONES"])?$_POST["LIMITE_CREDITO_OBSERVACIONES"]:"";
$LIMITE_CREDITO_FECHA_ULTIMA = isset($_POST["LIMITE_CREDITO_FECHA_ULTIMA"])?$_POST["LIMITE_CREDITO_FECHA_ULTIMA"]:"";
$hDatosCordatoslegales = isset($_POST["hDatosCordatoslegales"])?$_POST["hDatosCordatoslegales"]:"";
$legales_ENVIAR_IMAIL = isset($_POST["legales_ENVIAR_IMAIL"])?$_POST["legales_ENVIAR_IMAIL"]:""; 	
	
	
	
		 echo $conexion->guardardatoslegales  ($INFORMACION_RFC , $OBSERVACIONES_RFC , $FECHA_ULTIMA_CARGA_RFC , $EPC_METODO_DE_PAGO , $EPC_METODO_DE_PAGO_OBSERVACIONES , $EPC_METODO_DE_PAGO_FECHA_ULTIMA , $EPC_FORMADE_PAGO , $EPC_FORMADE_PAGO_OBSERVACIONES , $EPC_FORMADE_PAGO_FECHA_ULTIMA , $EPC_USO_CFDI , $EPC_USO_CFDI_OBSERVACIONES , $EPC_USO_CFDI_FECHA_ULTIMA , $CONDICIONES_PAGO_INFORMACION , $CONDICIONES_PAGO_OBSERVAION , $CONDICIONES_PAGO_FECHA_ULTIMA , $LIMITE_CREDITO_INFORMACION , $LIMITE_CREDITO_OBSERVACIONES , $LIMITE_CREDITO_FECHA_ULTIMA , $hDatosCordatoslegales , $legales_ENVIAR_IMAIL);
	
	
	
	
	
	
	
	
//include_once (__ROOT1__."/includes/crea_funciones.php");
}
/*PARA ENVIAR EMAIL*/
elseif($legales_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($legales_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('INFORMACION_RFC,EPC_METODO_DE_PAGO,EPC_FORMADE_PAGO,EPC_USO_CFDI,CONDICIONES_PAGO_INFORMACION,LIMITE_CREDITO_INFORMACION,OBSERVACIONES_RFC',

'RFC,METODO DE PAGO,FORMA DE PAGO,USO DE CFDI,CONDICIONES DE PAGO,LIMITE DE CREDITO,OBSERVACIONES',

false,
'03informacionlegal', " where idRelacion = '".$_SESSION['idlc']."' " );
$html = $conexion->html2('DATOS LEGALES DE LA EMPRESA',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}





elseif($hDatosbancarios=='hDatosbancarios' or $ENVIARDATOSBANCARIOS2=='ENVIARDATOSBANCARIOS2'){
	
	if( $_FILES["INSTITUCION_OBSERVACIONES"] == true){
 $INSTITUCION_OBSERVACIONES = $conexion->solocargar("INSTITUCION_OBSERVACIONES");
}if($INSTITUCION_OBSERVACIONES=='2' or $INSTITUCION_OBSERVACIONES=='' or $INSTITUCION_OBSERVACIONES=='1'){
}else{
 $INSTITUCION_OBSERVACIONES1 = $INSTITUCION_OBSERVACIONES;
}	
	
$EPC_TIPO_DE_MONEDA = isset($_POST["EPC_TIPO_DE_MONEDA"])?$_POST["EPC_TIPO_DE_MONEDA"]:"";
$EPC_TIPO_DE_MONEDA_OBSERVACIONES = isset($_POST["EPC_TIPO_DE_MONEDA_OBSERVACIONES"])?$_POST["EPC_TIPO_DE_MONEDA_OBSERVACIONES"]:"";
$EPC_TIPO_DE_MONEDA_FECHA_ULTIMA = isset($_POST["EPC_TIPO_DE_MONEDA_FECHA_ULTIMA"])?$_POST["EPC_TIPO_DE_MONEDA_FECHA_ULTIMA"]:"";
$INSTITUCION_INFORMACION = isset($_POST["INSTITUCION_INFORMACION"])?$_POST["INSTITUCION_INFORMACION"]:"";

$INSTITUCION_FECHA_ULTIMA = isset($_POST["INSTITUCION_FECHA_ULTIMA"])?$_POST["INSTITUCION_FECHA_ULTIMA"]:"";
$NUMEROCUENTA_INFORMACION = isset($_POST["NUMEROCUENTA_INFORMACION"])?$_POST["NUMEROCUENTA_INFORMACION"]:"";
$NUMEROCUENTA_OBSERVACIONES = isset($_POST["NUMEROCUENTA_OBSERVACIONES"])?$_POST["NUMEROCUENTA_OBSERVACIONES"]:"";
$NUMEROCUENTA_FECHA_ULTIMA = isset($_POST["NUMEROCUENTA_FECHA_ULTIMA"])?$_POST["NUMEROCUENTA_FECHA_ULTIMA"]:"";
$CLABE_INFORMACION = isset($_POST["CLABE_INFORMACION"])?$_POST["CLABE_INFORMACION"]:"";
$CLABE_OBSERVACIONES = isset($_POST["CLABE_OBSERVACIONES"])?$_POST["CLABE_OBSERVACIONES"]:"";
$CLABE_FECHA_ULTIMA = isset($_POST["CLABE_FECHA_ULTIMA"])?$_POST["CLABE_FECHA_ULTIMA"]:"";
$IBAN_INFORMACION = isset($_POST["IBAN_INFORMACION"])?$_POST["IBAN_INFORMACION"]:"";
$IBAN_OBSERVACIONES = isset($_POST["IBAN_OBSERVACIONES"])?$_POST["IBAN_OBSERVACIONES"]:"";
$IBAN_FECHA_ULTIMA = isset($_POST["IBAN_FECHA_ULTIMA"])?$_POST["IBAN_FECHA_ULTIMA"]:"";
$SWIFT_INFORMACION = isset($_POST["SWIFT_INFORMACION"])?$_POST["SWIFT_INFORMACION"]:"";
$SWIFT_OBSERVACIONES = isset($_POST["SWIFT_OBSERVACIONES"])?$_POST["SWIFT_OBSERVACIONES"]:"";
$SWIFT_FECHA_ULTIMA = isset($_POST["SWIFT_FECHA_ULTIMA"])?$_POST["SWIFT_FECHA_ULTIMA"]:"";
$SUCURSAL_INFORMACION = isset($_POST["SUCURSAL_INFORMACION"])?$_POST["SUCURSAL_INFORMACION"]:"";
$SUCURSAL_OBSERVACIONES = isset($_POST["SUCURSAL_OBSERVACIONES"])?$_POST["SUCURSAL_OBSERVACIONES"]:"";
$SUCURSAL_FECHA_ULTIMA = isset($_POST["SUCURSAL_FECHA_ULTIMA"])?$_POST["SUCURSAL_FECHA_ULTIMA"]:"";
$hDatosbancarios = isset($_POST["hDatosbancarios"])?$_POST["hDatosbancarios"]:"";
$bancarios_ENVIAR_IMAIL = isset($_POST["bancarios_ENVIAR_IMAIL"])?$_POST["bancarios_ENVIAR_IMAIL"]:""; 
$IPDATOSBANCARIOS = isset($_POST["IPDATOSBANCARIOS"])?$_POST["IPDATOSBANCARIOS"]:""; 
	
//hDatosbancarios $IPDATOSBANCARIOS, $ENVIARDATOSBANCARIOS2

	
		 echo $conexion->guardardatosbancarios ($EPC_TIPO_DE_MONEDA , $EPC_TIPO_DE_MONEDA_OBSERVACIONES , $EPC_TIPO_DE_MONEDA_FECHA_ULTIMA , $INSTITUCION_INFORMACION , $INSTITUCION_OBSERVACIONES1 , $INSTITUCION_FECHA_ULTIMA , $NUMEROCUENTA_INFORMACION , $NUMEROCUENTA_OBSERVACIONES , $NUMEROCUENTA_FECHA_ULTIMA , $CLABE_INFORMACION , $CLABE_OBSERVACIONES , $CLABE_FECHA_ULTIMA , $IBAN_INFORMACION , $IBAN_OBSERVACIONES , $IBAN_FECHA_ULTIMA , $SWIFT_INFORMACION , $SWIFT_OBSERVACIONES , $SWIFT_FECHA_ULTIMA , $SUCURSAL_INFORMACION , $SUCURSAL_OBSERVACIONES , $SUCURSAL_FECHA_ULTIMA , $hDatosbancarios , $bancarios_ENVIAR_IMAIL, $IPDATOSBANCARIOS, $ENVIARDATOSBANCARIOS2);
	
	
//include_once (__ROOT1__."/includes/crea_funciones.php");
}
/*PARA ENVIAR EMAIL*/

elseif($bancarios_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($bancarios_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['bancadatos'])?$_POST['bancadatos']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}
/*nuevo*/
$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('EPC_TIPO_DE_MONEDA,INSTITUCION_INFORMACION,NUMEROCUENTA_INFORMACION,CLABE_INFORMACION,IBAN_INFORMACION,SWIFT_INFORMACION,SUCURSAL_INFORMACION,INSTITUCION_OBSERVACIONES',
                                                   

'TIPO DE MONEDA,INSTITUCION FINANCIERA,NUMERO DE CUENTA,CLABE,IBAN,SWIFT,SUCURSAL,ESTADO DE CUENTA', '03datosbancarios',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );
//INSTITUCION_OBSERVACIONES

/*empieza*/
$variables = 'INSTITUCION_OBSERVACIONES, ';
// trim($variables, ',');

 $cadenacompleta =substr($variables, 0, -2);
 
$adjuntos = $conexion->ADJUNTA_IMAGENES_EMAIL($cadenacompleta,'03datosbancarios', " where idRelacion = '".$_SESSION['idlc']."' ".$query2 );

/**/


$html = $conexion->html2('DATOS BANCARIOS ',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}

elseif($borraDatosBan == 'borraDatosBan'){
$borra_id_DatosBan = isset($_POST["borra_id_DatosBan"])?$_POST["borra_id_DatosBan"]:"";	
	
	echo $conexion->borra_datos_bancarios_2($borra_id_DatosBan);
}elseif($borraDATOSCORPFISCAL1 == 'borraDATOSCORPFISCAL1'){
	$borra_id_DATOSCORPFISCAL1 = isset($_POST["borra_id_DATOSCORPFISCAL1"])?$_POST["borra_id_DATOSCORPFISCAL1"]:"";	
	
	echo $conexion->borra_DATOSCORPFISCAL_2($borra_id_DATOSCORPFISCAL1);	
}
elseif($hDatosCorREFERENCIAS=='hDatosCorREFERENCIAS' or $ENVIARReferenciasComerciales=='ENVIARReferenciasComerciales'){

$NOMBRE_EMPRESA_INFORMACION = isset($_POST["NOMBRE_EMPRESA_INFORMACION"])?$_POST["NOMBRE_EMPRESA_INFORMACION"]:"";
$NOMBRE_EMPRESA_OBSERVACIONES = isset($_POST["NOMBRE_EMPRESA_OBSERVACIONES"])?$_POST["NOMBRE_EMPRESA_OBSERVACIONES"]:"";
$NOMBRE_EMPRESA_ULTIMA_FECHA = isset($_POST["NOMBRE_EMPRESA_ULTIMA_FECHA"])?$_POST["NOMBRE_EMPRESA_ULTIMA_FECHA"]:"";
$NOMBRE_CONTACTO_INFORMACION = isset($_POST["NOMBRE_CONTACTO_INFORMACION"])?$_POST["NOMBRE_CONTACTO_INFORMACION"]:"";
$NOMBRE_CONTACTO_OBSERVACIONES = isset($_POST["NOMBRE_CONTACTO_OBSERVACIONES"])?$_POST["NOMBRE_CONTACTO_OBSERVACIONES"]:"";
$NOMBRE_CONTACTO_ULTIMA_FECHA = isset($_POST["NOMBRE_CONTACTO_ULTIMA_FECHA"])?$_POST["NOMBRE_CONTACTO_ULTIMA_FECHA"]:"";
$CELULAR_CONTACTO_INFORMACION = isset($_POST["CELULAR_CONTACTO_INFORMACION"])?$_POST["CELULAR_CONTACTO_INFORMACION"]:"";
$CELULAR_CONTACTO_OBSERVACIONES = isset($_POST["CELULAR_CONTACTO_OBSERVACIONES"])?$_POST["CELULAR_CONTACTO_OBSERVACIONES"]:"";
$CELULAR_CONTACTO_ULTIMA_FECHA = isset($_POST["CELULAR_CONTACTO_ULTIMA_FECHA"])?$_POST["CELULAR_CONTACTO_ULTIMA_FECHA"]:"";
$TELEFONO_EMPRESA_INFORMACION = isset($_POST["TELEFONO_EMPRESA_INFORMACION"])?$_POST["TELEFONO_EMPRESA_INFORMACION"]:"";
$TELEFONO_EMPRESA_OBSERVACIONES = isset($_POST["TELEFONO_EMPRESA_OBSERVACIONES"])?$_POST["TELEFONO_EMPRESA_OBSERVACIONES"]:"";
$TELEFONO_EMPRESA_ULTIMA_FECHA = isset($_POST["TELEFONO_EMPRESA_ULTIMA_FECHA"])?$_POST["TELEFONO_EMPRESA_ULTIMA_FECHA"]:"";
$NUMERO_EXTENSION_INFORMACION = isset($_POST["NUMERO_EXTENSION_INFORMACION"])?$_POST["NUMERO_EXTENSION_INFORMACION"]:"";
$NUMERO_EXTENSION_OBSERVACIONES = isset($_POST["NUMERO_EXTENSION_OBSERVACIONES"])?$_POST["NUMERO_EXTENSION_OBSERVACIONES"]:"";
$NUMERO_EXTENSION_ULTIMA_FECHA = isset($_POST["NUMERO_EXTENSION_ULTIMA_FECHA"])?$_POST["NUMERO_EXTENSION_ULTIMA_FECHA"]:"";
$CORREO_EMPRESA_INFORMACION = isset($_POST["CORREO_EMPRESA_INFORMACION"])?$_POST["CORREO_EMPRESA_INFORMACION"]:"";
$CORREO_CONTACTO_OBSERVACIONES = isset($_POST["CORREO_CONTACTO_OBSERVACIONES"])?$_POST["CORREO_CONTACTO_OBSERVACIONES"]:"";
$CORREO_CONTACTO_ULTIMA_FECHA = isset($_POST["CORREO_CONTACTO_ULTIMA_FECHA"])?$_POST["CORREO_CONTACTO_ULTIMA_FECHA"]:"";
$PAGINA_EMPRESA_INFORMACION = isset($_POST["PAGINA_EMPRESA_INFORMACION"])?$_POST["PAGINA_EMPRESA_INFORMACION"]:"";
$PAGINA_CONTACTO_OBSERVACIONES = isset($_POST["PAGINA_CONTACTO_OBSERVACIONES"])?$_POST["PAGINA_CONTACTO_OBSERVACIONES"]:"";
$PAGINA_CONTACTO_ULTIMA_FECHA = isset($_POST["PAGINA_CONTACTO_ULTIMA_FECHA"])?$_POST["PAGINA_CONTACTO_ULTIMA_FECHA"]:"";
$hDatosCorREFERENCIAS = isset($_POST["hDatosCorREFERENCIAS"])?$_POST["hDatosCorREFERENCIAS"]:"";
$referencias_ENVIAR_IMAIL = isset($_POST["referencias_ENVIAR_IMAIL"])?$_POST["referencias_ENVIAR_IMAIL"]:""; 
$IPReferenciasComerciales = isset($_POST["IPReferenciasComerciales"])?$_POST["IPReferenciasComerciales"]:"";	
//hDatosCorREFERENCIAS IPReferenciasComerciales ENVIARReferenciasComerciales guardardatosreferencias
	 echo $conexion->guardardatosreferencias ($NOMBRE_EMPRESA_INFORMACION , $NOMBRE_EMPRESA_OBSERVACIONES , $NOMBRE_EMPRESA_ULTIMA_FECHA , $NOMBRE_CONTACTO_INFORMACION , $NOMBRE_CONTACTO_OBSERVACIONES , $NOMBRE_CONTACTO_ULTIMA_FECHA , $CELULAR_CONTACTO_INFORMACION , $CELULAR_CONTACTO_OBSERVACIONES , $CELULAR_CONTACTO_ULTIMA_FECHA , $TELEFONO_EMPRESA_INFORMACION , $TELEFONO_EMPRESA_OBSERVACIONES , $TELEFONO_EMPRESA_ULTIMA_FECHA , $NUMERO_EXTENSION_INFORMACION , $NUMERO_EXTENSION_OBSERVACIONES , $NUMERO_EXTENSION_ULTIMA_FECHA , $CORREO_EMPRESA_INFORMACION , $CORREO_CONTACTO_OBSERVACIONES , $CORREO_CONTACTO_ULTIMA_FECHA , $PAGINA_EMPRESA_INFORMACION , $PAGINA_CONTACTO_OBSERVACIONES , $PAGINA_CONTACTO_ULTIMA_FECHA , $hDatosCorREFERENCIAS , $referencias_ENVIAR_IMAIL, $IPReferenciasComerciales, $ENVIARReferenciasComerciales);
//include_once (__ROOT1__."/includes/crea_funciones.php");
	 
}	



/*PARA ENVIAR EMAIL*/
elseif($referencias_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($referencias_ENVIAR_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['comereferencias'])?$_POST['comereferencias']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{                                                                
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;
}
/*nuevo*/
$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('NOMBRE_EMPRESA_INFORMACION,NOMBRE_CONTACTO_INFORMACION,CELULAR_CONTACTO_INFORMACION,TELEFONO_EMPRESA_INFORMACION,NUMERO_EXTENSION_INFORMACION,CORREO_EMPRESA_INFORMACION,PAGINA_EMPRESA_INFORMACION,NOMBRE_EMPRESA_OBSERVACIONES',

'NOMBRE DE EMPRESA,NOMBRE DE CONTACTO,CELULAR,TELÉFONO,NÚMERO DE EXTENSIÓN,CORREO DE LA EMPRESA,PÁGINA DE LAEMPRESA,OBSERVACIONES', '03referenciascomerciales',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );




$html = $conexion->html2('DATOS DE REFERENCIAS COMERCIALES ',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}



	
	elseif($borrareferencias=='borrareferencias'){
$borra_id_rencias = isset($_POST["borra_id_rencias"])?$_POST["borra_id_rencias"]:"";	
	
	echo $conexion->borra_datosreferencias_2($borra_id_rencias);	

//include_once (__ROOT1__."/includes/crea_funciones.php");
}//hDatosBODEGASCONTACTOS




/*PARA ENVIAR EMAIL*/
elseif($xxxxxxxxxxxxxxx_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($xxxxxxxxxxxxxxx_IMAIL=>$NOMBRE_1);
$adjuntos = array(''=>'');
$Subject = 'DATOS SOLICITADOS';
$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('BODEGA_INFORMACION,NOMBODE_INFORMACION,CELBODE_INFORMACION,MAILBODE_INFORMACION,NEXBODE_INFORMACION,BODECONT_OBSERVACI0NES',
'BODEGA,NOMBRE DEL CONTACTO,TELÉFONO DIRECTO,EMAIL DE CONTACTO,NÚMERO DE EXTENSIÓN,OBSERVACI0NES,',


false,
'03xxxxxxxxxxxxxxx', " where idRelacion = '".$_SESSION['idlc']."' " );
$html = $conexion->html2('DATOS DE xxxxxxxxxxxxxxx',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}


elseif($borraDATOSCONTACTOSBODE=='borraDATOSCONTACTOSBODE'){
$borra_id_DATOSCONTACTOSBODE = isset($_POST["borra_id_DATOSCONTACTOSBODE"])?$_POST["borra_id_DATOSCONTACTOSBODE"]:"";	
	//borraDATOSCONTACTOSBODE
	echo $conexion->borra_DATOSCONTACTOSBODE_2($borra_id_DATOSCONTACTOSBODE);
	//ECHO "SI ENTRA";
}




elseif($hDatosCorRECIBOS=='hDatosCorRECIBOS' or $ENVIARComprobantesFacturas=='ENVIARComprobantesFacturas'){
	//hDatosCorRECIBOS
	
if( $_FILES["INFORMACION_RECIBOS_CLASIFICADO"] == true){
 $INFORMACION_RECIBOS_CLASIFICADO = $conexion->solocargar("INFORMACION_RECIBOS_CLASIFICADO");
}if($INFORMACION_RECIBOS_CLASIFICADO=='2' or $INFORMACION_RECIBOS_CLASIFICADO=='' or $INFORMACION_RECIBOS_CLASIFICADO=='1'){
}else{
 $INFORMACION_RECIBOS_CLASIFICADO1 = $INFORMACION_RECIBOS_CLASIFICADO;
}	
	
	
$NOMBRE_RECIBOS_CALSIF = isset($_POST["NOMBRE_RECIBOS_CALSIF"])?$_POST["NOMBRE_RECIBOS_CALSIF"]:"";
$OBSERVACIONES_RECIBOS_CLASI = isset($_POST["OBSERVACIONES_RECIBOS_CLASI"])?$_POST["OBSERVACIONES_RECIBOS_CLASI"]:"";
$FECHA_ULTIMA_RECIBOS = isset($_POST["FECHA_ULTIMA_RECIBOS"])?$_POST["FECHA_ULTIMA_RECIBOS"]:"";
$hDatosCorRECIBOS = isset($_POST["hDatosCorRECIBOS"])?$_POST["hDatosCorRECIBOS"]:"";
$RECIBOS_ENVIAR_IMAIL = isset($_POST["RECIBOS_ENVIAR_IMAIL"])?$_POST["RECIBOS_ENVIAR_IMAIL"]:""; 
$IPComprobantesFacturas = isset($_POST["IPComprobantesFacturas"])?$_POST["IPComprobantesFacturas"]:""; 

	 echo $conexion->guardardatosRECIBOS ($INFORMACION_RECIBOS_CLASIFICADO1,$NOMBRE_RECIBOS_CALSIF , $OBSERVACIONES_RECIBOS_CLASI , $FECHA_ULTIMA_RECIBOS , $hDatosCorRECIBOS , $RECIBOS_ENVIAR_IMAIL, $IPComprobantesFacturas,$ENVIARComprobantesFacturas  );

	
	//include_once (__ROOT1__."/includes/crea_funciones.php");
}
/*PARA ENVIAR EMAIL*/

elseif($RECIBOScf_ENVIAR_IMAIL ==true){
$conexion2 = new herramientas();
$NOMBRE_1 = 'Peticion';
$EMAILnombre = array($RECIBOScf_ENVIAR_IMAIL=>$NOMBRE_1);
//$adjuntos = array('INFORMACION_RECIBOS_CLASIFICADO'=>'INFORMACION_RECIBOS_CLASIFICADO');

$Subject = 'DATOS SOLICITADOS';
/*nuevo*/
$array = isset($_POST['recicomprofactu'])?$_POST['recicomprofactu']:'';
if($array != ''){
$loopcuenta = count($array) - 1;$loopcuenta2 = count($array) - 2;
$or1='';
for($rrr=0;$rrr<=$loopcuenta;$rrr++){
	if($rrr<=$loopcuenta2){$or1 = ' or ';}else{$or1 = '';}
	$query1 .= ' id= '.$array[$rrr].$or1;
}
$query2 = str_replace('[object Object]','',$query1);
$query2 = "and (".$query2.") ";
}else{
	echo "SELECCIONA UNA CASILLA DEL LISTADO DE ABAJO."; exit;      
}
/*nuevo*/

$MANDA_INFORMACION = $conexion->MANDA_INFORMACION('NOMBRE_RECIBOS_CALSIF,INFORMACION_RECIBOS_CLASIFICADO,OBSERVACIONES_RECIBOS_CLASI,FECHA_ULTIMA_RECIBOS',

'NOMBRE DEL DOCUMENTO,DOCUMENTO,OBSERVACIONES,FECHA DE ULTIMA CARGA', '03reciboscomprobantes',  " where idRelacion = '".$_SESSION['idlc']."' 
".$query2/*nuevo*/ );                  




/*empieza*/


$variables = 'INFORMACION_RECIBOS_CLASIFICADO, ';
// trim($variables, ',');

 $cadenacompleta =substr($variables, 0, -2);
$adjuntos = $conexion->ADJUNTA_IMAGENES_EMAIL($cadenacompleta,'03reciboscomprobantes', " where idRelacion = '".$_SESSION['idlc']."' ".$query2 );


/**/




$html = $conexion->html2('DATOS DE ADJUNTAR RECIBOS, COMPROBANTES O FACTURAS',$MANDA_INFORMACION );
$logo = $conexion->variables_informacionfiscal_logo();
$embebida = array('../includes/archivos/'.$logo => 'ver');
echo $conexion2->email($EMAILnombre, $html, $adjuntos, $embebida, $Subject);
}

elseif($borraRECIBOSCYF=='borraRECIBOSCYF'){
$borra_id_RECIBOSCYF = isset($_POST["borra_id_RECIBOSCYF"])?$_POST["borra_id_RECIBOSCYF"]:"";	
	
	echo $conexion->borra_RECIBOS_2($borra_id_RECIBOSCYF);
}


elseif($listadoEMPRESA == 'listadoEMPRESA' ){
	
$NFE_INFORMACION = isset($_POST["NFE_INFORMACION"])?$_POST["NFE_INFORMACION"]:"";
$NCE_INFORMACION = isset($_POST["NCE_INFORMACION"])?$_POST["NCE_INFORMACION"]:"";
$NCE_OBSERVACIONES = isset($_POST["NCE_OBSERVACIONES"])?$_POST["NCE_OBSERVACIONES"]:"";
$RFC_INFORMACION = isset($_POST["RFC_INFORMACION"])?$_POST["RFC_INFORMACION"]:"";
$listadoEMPRESA = isset($_POST["listadoEMPRESA"])?$_POST["listadoEMPRESA"]:"";


echo $conexion->guardar_listado($NFE_INFORMACION , $NCE_INFORMACION , $NCE_OBSERVACIONES , $RFC_INFORMACION , $listadoEMPRESA );



}
else{
	/*print_R($_POST);
	echo "no";*/
}



if(( $_FILES["ADJUNTAR_LOGO_INFORMACION"] == true or $_FILES["ADJUNTAR_FOTOS_INFORMACION"] == true or $_FILES["ADJUNTAR_PRESENTACION_INFORMACION"] == true or $_FILES["ADJUNTAR_LIGA_INFORMACION"] == true or $_FILES["ADJUNTAR_CONTRATO_INFORMACION"] == true or $_FILES["ADJUNTAR_CONTPROV_INFORMACION"] == true or $_FILES["ADJUNTAR_CONVENIOS_INFORMACION"] == true or $_FILES["ADJUNTAR_CONSFISCAL_INFORMACION"] == true or $_FILES["ADJUNTAR_OPINION_INFORMACION"] == true or $_FILES["ADJUNTAR_REFISCAL_INFORMACION"] == true or $_FILES["ADJUNTAR_CDOMICI_INFORMACION"] == true or $_FILES["ADJUNTAR_ESTCUENTA_INFORMACION"] == true or $_FILES["ADJUNTAR_ACTA_INFORMACION"] == true or $_FILES["ADJUNTAR_PNOTARIAL_INFORMACION"] == true or $_FILES["ADJUNTAR_LEGAL_INFORMACION"] == true or $_FILES["ADJUNTAR_SEGURO_INFORMACION"] == true) ){
foreach($_FILES AS $ETQIETA => $VALOR){
	$idlc = $_SESSION['idlc'];
	//echo $conexion->cargar($ETQIETA,'03docs_info_fiscal','3',	$idlc);
	//print_R($_FILES);
	echo $conexion->cargar($ETQIETA,'03docs_info_fiscal','5', $idlc,
	' where idRelacion = "'.$idlc.'" ');
}

}


$IPDATOSdoctoClas = isset($_POST["IPDATOSdoctoClas"])?$_POST["IPDATOSdoctoClas"]:"";
if($IPDATOSdoctoClas == true and ( $_FILES["INFORMACION_DOCUMEBTO_CLASIFICADO"]) ){
foreach($_FILES AS $ETQIETA => $VALOR){
	echo $conexion->cargar($ETQIETA,'03documentosclasificados','3',$IPDATOSdoctoClas);
}	

}

$IPDATOSBANCARIOS = isset($_POST["IPDATOSBANCARIOS"])?$_POST["IPDATOSBANCARIOS"]:"";
if($IPDATOSBANCARIOS == true and ( $_FILES["INSTITUCION_OBSERVACIONES"]) ){
foreach($_FILES AS $ETQIETA => $VALOR){
	echo $conexion->cargar($ETQIETA,'03datosbancarios','3',$IPDATOSBANCARIOS);
}	

}





$IPComprobantesFacturas = isset($_POST["IPComprobantesFacturas"])?$_POST["IPComprobantesFacturas"]:"";
if($IPComprobantesFacturas == true and ( $_FILES["INFORMACION_RECIBOS_CLASIFICADO"]) ){
foreach($_FILES AS $ETQIETA => $VALOR){
	echo $conexion->cargar($ETQIETA,'03reciboscomprobantes','3',$IPComprobantesFacturas);
}	

}

$IPpresentaciones = isset($_POST["IPpresentaciones"])?$_POST["IPpresentaciones"]:"";
if($IPpresentaciones == true and ( $_FILES["PRESENTACION_ARCHIVO"]) ){
foreach($_FILES AS $ETQIETA => $VALOR){
	echo $conexion->cargar($ETQIETA,'03presentacionepc','3',$IPpresentaciones);
}	

}

$IPdocumentosfiscales = isset($_POST["IPdocumentosfiscales"])?$_POST["IPdocumentosfiscales"]:"";
if($IPdocumentosfiscales == true and ( $_FILES["ADJUNTAR_DOCUMENTO_LEGAL"]) ){
foreach($_FILES AS $ETQIETA => $VALOR){
	echo $conexion->cargar($ETQIETA,'03DOCUMENTOSFISCALES','3',$IPdocumentosfiscales);
}	

}


$IPCONTACTO22 = isset($_POST["IPCONTACTO22"])?$_POST["IPCONTACTO22"]:"";
if($IPCONTACTO22 == true and ( $_FILES["TARJETA_PRE"]) ){
foreach($_FILES AS $ETQIETA => $VALOR){
	echo $conexion->cargar($ETQIETA,'03datoscontactosempresa','3',$IPCONTACTO22);
}	

}

$IPDATOSCONTACTOSBODE = isset($_POST["IPDATOSCONTACTOSBODE"])?$_POST["IPDATOSCONTACTOSBODE"]:"";
if($IPDATOSCONTACTOSBODE == true and ( $_FILES["TARJETA_PRE"]) ){
foreach($_FILES AS $ETQIETA => $VALOR){
	echo $conexion->cargar($ETQIETA,'03contactosbodegas','3',$IPDATOSCONTACTOSBODE);
}	

}


?>