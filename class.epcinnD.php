<?php
/*
clase EPC INNOVA
CREADO : 10/mayo/2023
TESTER: FATIMA ARELLANO
PROGRAMER: SANDOR ACTUALIZACION: 1 MAY 2023

*/
	define('__ROOT3__', dirname(dirname(__FILE__)));
	require __ROOT3__."/includes/class.epcinn.php";
	//$conexion = NEW accesoclase();
	class accesoclase extends colaboradores{

















/**//**//**//**//*carga empresa corporativo*//**//**//**//**/




	public function variables_empresascorporativo(){
		$conn = $this->db();
		$variablequery = "select * from 03datosdelaempresa where id = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_empresascorporativo(){
		$conn = $this->db();
		$var1 = 'select id from 03datosdelaempresa  where id =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardarDATOSCORP ($NFE_INFORMACION , $NCE_INFORMACION , $NCE_OBSERVACIONES , $RFC_INFORMACION , $GDE_INFORMACION , $ED_INFORMACION , $CA_INFORMACION , $NE_INFORMACION , $NI_INFORMACION , $NDO_INFORMACION , $COL_INFORMACION , $AL_INFORMACION , $CP_INFORMACION , $CIU_INFORMACION , $ES_INFORMACION , $PA_INFORMACION , $P_UBICACION_MAPA_EPC , $TEL_INFORMACION , $TEL2_INFORMACION , $WHA_INFORMACION , $PAG_INFORMACION , $NAP_INFORMACION , $NFE_OBSERVACIONES , $NFE_FECHA_ULTIMACARGA , $hDatosCorp ,$FISICA_MORAL,$REGIMEN_FISCAL_MTDP,$METODO_DE_PAGO,$FORMADE_PAGO,$USO_CFDI,$DCORP_ENVIAR_IMAIL ){
		
		
		$conn = $this->db();
		$existe = $this->revisar_empresascorporativo();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03datosdelaempresa set  NFE_INFORMACION = '".$NFE_INFORMACION."' , NCE_INFORMACION = '".$NCE_INFORMACION."' , NCE_OBSERVACIONES = '".$NCE_OBSERVACIONES."' , RFC_INFORMACION = '".$RFC_INFORMACION."' , GDE_INFORMACION = '".$GDE_INFORMACION."' , ED_INFORMACION = '".$ED_INFORMACION."' , CA_INFORMACION = '".$CA_INFORMACION."' , NE_INFORMACION = '".$NE_INFORMACION."' , NI_INFORMACION = '".$NI_INFORMACION."' , NDO_INFORMACION = '".$NDO_INFORMACION."' , COL_INFORMACION = '".$COL_INFORMACION."' , AL_INFORMACION = '".$AL_INFORMACION."' , CP_INFORMACION = '".$CP_INFORMACION."' , CIU_INFORMACION = '".$CIU_INFORMACION."' , ES_INFORMACION = '".$ES_INFORMACION."' , PA_INFORMACION = '".$PA_INFORMACION."' , P_UBICACION_MAPA_EPC = '".$P_UBICACION_MAPA_EPC."' , TEL_INFORMACION = '".$TEL_INFORMACION."' , TEL2_INFORMACION = '".$TEL2_INFORMACION."' , WHA_INFORMACION = '".$WHA_INFORMACION."' , PAG_INFORMACION = '".$PAG_INFORMACION."' , NAP_INFORMACION = '".$NAP_INFORMACION."' , NFE_OBSERVACIONES = '".$NFE_OBSERVACIONES."' , NFE_FECHA_ULTIMACARGA = '".$NFE_FECHA_ULTIMACARGA."' , FISICA_MORAL = '".$FISICA_MORAL."' , REGIMEN_FISCAL_MTDP = '".$REGIMEN_FISCAL_MTDP."' , METODO_DE_PAGO = '".$METODO_DE_PAGO."' , FORMADE_PAGO = '".$FORMADE_PAGO."' , USO_CFDI = '".$USO_CFDI."' , hDatosCorp = '".$hDatosCorp."' , DCORP_ENVIAR_IMAIL = '".$DCORP_ENVIAR_IMAIL."' where id = '".$session."' ;  ";

		
		$var2 = "insert into 03datosdelaempresa 
		  ( NFE_INFORMACION, NCE_INFORMACION, NCE_OBSERVACIONES, RFC_INFORMACION, GDE_INFORMACION, ED_INFORMACION, CA_INFORMACION, NE_INFORMACION, NI_INFORMACION, NDO_INFORMACION, COL_INFORMACION, AL_INFORMACION, CP_INFORMACION, CIU_INFORMACION, ES_INFORMACION, PA_INFORMACION, P_UBICACION_MAPA_EPC, TEL_INFORMACION, TEL2_INFORMACION, WHA_INFORMACION, PAG_INFORMACION, NAP_INFORMACION, NFE_OBSERVACIONES, NFE_FECHA_ULTIMACARGA,FISICA_MORAL,REGIMEN_FISCAL_MTDP,METODO_DE_PAGO,FORMADE_PAGO,USO_CFDI, hDatosCorp, DCORP_ENVIAR_IMAIL, idRelacion) values ( '".$NFE_INFORMACION."' , '".$NCE_INFORMACION."' , '".$NCE_OBSERVACIONES."' , '".$RFC_INFORMACION."' , '".$GDE_INFORMACION."' , '".$ED_INFORMACION."' , '".$CA_INFORMACION."' , '".$NE_INFORMACION."' , '".$NI_INFORMACION."' , '".$NDO_INFORMACION."' , '".$COL_INFORMACION."' , '".$AL_INFORMACION."' , '".$CP_INFORMACION."' , '".$CIU_INFORMACION."' , '".$ES_INFORMACION."' , '".$PA_INFORMACION."' , '".$P_UBICACION_MAPA_EPC."' , '".$TEL_INFORMACION."' , '".$TEL2_INFORMACION."' , '".$WHA_INFORMACION."' , '".$PAG_INFORMACION."' , '".$NAP_INFORMACION."' , '".$NFE_OBSERVACIONES."' , '".$NFE_FECHA_ULTIMACARGA."' , '".$FISICA_MORAL."' , '".$REGIMEN_FISCAL_MTDP."' , '".$METODO_DE_PAGO."' , '".$FORMADE_PAGO."' , '".$USO_CFDI."' , '".$hDatosCorp."' , '".$DCORP_ENVIAR_IMAIL."' , '".$session."' );  ";
		
		
			
		if($hDatosCorp == 'hDatosCorp'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}
	}







/**//**//**//**//*carga contactos de las empresas del corporativo//**//**//**//**/










	public function revisar_contactosempresa(){
		$conn = $this->db();
		$var1 = 'select id from 03datoscontactosempresa  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}
//NFE_INFORMACION
	public function guardarDATOSCONTACTOS ($NOC_INFORMACION , $NOC_OBSERVACI0NES , $NOC_FECHA_ULTIMA_CARGA , $NCEL_INFORMACION , $NCEL_OBSERVACI0NES , $NCEL_FECHA_ULTIMA_CARGA , $MAIL_INFORMACION , $MAIL_OBSERVACI0NES , $MAIL_FECHA_ULTIMA_CARGA , $NEX_INFORMACION , $NEX_OBSERVACI0NES , $NEX_FECHA_ULTIMA_CARGA , $NOC2_INFORMACION , $NOC2_OBSERVACI0NES , $NOC2_FECHA_ULTIMA_CARGA , $NCEL2_INFORMACION , $NCEL2_OBSERVACI0NES , $NCEL2_FECHA_ULTIMA_CARGA , $MAIL2_INFORMACION , $MAIL2_OBSERVACI0NES , $MAIL2_FECHA_ULTIMA_CARGA , $NEX2_INFORMACION , $NEX2_OBSERVACI0NES , $NEX2_FECHA_ULTIMA_CARGA , $hDatosCorpCONTACTOS , $DCORCONT_ENVIAR_IMAIL, $IPCONTACTO22, $ENVIARCONTACTO2,$TARJETA_PRE ){
     
		
		
		$conn = $this->db();
		$existe = $this->revisar_contactosempresa();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03datoscontactosempresa set 
	
		NOC_OBSERVACI0NES = '".$NOC_OBSERVACI0NES."' ,
		NOC_FECHA_ULTIMA_CARGA = '".$NOC_FECHA_ULTIMA_CARGA."' ,
		
		NCEL_OBSERVACI0NES = '".$NCEL_OBSERVACI0NES."' , 
		NCEL_FECHA_ULTIMA_CARGA = '".$NCEL_FECHA_ULTIMA_CARGA."' , 
		
		MAIL_OBSERVACI0NES = '".$MAIL_OBSERVACI0NES."' , 
		MAIL_FECHA_ULTIMA_CARGA = '".$MAIL_FECHA_ULTIMA_CARGA."' ,
		
		NEX_OBSERVACI0NES = '".$NEX_OBSERVACI0NES."' , 
		NEX_FECHA_ULTIMA_CARGA = '".$NEX_FECHA_ULTIMA_CARGA."' ,
		hDatosCorpCONTACTOS = '".$hDatosCorpCONTACTOS."' , 
		DCORCONT_ENVIAR_IMAIL = '".$DCORCONT_ENVIAR_IMAIL."' 
		where id = '".$IPCONTACTO22."' ;  ";

		
		$var2 = "insert into 03datoscontactosempresa (NOC_INFORMACION, NOC_OBSERVACI0NES, NOC_FECHA_ULTIMA_CARGA, NCEL_INFORMACION, NCEL_OBSERVACI0NES, NCEL_FECHA_ULTIMA_CARGA, MAIL_INFORMACION, MAIL_OBSERVACI0NES, MAIL_FECHA_ULTIMA_CARGA, NEX_INFORMACION, NEX_OBSERVACI0NES, NEX_FECHA_ULTIMA_CARGA, NOC2_INFORMACION, NOC2_OBSERVACI0NES, NOC2_FECHA_ULTIMA_CARGA, NCEL2_INFORMACION, NCEL2_OBSERVACI0NES, NCEL2_FECHA_ULTIMA_CARGA, MAIL2_INFORMACION, MAIL2_OBSERVACI0NES, MAIL2_FECHA_ULTIMA_CARGA, NEX2_INFORMACION, NEX2_OBSERVACI0NES, NEX2_FECHA_ULTIMA_CARGA, hDatosCorpCONTACTOS, DCORCONT_ENVIAR_IMAIL,TARJETA_PRE, idRelacion) values ( '".$NOC_INFORMACION."' , '".$NOC_OBSERVACI0NES."' , '".$NOC_FECHA_ULTIMA_CARGA."' , '".$NCEL_INFORMACION."' , '".$NCEL_OBSERVACI0NES."' , '".$NCEL_FECHA_ULTIMA_CARGA."' , '".$MAIL_INFORMACION."' , '".$MAIL_OBSERVACI0NES."' , '".$MAIL_FECHA_ULTIMA_CARGA."' , '".$NEX_INFORMACION."' , '".$NEX_OBSERVACI0NES."' , '".$NEX_FECHA_ULTIMA_CARGA."' , '".$NOC2_INFORMACION."' , '".$NOC2_OBSERVACI0NES."' , '".$NOC2_FECHA_ULTIMA_CARGA."' , '".$NCEL2_INFORMACION."' , '".$NCEL2_OBSERVACI0NES."' , '".$NCEL2_FECHA_ULTIMA_CARGA."' , '".$MAIL2_INFORMACION."' , '".$MAIL2_OBSERVACI0NES."' , '".$MAIL2_FECHA_ULTIMA_CARGA."' , '".$NEX2_INFORMACION."' , '".$NEX2_OBSERVACI0NES."' , '".$NEX2_FECHA_ULTIMA_CARGA."' , '".$hDatosCorpCONTACTOS."' , '".$DCORCONT_ENVIAR_IMAIL."' , '".$TARJETA_PRE."' , '".$session."' );  "; 
		
		
			
		if($ENVIARCONTACTO2 == 'ENVIARCONTACTO2'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}



	public function listadoempresascontactos(){
		$conn = $this->db();
		$variablequery = "select * from 03datoscontactosempresa  where idRelacion = '".$_SESSION['idlc']."'  order by id desc ";
		return $arrayquery = mysqli_query($conn,$variablequery);
	}


	public function listadoempresascontactos2($id){
		$conn = $this->db();
		$variablequery = "select * from 03datoscontactosempresa  where id = '".$id."' ";
		return $arrayquery = mysqli_query($conn,$variablequery);
	}



	public function borracontactosempresa($id){
		$conn = $this->db();
		$variablequery = "delete from 03datoscontactosempresa where id = '".$id."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		RETURN 
		
		"<P style='color:green; font-size:18px;'>ELEMENTO BORRADO</P>";
	}









/**//**//**//**//*direccion de bodegas o sucursales de la empresa*//**//**//**//**/




	public function variables_bodegasosucursales(){
		$conn = $this->db();
		$variablequery = "select * from 03direcciondebodegas where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_bodegasosucursales(){
		$conn = $this->db();
		$var1 = 'select id from 03direcciondebodegas where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardardireccionBODEGAS ($BODEGA_INFORMACION , $EDIFICIO_INFORMACION , $CALLE_INFORMACION , $NUEX_INFORMACION , $NUIN_INFORMACION , $NUOFI_INFORMACION , $COLONIA_INFORMACION , $ALC_INFORMACION , $CPB_INFORMACION , $CIUD_INFORMACION , $ESB_INFORMACION , $PAIS_INFORMACION , $B_UBICACION_MAPA_EPC , $TELE_INFORMACION , $TEL2B_INFORMACION , $WHAT_INFORMACION , $WEB_INFORMACION , $APP_INFORMACION , $EDIFICIO_OBSERVACIONES , $EDIFICIO_ULTIMA_CARGA , $hDatosCorpBODEGAS , $dirBODEGAS_ENVIAR_IMAIL,$ENVIARbodegas,$IPbodegas22){
		
		
		$conn = $this->db();
		$existe = $this->revisar_bodegasosucursales();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 =  "update 03direcciondebodegas set  BODEGA_INFORMACION = '".$BODEGA_INFORMACION."' , EDIFICIO_INFORMACION = '".$EDIFICIO_INFORMACION."' , CALLE_INFORMACION = '".$CALLE_INFORMACION."' , NUEX_INFORMACION = '".$NUEX_INFORMACION."' , NUIN_INFORMACION = '".$NUIN_INFORMACION."' , NUOFI_INFORMACION = '".$NUOFI_INFORMACION."' , COLONIA_INFORMACION = '".$COLONIA_INFORMACION."' , ALC_INFORMACION = '".$ALC_INFORMACION."' , CPB_INFORMACION = '".$CPB_INFORMACION."' , CIUD_INFORMACION = '".$CIUD_INFORMACION."' , ESB_INFORMACION = '".$ESB_INFORMACION."' , PAIS_INFORMACION = '".$PAIS_INFORMACION."' , B_UBICACION_MAPA_EPC = '".$B_UBICACION_MAPA_EPC."' , TELE_INFORMACION = '".$TELE_INFORMACION."' , TEL2B_INFORMACION = '".$TEL2B_INFORMACION."' , WHAT_INFORMACION = '".$WHAT_INFORMACION."' , WEB_INFORMACION = '".$WEB_INFORMACION."' , APP_INFORMACION = '".$APP_INFORMACION."' , EDIFICIO_OBSERVACIONES = '".$EDIFICIO_OBSERVACIONES."' , EDIFICIO_ULTIMA_CARGA = '".$EDIFICIO_ULTIMA_CARGA."' , hDatosCorpBODEGAS = '".$hDatosCorpBODEGAS."' , dirBODEGAS_ENVIAR_IMAIL = '".$dirBODEGAS_ENVIAR_IMAIL."' 
		where id = '".$IPbodegas22."' ";
		
		
		
		
		$var2 = "insert into 03direcciondebodegas (BODEGA_INFORMACION, EDIFICIO_INFORMACION, CALLE_INFORMACION, NUEX_INFORMACION, NUIN_INFORMACION, NUOFI_INFORMACION, COLONIA_INFORMACION, ALC_INFORMACION, CPB_INFORMACION, CIUD_INFORMACION, ESB_INFORMACION, PAIS_INFORMACION, B_UBICACION_MAPA_EPC, TELE_INFORMACION, TEL2B_INFORMACION, WHAT_INFORMACION, WEB_INFORMACION, APP_INFORMACION, EDIFICIO_OBSERVACIONES, EDIFICIO_ULTIMA_CARGA, hDatosCorpBODEGAS, dirBODEGAS_ENVIAR_IMAIL, idRelacion) values ( '".$BODEGA_INFORMACION."' , '".$EDIFICIO_INFORMACION."' , '".$CALLE_INFORMACION."' , '".$NUEX_INFORMACION."' , '".$NUIN_INFORMACION."' , '".$NUOFI_INFORMACION."' , '".$COLONIA_INFORMACION."' , '".$ALC_INFORMACION."' , '".$CPB_INFORMACION."' , '".$CIUD_INFORMACION."' , '".$ESB_INFORMACION."' , '".$PAIS_INFORMACION."' , '".$B_UBICACION_MAPA_EPC."' , '".$TELE_INFORMACION."' , '".$TEL2B_INFORMACION."' , '".$WHAT_INFORMACION."' , '".$WEB_INFORMACION."' , '".$APP_INFORMACION."' , '".$EDIFICIO_OBSERVACIONES."' , '".$EDIFICIO_ULTIMA_CARGA."' , '".$hDatosCorpBODEGAS."' , '".$dirBODEGAS_ENVIAR_IMAIL."' , '".$session."' );  ";
		 
		
		
			
		if($ENVIARbodegas == 'ENVIARbodegas'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}


public function listado_direccionBODEGAS1(){ $conn = $this->db(); $variablequery = "select * from 03direcciondebodegas  where idRelacion = '".$_SESSION['idlc']."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function listado_direccionBODEGAS2($id){ $conn = $this->db(); $variablequery = "select * from 03direcciondebodegas where id = '".$id."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function borra_direccionBODEGAS_2($id){ $conn = $this->db(); $variablequery = "delete from 03direcciondebodegas where id = '".$id."' "; $arrayquery = mysqli_query($conn,$variablequery); RETURN "ELEMENTO BORRADO"; }

/**//**//**//**//*productos y serrvicios de la empresa*//**//**//**//**/





	
	public function variables_serviciosproductos(){
		$conn = $this->db();
		$variablequery = "select * from 03serviciosproductos where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_serviciosproductos(){
		$conn = $this->db();
		$var1 = 'select id from 03serviciosproductos where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardarserviciosproducto ($CSERV_INFORMACION , $CSERV_OBSERVACIONES , $CSERV_FECHA_ULTIMA_CARGA , $PAIS_OTORGA_INFORMACION_ , $PAIS_OTORGA_OBSERVACIONES , $PAIS_OTORGA_ULTIMA_CARGA_ , $PRODUCTO_INFORMACION_ , $PRODUCTO_OBSERVACIONES , $PRODUCTO_ULTIMA_CARGA , $hDatosCorpservicios , $SERVICIOS_ENVIAR_IMAIL, $IPPRODSERV2, $ENVIARPRODSERV2){
		
		
		$conn = $this->db();
		$existe = $this->revisar_serviciosproductos();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03serviciosproductos set CSERV_INFORMACION = '".$CSERV_INFORMACION."' , CSERV_OBSERVACIONES = '".$CSERV_OBSERVACIONES."' , CSERV_FECHA_ULTIMA_CARGA = '".$CSERV_FECHA_ULTIMA_CARGA."' , PAIS_OTORGA_INFORMACION_ = '".$PAIS_OTORGA_INFORMACION_."' , PAIS_OTORGA_OBSERVACIONES = '".$PAIS_OTORGA_OBSERVACIONES."' , PAIS_OTORGA_ULTIMA_CARGA_ = '".$PAIS_OTORGA_ULTIMA_CARGA_."' , PRODUCTO_INFORMACION_ = '".$PRODUCTO_INFORMACION_."' , PRODUCTO_OBSERVACIONES = '".$PRODUCTO_OBSERVACIONES."' , PRODUCTO_ULTIMA_CARGA = '".$PRODUCTO_ULTIMA_CARGA."' , hDatosCorpservicios = '".$hDatosCorpservicios."' , SERVICIOS_ENVIAR_IMAIL = '".$SERVICIOS_ENVIAR_IMAIL."' where id = '".$IPPRODSERV2."' ;  ";

		
		$var2 = "insert into 03serviciosproductos (CSERV_INFORMACION, CSERV_OBSERVACIONES, CSERV_FECHA_ULTIMA_CARGA, PAIS_OTORGA_INFORMACION_, PAIS_OTORGA_OBSERVACIONES, PAIS_OTORGA_ULTIMA_CARGA_, PRODUCTO_INFORMACION_, PRODUCTO_OBSERVACIONES, PRODUCTO_ULTIMA_CARGA, hDatosCorpservicios, SERVICIOS_ENVIAR_IMAIL, idRelacion) values ( '".$CSERV_INFORMACION."' , '".$CSERV_OBSERVACIONES."' , '".$CSERV_FECHA_ULTIMA_CARGA."' , '".$PAIS_OTORGA_INFORMACION_."' , '".$PAIS_OTORGA_OBSERVACIONES."' , '".$PAIS_OTORGA_ULTIMA_CARGA_."' , '".$PRODUCTO_INFORMACION_."' , '".$PRODUCTO_OBSERVACIONES."' , '".$PRODUCTO_ULTIMA_CARGA."' , '".$hDatosCorpservicios."' , '".$SERVICIOS_ENVIAR_IMAIL."' , '".$session."' );  ";
		
		
			
		if($ENVIARPRODSERV2 == 'ENVIARPRODSERV2'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}



	public function Listado_producto_servicios(){
		$conn = $this->db();
		$variablequery = "select * from 03serviciosproductos  where idRelacion = '".$_SESSION['idlc']."'  order by id desc";
		return $arrayquery = mysqli_query($conn,$variablequery);
	}




	public function Listado_producto_servicios2($identificador){
		$conn = $this->db();
		$variablequery = "select * from 03serviciosproductos where id= '".$identificador."' ";
		return $arrayquery = mysqli_query($conn,$variablequery);
	}


	public function borra_producto_servicios2($id){
		$conn = $this->db();
		$variablequery = "delete from 03serviciosproductos where id = '".$id."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		RETURN 
		
		"ELEMENTO BORRADO";
	}
/**//**//**//**//*informacion fiscal de las empresas*//**//**//**//**/




	
	public function variables_informacionfiscal(){
		$conn = $this->db();
		$variablequery = "select * from 03informacionfiscal where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_informacionfiscal(){
		$conn = $this->db();
		$var1 = 'select id from 03informacionfiscal where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardarinformacionfiscal ($ADJUNTAR_LOGO_OBSERVACIONES , $ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA , $ADJUNTAR_FOTOS_OBSERVACIONES , $ADJUNTAR_FOTOS_FECHA_ULTIMA_CARGA , $ADJUNTAR_PRESENTACION_OBSERVACIONES , $ADJUNTAR_PRESENTACION_FECHA_ULTIMA_CARGA , $ADJUNTAR_LIGA_OBSERVACIONES , $ADJUNTAR_LIGA_FECHA_ULTIMA_CARGA , $ADJUNTAR_CONTRATO_OBSERVACIONES , $ADJUNTAR_CONTRATO_FECHA_ULTIMA_CARGA , $ADJUNTAR_CONTPROV_OBSERVACIONES , $ADJUNTAR_CONTPROV_FECHA_ULTIMA_CARGA , $ADJUNTAR_CONVENIOS_OBSERVACIONES , $ADJUNTAR_CONVENIOS_FECHA_ULTIMA_CARGA , $ADJUNTAR_CONSFISCAL_OBSERVACIONES , $ADJUNTAR_CONSFISCAL_FECHA_ULTIMA_CARGA , $ADJUNTAR_OPINION_OBSERVACIONES , $ADJUNTAR_OPINION_FECHA_ULTIMA_CARGA , $ADJUNTAR_REFISCAL_OBSERVACIONES , $ADJUNTAR_REFISCAL_FECHA_ULTIMA_CARGA , $ADJUNTAR_CDOMICI_OBSERVACIONES , $ADJUNTAR_CDOMICI_FECHA_ULTIMA_CARGA , $ADJUNTAR_ESTCUENTA_OBSERVACIONES , $ADJUNTAR_ESTCUENTA_FECHA_ULTIMA_CARGA , $ADJUNTAR_ACTA_OBSERVACIONES , $ADJUNTAR_ACTA_FECHA_ULTIMA_CARGA , $ADJUNTAR_PNOTARIAL_OBSERVACIONES , $ADJUNTAR_PNOTARIAL_FECHA_ULTIMA_CARGA , $ADJUNTAR_LEGAL_OBSERVACIONES , $ADJUNTAR_LEGAL_FECHA_ULTIMA_CARGA , $ADJUNTAR_SEGURO_OBSERVACIONES , $ADJUNTAR_SEGURO_FECHA_ULTIMA_CARGA , $VARIOS_INFORMACION_FISCAL , $ADJUNTAR_VARIOS_OBSERVACIONES , $ADJUNTAR_VARIOS_FECHA_ULTIMA_CARGA , $hDatosCorpinfofiscal , $infofiscal_ENVIAR_IMAIL){
		
		$conn = $this->db();
		$existe = $this->revisar_informacionfiscal();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03informacionfiscal set  ADJUNTAR_LOGO_OBSERVACIONES = '".$ADJUNTAR_LOGO_OBSERVACIONES."' , ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA."' , ADJUNTAR_FOTOS_OBSERVACIONES = '".$ADJUNTAR_FOTOS_OBSERVACIONES."' , ADJUNTAR_FOTOS_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_FOTOS_FECHA_ULTIMA_CARGA."' , ADJUNTAR_PRESENTACION_OBSERVACIONES = '".$ADJUNTAR_PRESENTACION_OBSERVACIONES."' , ADJUNTAR_PRESENTACION_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_PRESENTACION_FECHA_ULTIMA_CARGA."' , ADJUNTAR_LIGA_OBSERVACIONES = '".$ADJUNTAR_LIGA_OBSERVACIONES."' , ADJUNTAR_LIGA_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_LIGA_FECHA_ULTIMA_CARGA."' , ADJUNTAR_CONTRATO_OBSERVACIONES = '".$ADJUNTAR_CONTRATO_OBSERVACIONES."' , ADJUNTAR_CONTRATO_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_CONTRATO_FECHA_ULTIMA_CARGA."' , ADJUNTAR_CONTPROV_OBSERVACIONES = '".$ADJUNTAR_CONTPROV_OBSERVACIONES."' , ADJUNTAR_CONTPROV_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_CONTPROV_FECHA_ULTIMA_CARGA."' , ADJUNTAR_CONVENIOS_OBSERVACIONES = '".$ADJUNTAR_CONVENIOS_OBSERVACIONES."' , ADJUNTAR_CONVENIOS_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_CONVENIOS_FECHA_ULTIMA_CARGA."' , ADJUNTAR_CONSFISCAL_OBSERVACIONES = '".$ADJUNTAR_CONSFISCAL_OBSERVACIONES."' , ADJUNTAR_CONSFISCAL_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_CONSFISCAL_FECHA_ULTIMA_CARGA."' , ADJUNTAR_OPINION_OBSERVACIONES = '".$ADJUNTAR_OPINION_OBSERVACIONES."' , ADJUNTAR_OPINION_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_OPINION_FECHA_ULTIMA_CARGA."' , ADJUNTAR_REFISCAL_OBSERVACIONES = '".$ADJUNTAR_REFISCAL_OBSERVACIONES."' , ADJUNTAR_REFISCAL_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_REFISCAL_FECHA_ULTIMA_CARGA."' , ADJUNTAR_CDOMICI_OBSERVACIONES = '".$ADJUNTAR_CDOMICI_OBSERVACIONES."' , ADJUNTAR_CDOMICI_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_CDOMICI_FECHA_ULTIMA_CARGA."' , ADJUNTAR_ESTCUENTA_OBSERVACIONES = '".$ADJUNTAR_ESTCUENTA_OBSERVACIONES."' , ADJUNTAR_ESTCUENTA_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_ESTCUENTA_FECHA_ULTIMA_CARGA."' , ADJUNTAR_ACTA_OBSERVACIONES = '".$ADJUNTAR_ACTA_OBSERVACIONES."' , ADJUNTAR_ACTA_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_ACTA_FECHA_ULTIMA_CARGA."' , ADJUNTAR_PNOTARIAL_OBSERVACIONES = '".$ADJUNTAR_PNOTARIAL_OBSERVACIONES."' , ADJUNTAR_PNOTARIAL_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_PNOTARIAL_FECHA_ULTIMA_CARGA."' , ADJUNTAR_LEGAL_OBSERVACIONES = '".$ADJUNTAR_LEGAL_OBSERVACIONES."' , ADJUNTAR_LEGAL_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_LEGAL_FECHA_ULTIMA_CARGA."' , ADJUNTAR_SEGURO_OBSERVACIONES = '".$ADJUNTAR_SEGURO_OBSERVACIONES."' , ADJUNTAR_SEGURO_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_SEGURO_FECHA_ULTIMA_CARGA."' , VARIOS_INFORMACION_FISCAL = '".$VARIOS_INFORMACION_FISCAL."' , ADJUNTAR_VARIOS_OBSERVACIONES = '".$ADJUNTAR_VARIOS_OBSERVACIONES."' , ADJUNTAR_VARIOS_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_VARIOS_FECHA_ULTIMA_CARGA."' , hDatosCorpinfofiscal = '".$hDatosCorpinfofiscal."' , infofiscal_ENVIAR_IMAIL = '".$infofiscal_ENVIAR_IMAIL."' where idRelacion = '".$session."' ;  ";

		
		$var2 = "insert into 03informacionfiscal  (ADJUNTAR_LOGO_OBSERVACIONES, ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA, ADJUNTAR_FOTOS_OBSERVACIONES, ADJUNTAR_FOTOS_FECHA_ULTIMA_CARGA, ADJUNTAR_PRESENTACION_OBSERVACIONES, ADJUNTAR_PRESENTACION_FECHA_ULTIMA_CARGA, ADJUNTAR_LIGA_OBSERVACIONES, ADJUNTAR_LIGA_FECHA_ULTIMA_CARGA, ADJUNTAR_CONTRATO_OBSERVACIONES, ADJUNTAR_CONTRATO_FECHA_ULTIMA_CARGA, ADJUNTAR_CONTPROV_OBSERVACIONES, ADJUNTAR_CONTPROV_FECHA_ULTIMA_CARGA, ADJUNTAR_CONVENIOS_OBSERVACIONES, ADJUNTAR_CONVENIOS_FECHA_ULTIMA_CARGA, ADJUNTAR_CONSFISCAL_OBSERVACIONES, ADJUNTAR_CONSFISCAL_FECHA_ULTIMA_CARGA, ADJUNTAR_OPINION_OBSERVACIONES, ADJUNTAR_OPINION_FECHA_ULTIMA_CARGA, ADJUNTAR_REFISCAL_OBSERVACIONES, ADJUNTAR_REFISCAL_FECHA_ULTIMA_CARGA, ADJUNTAR_CDOMICI_OBSERVACIONES, ADJUNTAR_CDOMICI_FECHA_ULTIMA_CARGA, ADJUNTAR_ESTCUENTA_OBSERVACIONES, ADJUNTAR_ESTCUENTA_FECHA_ULTIMA_CARGA, ADJUNTAR_ACTA_OBSERVACIONES, ADJUNTAR_ACTA_FECHA_ULTIMA_CARGA, ADJUNTAR_PNOTARIAL_OBSERVACIONES, ADJUNTAR_PNOTARIAL_FECHA_ULTIMA_CARGA, ADJUNTAR_LEGAL_OBSERVACIONES, ADJUNTAR_LEGAL_FECHA_ULTIMA_CARGA, ADJUNTAR_SEGURO_OBSERVACIONES, ADJUNTAR_SEGURO_FECHA_ULTIMA_CARGA, VARIOS_INFORMACION_FISCAL, ADJUNTAR_VARIOS_OBSERVACIONES, ADJUNTAR_VARIOS_FECHA_ULTIMA_CARGA, hDatosCorpinfofiscal, infofiscal_ENVIAR_IMAIL, idRelacion) values ( '".$ADJUNTAR_LOGO_OBSERVACIONES."' , '".$ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_FOTOS_OBSERVACIONES."' , '".$ADJUNTAR_FOTOS_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_PRESENTACION_OBSERVACIONES."' , '".$ADJUNTAR_PRESENTACION_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_LIGA_OBSERVACIONES."' , '".$ADJUNTAR_LIGA_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_CONTRATO_OBSERVACIONES."' , '".$ADJUNTAR_CONTRATO_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_CONTPROV_OBSERVACIONES."' , '".$ADJUNTAR_CONTPROV_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_CONVENIOS_OBSERVACIONES."' , '".$ADJUNTAR_CONVENIOS_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_CONSFISCAL_OBSERVACIONES."' , '".$ADJUNTAR_CONSFISCAL_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_OPINION_OBSERVACIONES."' , '".$ADJUNTAR_OPINION_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_REFISCAL_OBSERVACIONES."' , '".$ADJUNTAR_REFISCAL_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_CDOMICI_OBSERVACIONES."' , '".$ADJUNTAR_CDOMICI_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_ESTCUENTA_OBSERVACIONES."' , '".$ADJUNTAR_ESTCUENTA_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_ACTA_OBSERVACIONES."' , '".$ADJUNTAR_ACTA_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_PNOTARIAL_OBSERVACIONES."' , '".$ADJUNTAR_PNOTARIAL_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_LEGAL_OBSERVACIONES."' , '".$ADJUNTAR_LEGAL_FECHA_ULTIMA_CARGA."' , '".$ADJUNTAR_SEGURO_OBSERVACIONES."' , '".$ADJUNTAR_SEGURO_FECHA_ULTIMA_CARGA."' , '".$VARIOS_INFORMACION_FISCAL."' , '".$ADJUNTAR_VARIOS_OBSERVACIONES."' , '".$ADJUNTAR_VARIOS_FECHA_ULTIMA_CARGA."' , '".$hDatosCorpinfofiscal."' , '".$infofiscal_ENVIAR_IMAIL."' , '".$session."' );  ";
		
			




	
		
		
			
		if($ICONVENIOPAGO22 == 'ICONVENIOPAGO22'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}







/**//**//**//**//*documentos clasificados de las empresas del corporativo*//**//**//**//**/




	public function variables_docuclasificados(){
		$conn = $this->db();
		$variablequery = "select * from 03documentosclasificados where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_docuclasificados(){
		$conn = $this->db();
		$var1 = 'select id from 03documentosclasificados  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}//$IPDATOSdoctoClas,$ENVIARclasificados2

	public function guardardatosclasificados ($INFORMACION_DOCUMEBTO_CLASIFICADO, $NOMBRE_DOCUMENTO_CALSIF , $OBSERVACIONES_DOCUMENTO_CLASI , $FECHA_ULTIMA_DOCUMENTO , $hDatosCorpDOCUCLASIF , $docuclasif_ENVIAR_IMAIL,$IPDATOSdoctoClas,$ENVIARclasificados2){
		//INFORMACION_DOCUMEBTO_CLASIFICADO IPDATOSdoctoClas
		
		$conn = $this->db();
		$existe = $this->revisar_docuclasificados();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03documentosclasificados set NOMBRE_DOCUMENTO_CALSIF = '".$NOMBRE_DOCUMENTO_CALSIF."' , OBSERVACIONES_DOCUMENTO_CLASI = '".$OBSERVACIONES_DOCUMENTO_CLASI."' , FECHA_ULTIMA_DOCUMENTO = '".$FECHA_ULTIMA_DOCUMENTO."' , hDatosCorpDOCUCLASIF = '".$hDatosCorpDOCUCLASIF."' , docuclasif_ENVIAR_IMAIL = '".$docuclasif_ENVIAR_IMAIL."' where id = '".$IPDATOSdoctoClas."' ;  ";

		
		$var2 = "insert into 03documentosclasificados (INFORMACION_DOCUMEBTO_CLASIFICADO, NOMBRE_DOCUMENTO_CALSIF, OBSERVACIONES_DOCUMENTO_CLASI, FECHA_ULTIMA_DOCUMENTO, hDatosCorpDOCUCLASIF, docuclasif_ENVIAR_IMAIL, idRelacion) values ( '".$INFORMACION_DOCUMEBTO_CLASIFICADO."' , '".$NOMBRE_DOCUMENTO_CALSIF."' , '".$OBSERVACIONES_DOCUMENTO_CLASI."' , '".$FECHA_ULTIMA_DOCUMENTO."' , '".$hDatosCorpDOCUCLASIF."' , '".$docuclasif_ENVIAR_IMAIL."' , '".$session."' );  ";
		
		
			
		if($ENVIARclasificados2 == 'ENVIARclasificados2'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}






public function listado_docuclasificados1(){ $conn = $this->db(); $variablequery = "select * from 03documentosclasificados where idRelacion = '".$_SESSION['idlc']."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function listado_docuclasificados2($id){ $conn = $this->db(); $variablequery = "select * from 03documentosclasificados where id = '".$id."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function borra_docuclasificados_2($id){ $conn = $this->db(); $variablequery = "delete from 03documentosclasificados where id = '".$id."' "; $arrayquery = mysqli_query($conn,$variablequery); RETURN "ELEMENTO BORRADO"; }






/**//**//**//**//*INFORMACIÓN FISCAL*//**//**//**//**/


	public function variables_informacionfiscal_logo(){
		$conn = $this->db();
		$variablequery = "select ADJUNTAR_LOGO_INFORMACION from 03docs_info_fiscal where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		$row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);
		return $row['ADJUNTAR_LOGO_INFORMACION'];
		
	}

	public function variables_docs_info_fiscal(){
		$conn = $this->db();
		$variablequery = "select * from 03docs_info_fiscal where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_docs_info_fiscal(){
		$conn = $this->db();
		$var1 = 'select id from 03docs_info_fiscal  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}



		public function guardar_docs_info_fiscal($ADJUNTAR_LOGO_INFORMACION , $ADJUNTAR_FOTOS_INFORMACION , $ADJUNTAR_PRESENTACION_INFORMACION , $ADJUNTAR_LIGA_INFORMACION , $ADJUNTAR_CONTRATO_INFORMACION , $ADJUNTAR_CONTPROV_INFORMACION , $ADJUNTAR_CONVENIOS_INFORMACION , $ADJUNTAR_CONSFISCAL_INFORMACION , $ADJUNTAR_OPINION_INFORMACION , $ADJUNTAR_REFISCAL_INFORMACION , $ADJUNTAR_CDOMICI_INFORMACION , $ADJUNTAR_ESTCUENTA_INFORMACION , $ADJUNTAR_ACTA_INFORMACION , $ADJUNTAR_PNOTARIAL_INFORMACION , $ADJUNTAR_LEGAL_INFORMACION , $ADJUNTAR_SEGURO_INFORMACION ,$ADJUNTAR_LOGO_OBSERVACIONES,  $ENVIARInfoFiscal,$ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA, $IPInfoFiscal ){
	
			$conn = $this->db();
		$existe = $this->revisar_docs_info_fiscal();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03docs_info_fiscal set ADJUNTAR_LOGO_OBSERVACIONES = '".$ADJUNTAR_LOGO_OBSERVACIONES."' , ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA = '".$ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA."' where idRelacion = '".$session."' ;  ";

		
		$var2 = "insert into 03docs_info_fiscal ( ADJUNTAR_LOGO_INFORMACION, ADJUNTAR_FOTOS_INFORMACION, ADJUNTAR_PRESENTACION_INFORMACION, ADJUNTAR_LIGA_INFORMACION, ADJUNTAR_CONTRATO_INFORMACION, ADJUNTAR_CONTPROV_INFORMACION, ADJUNTAR_CONVENIOS_INFORMACION, ADJUNTAR_CONSFISCAL_INFORMACION, ADJUNTAR_OPINION_INFORMACION, ADJUNTAR_REFISCAL_INFORMACION, ADJUNTAR_CDOMICI_INFORMACION, ADJUNTAR_ESTCUENTA_INFORMACION, ADJUNTAR_ACTA_INFORMACION, ADJUNTAR_PNOTARIAL_INFORMACION, ADJUNTAR_LEGAL_INFORMACION, ADJUNTAR_SEGURO_INFORMACION, ADJUNTAR_LOGO_OBSERVACIONES , ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA , idRelacion) values ( '".$ADJUNTAR_LOGO_INFORMACION."' , '".$ADJUNTAR_FOTOS_INFORMACION."' , '".$ADJUNTAR_PRESENTACION_INFORMACION."' , '".$ADJUNTAR_LIGA_INFORMACION."' , '".$ADJUNTAR_CONTRATO_INFORMACION."' , '".$ADJUNTAR_CONTPROV_INFORMACION."' , '".$ADJUNTAR_CONVENIOS_INFORMACION."' , '".$ADJUNTAR_CONSFISCAL_INFORMACION."' , '".$ADJUNTAR_OPINION_INFORMACION."' , '".$ADJUNTAR_REFISCAL_INFORMACION."' , '".$ADJUNTAR_CDOMICI_INFORMACION."' , '".$ADJUNTAR_ESTCUENTA_INFORMACION."' , '".$ADJUNTAR_ACTA_INFORMACION."' , '".$ADJUNTAR_PNOTARIAL_INFORMACION."' , '".$ADJUNTAR_LEGAL_INFORMACION."' , '".$ADJUNTAR_SEGURO_INFORMACION."'  , '".$ADJUNTAR_LOGO_OBSERVACIONES."' , '".$ADJUNTAR_LOGO_FECHA_ULTIMA_CARGA."', '".$session."' ); ";
		
		
			
		if($existe >= 1){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
}




public function listado_docs_info_fiscal1(){ $conn = $this->db(); $variablequery = "select * from 03docs_info_fiscal  where idRelacion = '".$_SESSION['idlc']."'  "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function listado_docs_info_fiscal2($id){ $conn = $this->db(); $variablequery = "select * from 03docs_info_fiscal where id = '".$id."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function borra_docs_info_fiscal_2($id){ $conn = $this->db(); $variablequery = "delete from 03docs_info_fiscal where id = '".$id."' "; $arrayquery = mysqli_query($conn,$variablequery); RETURN "ELEMENTO BORRADO"; }



/**//**//**//**//*documentos legales de la empresa*//**//**//**//**/




	public function variables_datoslegales(){
		$conn = $this->db();
		$variablequery = "select * from 03informacionlegal where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_datoslegales(){
		$conn = $this->db();
		$var1 = 'select id from 03informacionlegal  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardardatoslegales ($INFORMACION_RFC , $OBSERVACIONES_RFC , $FECHA_ULTIMA_CARGA_RFC , $EPC_METODO_DE_PAGO , $EPC_METODO_DE_PAGO_OBSERVACIONES , $EPC_METODO_DE_PAGO_FECHA_ULTIMA , $EPC_FORMADE_PAGO , $EPC_FORMADE_PAGO_OBSERVACIONES , $EPC_FORMADE_PAGO_FECHA_ULTIMA , $EPC_USO_CFDI , $EPC_USO_CFDI_OBSERVACIONES , $EPC_USO_CFDI_FECHA_ULTIMA , $CONDICIONES_PAGO_INFORMACION , $CONDICIONES_PAGO_OBSERVAION , $CONDICIONES_PAGO_FECHA_ULTIMA , $LIMITE_CREDITO_INFORMACION , $LIMITE_CREDITO_OBSERVACIONES , $LIMITE_CREDITO_FECHA_ULTIMA , $hDatosCordatoslegales , $legales_ENVIAR_IMAIL){
		
		
		$conn = $this->db();
		$existe = $this->revisar_datoslegales();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03informacionlegal set  INFORMACION_RFC = '".$INFORMACION_RFC."' , OBSERVACIONES_RFC = '".$OBSERVACIONES_RFC."' , FECHA_ULTIMA_CARGA_RFC = '".$FECHA_ULTIMA_CARGA_RFC."' , EPC_METODO_DE_PAGO = '".$EPC_METODO_DE_PAGO."' , EPC_METODO_DE_PAGO_OBSERVACIONES = '".$EPC_METODO_DE_PAGO_OBSERVACIONES."' , EPC_METODO_DE_PAGO_FECHA_ULTIMA = '".$EPC_METODO_DE_PAGO_FECHA_ULTIMA."' , EPC_FORMADE_PAGO = '".$EPC_FORMADE_PAGO."' , EPC_FORMADE_PAGO_OBSERVACIONES = '".$EPC_FORMADE_PAGO_OBSERVACIONES."' , EPC_FORMADE_PAGO_FECHA_ULTIMA = '".$EPC_FORMADE_PAGO_FECHA_ULTIMA."' , EPC_USO_CFDI = '".$EPC_USO_CFDI."' , EPC_USO_CFDI_OBSERVACIONES = '".$EPC_USO_CFDI_OBSERVACIONES."' , EPC_USO_CFDI_FECHA_ULTIMA = '".$EPC_USO_CFDI_FECHA_ULTIMA."' , CONDICIONES_PAGO_INFORMACION = '".$CONDICIONES_PAGO_INFORMACION."' , CONDICIONES_PAGO_OBSERVAION = '".$CONDICIONES_PAGO_OBSERVAION."' , CONDICIONES_PAGO_FECHA_ULTIMA = '".$CONDICIONES_PAGO_FECHA_ULTIMA."' , LIMITE_CREDITO_INFORMACION = '".$LIMITE_CREDITO_INFORMACION."' , LIMITE_CREDITO_OBSERVACIONES = '".$LIMITE_CREDITO_OBSERVACIONES."' , LIMITE_CREDITO_FECHA_ULTIMA = '".$LIMITE_CREDITO_FECHA_ULTIMA."' , hDatosCordatoslegales = '".$hDatosCordatoslegales."' , legales_ENVIAR_IMAIL = '".$legales_ENVIAR_IMAIL."' where idRelacion = '".$session."' ;  ";

		
		$var2 = "insert into 03informacionlegal  (INFORMACION_RFC, OBSERVACIONES_RFC, FECHA_ULTIMA_CARGA_RFC, EPC_METODO_DE_PAGO, EPC_METODO_DE_PAGO_OBSERVACIONES, EPC_METODO_DE_PAGO_FECHA_ULTIMA, EPC_FORMADE_PAGO, EPC_FORMADE_PAGO_OBSERVACIONES, EPC_FORMADE_PAGO_FECHA_ULTIMA, EPC_USO_CFDI, EPC_USO_CFDI_OBSERVACIONES, EPC_USO_CFDI_FECHA_ULTIMA, CONDICIONES_PAGO_INFORMACION, CONDICIONES_PAGO_OBSERVAION, CONDICIONES_PAGO_FECHA_ULTIMA, LIMITE_CREDITO_INFORMACION, LIMITE_CREDITO_OBSERVACIONES, LIMITE_CREDITO_FECHA_ULTIMA, hDatosCordatoslegales, legales_ENVIAR_IMAIL, idRelacion) values ( '".$INFORMACION_RFC."' , '".$OBSERVACIONES_RFC."' , '".$FECHA_ULTIMA_CARGA_RFC."' , '".$EPC_METODO_DE_PAGO."' , '".$EPC_METODO_DE_PAGO_OBSERVACIONES."' , '".$EPC_METODO_DE_PAGO_FECHA_ULTIMA."' , '".$EPC_FORMADE_PAGO."' , '".$EPC_FORMADE_PAGO_OBSERVACIONES."' , '".$EPC_FORMADE_PAGO_FECHA_ULTIMA."' , '".$EPC_USO_CFDI."' , '".$EPC_USO_CFDI_OBSERVACIONES."' , '".$EPC_USO_CFDI_FECHA_ULTIMA."' , '".$CONDICIONES_PAGO_INFORMACION."' , '".$CONDICIONES_PAGO_OBSERVAION."' , '".$CONDICIONES_PAGO_FECHA_ULTIMA."' , '".$LIMITE_CREDITO_INFORMACION."' , '".$LIMITE_CREDITO_OBSERVACIONES."' , '".$LIMITE_CREDITO_FECHA_ULTIMA."' , '".$hDatosCordatoslegales."' , '".$legales_ENVIAR_IMAIL."' , '".$session."' );  ";
		
		
			
		if($existe >= '1' ){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}









/**//**//**//**//*datos bancarios  de la empresa*//**//**//**//**/




	public function variables_datosbancarios(){
		$conn = $this->db();
		$variablequery = "select * from 03datosbancarios where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_datosbancarios(){
		$conn = $this->db();
		$var1 = 'select id from 03datosbancarios  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardardatosbancarios ($EPC_TIPO_DE_MONEDA , $EPC_TIPO_DE_MONEDA_OBSERVACIONES , $EPC_TIPO_DE_MONEDA_FECHA_ULTIMA , $INSTITUCION_INFORMACION , $INSTITUCION_OBSERVACIONES , $INSTITUCION_FECHA_ULTIMA , $NUMEROCUENTA_INFORMACION , $NUMEROCUENTA_OBSERVACIONES , $NUMEROCUENTA_FECHA_ULTIMA , $CLABE_INFORMACION , $CLABE_OBSERVACIONES , $CLABE_FECHA_ULTIMA , $IBAN_INFORMACION , $IBAN_OBSERVACIONES , $IBAN_FECHA_ULTIMA , $SWIFT_INFORMACION , $SWIFT_OBSERVACIONES , $SWIFT_FECHA_ULTIMA , $SUCURSAL_INFORMACION , $SUCURSAL_OBSERVACIONES , $SUCURSAL_FECHA_ULTIMA , $hDatosbancarios , $bancarios_ENVIAR_IMAIL, $IPDATOSBANCARIOS, $ENVIARDATOSBANCARIOS2){
		
		
		$conn = $this->db();
		$existe = $this->revisar_datosbancarios();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03datosbancarios set   EPC_TIPO_DE_MONEDA = '".$EPC_TIPO_DE_MONEDA."' , EPC_TIPO_DE_MONEDA_OBSERVACIONES = '".$EPC_TIPO_DE_MONEDA_OBSERVACIONES."' , EPC_TIPO_DE_MONEDA_FECHA_ULTIMA = '".$EPC_TIPO_DE_MONEDA_FECHA_ULTIMA."' , INSTITUCION_INFORMACION = '".$INSTITUCION_INFORMACION."' , INSTITUCION_FECHA_ULTIMA = '".$INSTITUCION_FECHA_ULTIMA."' , NUMEROCUENTA_INFORMACION = '".$NUMEROCUENTA_INFORMACION."' , NUMEROCUENTA_OBSERVACIONES = '".$NUMEROCUENTA_OBSERVACIONES."' , NUMEROCUENTA_FECHA_ULTIMA = '".$NUMEROCUENTA_FECHA_ULTIMA."' , CLABE_INFORMACION = '".$CLABE_INFORMACION."' , CLABE_OBSERVACIONES = '".$CLABE_OBSERVACIONES."' , CLABE_FECHA_ULTIMA = '".$CLABE_FECHA_ULTIMA."' , IBAN_INFORMACION = '".$IBAN_INFORMACION."' , IBAN_OBSERVACIONES = '".$IBAN_OBSERVACIONES."' , IBAN_FECHA_ULTIMA = '".$IBAN_FECHA_ULTIMA."' , SWIFT_INFORMACION = '".$SWIFT_INFORMACION."' , SWIFT_OBSERVACIONES = '".$SWIFT_OBSERVACIONES."' , SWIFT_FECHA_ULTIMA = '".$SWIFT_FECHA_ULTIMA."' , SUCURSAL_INFORMACION = '".$SUCURSAL_INFORMACION."' , SUCURSAL_OBSERVACIONES = '".$SUCURSAL_OBSERVACIONES."' , SUCURSAL_FECHA_ULTIMA = '".$SUCURSAL_FECHA_ULTIMA."' , hDatosbancarios = '".$hDatosbancarios."' , bancarios_ENVIAR_IMAIL = '".$bancarios_ENVIAR_IMAIL."' where id = '".$IPDATOSBANCARIOS."' ;  ";

		
		$var2 = "insert into 03datosbancarios   ( EPC_TIPO_DE_MONEDA, EPC_TIPO_DE_MONEDA_OBSERVACIONES, EPC_TIPO_DE_MONEDA_FECHA_ULTIMA, INSTITUCION_INFORMACION, INSTITUCION_OBSERVACIONES, INSTITUCION_FECHA_ULTIMA, NUMEROCUENTA_INFORMACION, NUMEROCUENTA_OBSERVACIONES, NUMEROCUENTA_FECHA_ULTIMA, CLABE_INFORMACION, CLABE_OBSERVACIONES, CLABE_FECHA_ULTIMA, IBAN_INFORMACION, IBAN_OBSERVACIONES, IBAN_FECHA_ULTIMA, SWIFT_INFORMACION, SWIFT_OBSERVACIONES, SWIFT_FECHA_ULTIMA, SUCURSAL_INFORMACION, SUCURSAL_OBSERVACIONES, SUCURSAL_FECHA_ULTIMA, hDatosbancarios, bancarios_ENVIAR_IMAIL, idRelacion) values ( '".$EPC_TIPO_DE_MONEDA."' , '".$EPC_TIPO_DE_MONEDA_OBSERVACIONES."' , '".$EPC_TIPO_DE_MONEDA_FECHA_ULTIMA."' , '".$INSTITUCION_INFORMACION."' , '".$INSTITUCION_OBSERVACIONES."' , '".$INSTITUCION_FECHA_ULTIMA."' , '".$NUMEROCUENTA_INFORMACION."' , '".$NUMEROCUENTA_OBSERVACIONES."' , '".$NUMEROCUENTA_FECHA_ULTIMA."' , '".$CLABE_INFORMACION."' , '".$CLABE_OBSERVACIONES."' , '".$CLABE_FECHA_ULTIMA."' , '".$IBAN_INFORMACION."' , '".$IBAN_OBSERVACIONES."' , '".$IBAN_FECHA_ULTIMA."' , '".$SWIFT_INFORMACION."' , '".$SWIFT_OBSERVACIONES."' , '".$SWIFT_FECHA_ULTIMA."' , '".$SUCURSAL_INFORMACION."' , '".$SUCURSAL_OBSERVACIONES."' , '".$SUCURSAL_FECHA_ULTIMA."' , '".$hDatosbancarios."' , '".$bancarios_ENVIAR_IMAIL."' , '".$session."' );  ";
		
		
			
		if($ENVIARDATOSBANCARIOS2 == 'ENVIARDATOSBANCARIOS2'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}



public function listado_datos_bancarios_1(){ $conn = $this->db(); $variablequery = "select * from 03datosbancarios where idRelacion = '".$_SESSION['idlc']."'  order by id desc "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function listado_datos_bancarios_2($id){ $conn = $this->db(); $variablequery = "select * from 03datosbancarios where id = '".$id."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function borra_datos_bancarios_2($id){ $conn = $this->db(); $variablequery = "delete from 03datosbancarios where id = '".$id."' "; $arrayquery = mysqli_query($conn,$variablequery); RETURN "ELEMENTO BORRADO"; }

/**//**//**//**//*referencias comerciales de la empresa *//**//**//**//**/




	public function variables_referencias(){
		$conn = $this->db();
		$variablequery = "select * from 03referenciascomerciales where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_referencias(){
		$conn = $this->db();
		$var1 = 'select id from 03referenciascomerciales  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardardatosreferencias ($NOMBRE_EMPRESA_INFORMACION , $NOMBRE_EMPRESA_OBSERVACIONES , $NOMBRE_EMPRESA_ULTIMA_FECHA , $NOMBRE_CONTACTO_INFORMACION , $NOMBRE_CONTACTO_OBSERVACIONES , $NOMBRE_CONTACTO_ULTIMA_FECHA , $CELULAR_CONTACTO_INFORMACION , $CELULAR_CONTACTO_OBSERVACIONES , $CELULAR_CONTACTO_ULTIMA_FECHA , $TELEFONO_EMPRESA_INFORMACION , $TELEFONO_EMPRESA_OBSERVACIONES , $TELEFONO_EMPRESA_ULTIMA_FECHA , $NUMERO_EXTENSION_INFORMACION , $NUMERO_EXTENSION_OBSERVACIONES , $NUMERO_EXTENSION_ULTIMA_FECHA , $CORREO_EMPRESA_INFORMACION , $CORREO_CONTACTO_OBSERVACIONES , $CORREO_CONTACTO_ULTIMA_FECHA , $PAGINA_EMPRESA_INFORMACION , $PAGINA_CONTACTO_OBSERVACIONES , $PAGINA_CONTACTO_ULTIMA_FECHA , $hDatosCorREFERENCIAS , $referencias_ENVIAR_IMAIL, $IPReferenciasComerciales, $ENVIARReferenciasComerciales){
		
		
		$conn = $this->db();
		$existe = $this->revisar_referencias();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03referenciascomerciales set  NOMBRE_EMPRESA_INFORMACION = '".$NOMBRE_EMPRESA_INFORMACION."' , NOMBRE_EMPRESA_OBSERVACIONES = '".$NOMBRE_EMPRESA_OBSERVACIONES."' , NOMBRE_EMPRESA_ULTIMA_FECHA = '".$NOMBRE_EMPRESA_ULTIMA_FECHA."' , NOMBRE_CONTACTO_INFORMACION = '".$NOMBRE_CONTACTO_INFORMACION."' , NOMBRE_CONTACTO_OBSERVACIONES = '".$NOMBRE_CONTACTO_OBSERVACIONES."' , NOMBRE_CONTACTO_ULTIMA_FECHA = '".$NOMBRE_CONTACTO_ULTIMA_FECHA."' , CELULAR_CONTACTO_INFORMACION = '".$CELULAR_CONTACTO_INFORMACION."' , CELULAR_CONTACTO_OBSERVACIONES = '".$CELULAR_CONTACTO_OBSERVACIONES."' , CELULAR_CONTACTO_ULTIMA_FECHA = '".$CELULAR_CONTACTO_ULTIMA_FECHA."' , TELEFONO_EMPRESA_INFORMACION = '".$TELEFONO_EMPRESA_INFORMACION."' , TELEFONO_EMPRESA_OBSERVACIONES = '".$TELEFONO_EMPRESA_OBSERVACIONES."' , TELEFONO_EMPRESA_ULTIMA_FECHA = '".$TELEFONO_EMPRESA_ULTIMA_FECHA."' , NUMERO_EXTENSION_INFORMACION = '".$NUMERO_EXTENSION_INFORMACION."' , NUMERO_EXTENSION_OBSERVACIONES = '".$NUMERO_EXTENSION_OBSERVACIONES."' , NUMERO_EXTENSION_ULTIMA_FECHA = '".$NUMERO_EXTENSION_ULTIMA_FECHA."' , CORREO_EMPRESA_INFORMACION = '".$CORREO_EMPRESA_INFORMACION."' , CORREO_CONTACTO_OBSERVACIONES = '".$CORREO_CONTACTO_OBSERVACIONES."' , CORREO_CONTACTO_ULTIMA_FECHA = '".$CORREO_CONTACTO_ULTIMA_FECHA."' , PAGINA_EMPRESA_INFORMACION = '".$PAGINA_EMPRESA_INFORMACION."' , PAGINA_CONTACTO_OBSERVACIONES = '".$PAGINA_CONTACTO_OBSERVACIONES."' , PAGINA_CONTACTO_ULTIMA_FECHA = '".$PAGINA_CONTACTO_ULTIMA_FECHA."' , hDatosCorREFERENCIAS = '".$hDatosCorREFERENCIAS."' , referencias_ENVIAR_IMAIL = '".$referencias_ENVIAR_IMAIL."' where id = '".$IPReferenciasComerciales."' ;  ";

		
		$var2 = "insert into 03referenciascomerciales   (NOMBRE_EMPRESA_INFORMACION, NOMBRE_EMPRESA_OBSERVACIONES, NOMBRE_EMPRESA_ULTIMA_FECHA, NOMBRE_CONTACTO_INFORMACION, NOMBRE_CONTACTO_OBSERVACIONES, NOMBRE_CONTACTO_ULTIMA_FECHA, CELULAR_CONTACTO_INFORMACION, CELULAR_CONTACTO_OBSERVACIONES, CELULAR_CONTACTO_ULTIMA_FECHA, TELEFONO_EMPRESA_INFORMACION, TELEFONO_EMPRESA_OBSERVACIONES, TELEFONO_EMPRESA_ULTIMA_FECHA, NUMERO_EXTENSION_INFORMACION, NUMERO_EXTENSION_OBSERVACIONES, NUMERO_EXTENSION_ULTIMA_FECHA, CORREO_EMPRESA_INFORMACION, CORREO_CONTACTO_OBSERVACIONES, CORREO_CONTACTO_ULTIMA_FECHA, PAGINA_EMPRESA_INFORMACION, PAGINA_CONTACTO_OBSERVACIONES, PAGINA_CONTACTO_ULTIMA_FECHA, hDatosCorREFERENCIAS, referencias_ENVIAR_IMAIL, idRelacion) values ( '".$NOMBRE_EMPRESA_INFORMACION."' , '".$NOMBRE_EMPRESA_OBSERVACIONES."' , '".$NOMBRE_EMPRESA_ULTIMA_FECHA."' , '".$NOMBRE_CONTACTO_INFORMACION."' , '".$NOMBRE_CONTACTO_OBSERVACIONES."' , '".$NOMBRE_CONTACTO_ULTIMA_FECHA."' , '".$CELULAR_CONTACTO_INFORMACION."' , '".$CELULAR_CONTACTO_OBSERVACIONES."' , '".$CELULAR_CONTACTO_ULTIMA_FECHA."' , '".$TELEFONO_EMPRESA_INFORMACION."' , '".$TELEFONO_EMPRESA_OBSERVACIONES."' , '".$TELEFONO_EMPRESA_ULTIMA_FECHA."' , '".$NUMERO_EXTENSION_INFORMACION."' , '".$NUMERO_EXTENSION_OBSERVACIONES."' , '".$NUMERO_EXTENSION_ULTIMA_FECHA."' , '".$CORREO_EMPRESA_INFORMACION."' , '".$CORREO_CONTACTO_OBSERVACIONES."' , '".$CORREO_CONTACTO_ULTIMA_FECHA."' , '".$PAGINA_EMPRESA_INFORMACION."' , '".$PAGINA_CONTACTO_OBSERVACIONES."' , '".$PAGINA_CONTACTO_ULTIMA_FECHA."' , '".$hDatosCorREFERENCIAS."' , '".$referencias_ENVIAR_IMAIL."' , '".$session."' );  ";
		
		
			
		if($ENVIARReferenciasComerciales == 'ENVIARReferenciasComerciales'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}
	
	
public function listado_datosreferencias1(){ $conn = $this->db(); $variablequery = "select * from 03referenciascomerciales  where idRelacion = '".$_SESSION['idlc']."'  order by id desc "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function listado_datosreferencias2($id){ $conn = $this->db(); $variablequery = "select * from 03referenciascomerciales where id = '".$id."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function borra_datosreferencias_2($id){ $conn = $this->db(); $variablequery = "delete from 03referenciascomerciales where id = '".$id."' "; $arrayquery = mysqli_query($conn,$variablequery); RETURN "ELEMENTO BORRADO"; }








            


                    //*contactos de las bodegas del corporativo*//


	public function variables_contactosbodegas(){
		$conn = $this->db();
		$variablequery = "select * from 03contactosbodegas where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}




	public function revisar_contactosbodegas(){
		$conn = $this->db();
		$var1 = 'select id from 03contactosbodegas  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardarDATOSCONTACTOSBODE ($BODECONT_OBSERVACI0NES , $BODE_FECHA_ULTIMA_CARGA , $BODEGA_INFORMACION , $NOMBODE_INFORMACION , $CELBODE_INFORMACION , $MAILBODE_INFORMACION , $NEXBODE_INFORMACION , $hDatosBODEGASCONTACTOS , $CONTBODE_ENVIAR_IMAIL,$TARJETA_PRE,$ENVIARDATOSCONTACTOSBODE, $IPDATOSCONTACTOSBODE ){
		
		
		$conn = $this->db();
		$existe = $this->revisar_contactosbodegas();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03contactosbodegas set  BODECONT_OBSERVACI0NES = '".$BODECONT_OBSERVACI0NES."' , BODE_FECHA_ULTIMA_CARGA = '".$BODE_FECHA_ULTIMA_CARGA."' , BODEGA_INFORMACION = '".$BODEGA_INFORMACION."' , NOMBODE_INFORMACION = '".$NOMBODE_INFORMACION."' , CELBODE_INFORMACION = '".$CELBODE_INFORMACION."' , MAILBODE_INFORMACION = '".$MAILBODE_INFORMACION."' , NEXBODE_INFORMACION = '".$NEXBODE_INFORMACION."' , hDatosBODEGASCONTACTOS = '".$hDatosBODEGASCONTACTOS."' , CONTBODE_ENVIAR_IMAIL = '".$CONTBODE_ENVIAR_IMAIL."' , TARJETA_PRE = '".$TARJETA_PRE."' where id = '".$IPDATOSCONTACTOSBODE."' ;  ";

		
		$var2 = "insert into 03contactosbodegas ( BODECONT_OBSERVACI0NES, BODE_FECHA_ULTIMA_CARGA, BODEGA_INFORMACION, NOMBODE_INFORMACION, CELBODE_INFORMACION, MAILBODE_INFORMACION, NEXBODE_INFORMACION, hDatosBODEGASCONTACTOS, CONTBODE_ENVIAR_IMAIL,TARJETA_PRE, idRelacion) values ( '".$BODECONT_OBSERVACI0NES."' , '".$BODE_FECHA_ULTIMA_CARGA."' , '".$BODEGA_INFORMACION."' , '".$NOMBODE_INFORMACION."' , '".$CELBODE_INFORMACION."' , '".$MAILBODE_INFORMACION."' , '".$NEXBODE_INFORMACION."' , '".$hDatosBODEGASCONTACTOS."' , '".$CONTBODE_ENVIAR_IMAIL."' , '".$TARJETA_PRE."' , '".$session."' );  ";
		
		
			
		if($ENVIARDATOSCONTACTOSBODE == 'ENVIARDATOSCONTACTOSBODE'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}

public function listado_DATOSCONTACTOSBODE1(){ $conn = $this->db(); $variablequery = "select * from 03contactosbodegas  where idRelacion = '".$_SESSION['idlc']."' order by id desc "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function listado_DATOSCONTACTOSBODE2($id){ $conn = $this->db(); $variablequery = "select * from 03contactosbodegas where id = '".$id."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function borra_DATOSCONTACTOSBODE_2($id){ $conn = $this->db(); $variablequery = "delete from 03contactosbodegas where id = '".$id."' "; $arrayquery = mysqli_query($conn,$variablequery); RETURN "ELEMENTO BORRADO"; }


public function combobodegas(){
$conn = $this->db();
$variablecategoria = "select upper(BODEGA_INFORMACION) as BODEGA_INFORMACIONu from 03direcciondebodegas where idRelacion = '".$_SESSION['idlc']."' order by id desc ";
		 $arraycategoria = mysqli_query($conn,$variablecategoria);
	while($row3 = mysqli_fetch_array($arraycategoria) ){
		$combo .= '<option value="'.$row3['BODEGA_INFORMACIONu'].'">'.$row3['BODEGA_INFORMACIONu'] .'</option>';
	}
return $combo;
}

                //*RECIBOS,  COMPROBANTES O RECIBOS del corporativo*//

    public function variables_recibosbodegas(){
		$conn = $this->db();
		$variablequery = "select * from 03reciboscomprobantes where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}

	public function revisar_recibosbodegas(){
		$conn = $this->db();
		$var1 = 'select id from 03reciboscomprobantes  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function guardardatosRECIBOS ($INFORMACION_RECIBOS_CLASIFICADO1,$NOMBRE_RECIBOS_CALSIF , $OBSERVACIONES_RECIBOS_CLASI , $FECHA_ULTIMA_RECIBOS , $hDatosCorRECIBOS , $RECIBOS_ENVIAR_IMAIL, $IPComprobantesFacturas,$ENVIARComprobantesFacturas   ){
		
		
		$conn = $this->db();
		$existe = $this->revisar_recibosbodegas();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03reciboscomprobantes set  NOMBRE_RECIBOS_CALSIF = '".$NOMBRE_RECIBOS_CALSIF."' , OBSERVACIONES_RECIBOS_CLASI = '".$OBSERVACIONES_RECIBOS_CLASI."' , FECHA_ULTIMA_RECIBOS = '".$FECHA_ULTIMA_RECIBOS."' , hDatosCorRECIBOS = '".$hDatosCorRECIBOS."' , RECIBOS_ENVIAR_IMAIL = '".$RECIBOS_ENVIAR_IMAIL."' where id = '".$IPComprobantesFacturas."' ;  ";

		
		$var2 = "insert into 03reciboscomprobantes  ( INFORMACION_RECIBOS_CLASIFICADO, NOMBRE_RECIBOS_CALSIF, OBSERVACIONES_RECIBOS_CLASI, FECHA_ULTIMA_RECIBOS, hDatosCorRECIBOS, RECIBOS_ENVIAR_IMAIL, idRelacion) values ('".$INFORMACION_RECIBOS_CLASIFICADO1."' , '".$NOMBRE_RECIBOS_CALSIF."' , '".$OBSERVACIONES_RECIBOS_CLASI."' , '".$FECHA_ULTIMA_RECIBOS."' , '".$hDatosCorRECIBOS."' , '".$RECIBOS_ENVIAR_IMAIL."' , '".$session."' );  ";
		
		
			
		if($ENVIARComprobantesFacturas == 'ENVIARComprobantesFacturas'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}


public function listado_RECIBOS1(){ $conn = $this->db(); $variablequery = "select * from 03reciboscomprobantes where idRelacion = '".$_SESSION['idlc']."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function listado_RECIBOS2($id){ $conn = $this->db(); $variablequery = "select * from 03reciboscomprobantes where id = '".$id."' "; return $arrayquery = mysqli_query($conn,$variablequery); }


public function borra_RECIBOS_2($id){ $conn = $this->db(); $variablequery = "delete from 03reciboscomprobantes where id = '".$id."' "; $arrayquery = mysqli_query($conn,$variablequery); RETURN "ELEMENTO BORRADO"; }













			//*NUEVO DOCUMENTO//*

	public function variable_nuevodocumentotodos(){
		$conn = $this->db();
		$variablequery = "select * from 03NUEVODOCUMENTO order by id desc";
		return $arrayquery = mysqli_query($conn,$variablequery);
		// $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}
	

	public function variable_nuevodocumento(){
		$conn = $this->db();
		$variablequery = "select * from 03NUEVODOCUMENTO where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}

	public function revisar_nuevodocumento(){
		$conn = $this->db();
		$var1 = 'select id from 03NUEVODOCUMENTO where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function nuevodocumento ($nuevo_documento , $DOCUMENTO_FISCAL,$enviarnuevo_FISCAL,$IPnuevodocumento){
		$conn = $this->db();
		$existe = $this->revisar_nuevodocumento();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
		$var1 = "update 03NUEVODOCUMENTO set  nuevo_documento = '".$nuevo_documento."' , DOCUMENTO_FISCAL = '".$DOCUMENTO_FISCAL."' where id = '".$IPnuevodocumento."' ; ";
	
		$var2 = "insert into 03NUEVODOCUMENTO  (nuevo_documento, DOCUMENTO_FISCAL, idRelacion) values ( '".$nuevo_documento."' , '".$DOCUMENTO_FISCAL."' , '".$session."');  ";	
			
		if($enviarnuevo_FISCAL=='enviarnuevo_FISCAL'){	

		mysqli_query($conn,$var1) or die('P156'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P160'.mysqli_error($conn));
		return "Ingresado";
		}
			
        }else{
		echo "NO HAY UN PROVEEDOR SELECCIONADO";	
		}
    }

	public function listadoNUEVODOCUMENTO(){
		$conn = $this->db();

		$variablequery = "select * from 03NUEVODOCUMENTO order by id desc ";
		return $arrayquery = mysqli_query($conn,$variablequery);
	}


	public function listadoNUEVODOCUMENTO2($id){
		$conn = $this->db();
		$variablequery = "select * from 03NUEVODOCUMENTO  where id = '".$id."' ";
		return $arrayquery = mysqli_query($conn,$variablequery);
	}



	public function BORRARNUEVOFISCAL($id){
		$conn = $this->db();
		$variablequery = "delete from 03NUEVODOCUMENTO where id = '".$id."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		RETURN 
		
		"<P style='color:green; font-size:25px;'>ELEMENTO BORRADO</P>";
	}	
	



	
		//*documentos legales del proveedor//*
	

	public function variable_documentosfiscales(){
		$conn = $this->db();
		$variablequery = "select * from 03DOCUMENTOSFISCALES where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}

	public function revisar_documentosfiscales(){
		$conn = $this->db();
		$var1 = 'select id from 03DOCUMENTOSFISCALES where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}


	public function documentofiscal ($DOCUMENTO_LEGAL ,$ADJUNTAR_DOCUMENTO_LEGAL, $ADJUNTAR_DOCUMENTO_OBSERVACIONES , $FECHA_ULTIMA_DOCUMEN , $validaDOCUMENTOSFISCAL,$IPdocumentosfiscales,$ENVIAFISCAL){
		$conn = $this->db();
		$existe = $this->revisar_documentosfiscales();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			////ENVIAFISCAL
		$var1 = "update 03DOCUMENTOSFISCALES set  
		DOCUMENTO_LEGAL = '".$DOCUMENTO_LEGAL."' ,
		ADJUNTAR_DOCUMENTO_OBSERVACIONES = '".$ADJUNTAR_DOCUMENTO_OBSERVACIONES."' ,
		FECHA_ULTIMA_DOCUMEN = '".$FECHA_ULTIMA_DOCUMEN."' where id = '".$IPdocumentosfiscales."' ; ";
	
		$var2 = "insert into 03DOCUMENTOSFISCALES  (DOCUMENTO_LEGAL,ADJUNTAR_DOCUMENTO_LEGAL, ADJUNTAR_DOCUMENTO_OBSERVACIONES, FECHA_ULTIMA_DOCUMEN, idRelacion) values ( '".$DOCUMENTO_LEGAL."' , '".$ADJUNTAR_DOCUMENTO_LEGAL."' , '".$ADJUNTAR_DOCUMENTO_OBSERVACIONES."' , '".$FECHA_ULTIMA_DOCUMEN."' , '".$session."');  ";	
			
		if($ENVIAFISCAL=='ENVIAFISCAL'){	

		mysqli_query($conn,$var1) or die('P156'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P160'.mysqli_error($conn));
		return "Ingresado";
		}
			
        }else{
		echo "NO HAY UN PROVEEDOR SELECCIONADO";	
		}
    }

	public function listadoDOCUMENTOSFISCALES(){
		$conn = $this->db();

		$variablequery = "select * from 03DOCUMENTOSFISCALES where idRelacion =  '".$_SESSION['idlc']."'  order by id desc ";
		return $arrayquery = mysqli_query($conn,$variablequery);
	}


	public function listadoDOCUMENTOSFISCALES2($id){
		$conn = $this->db();
		$variablequery = "select * from 03DOCUMENTOSFISCALES  where id = '".$id."' ";
		return $arrayquery = mysqli_query($conn,$variablequery);
	}



	public function borradocufiscal($id){
		$conn = $this->db();
		$variablequery = "delete from 03DOCUMENTOSFISCALES where id = '".$id."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		RETURN 
		
		"<P style='color:green; font-size:25px;'>ELEMENTO BORRADO</P>";
	}	
	
	
	
	
	
	
	
	
	
	
	
	public function un_solo_colaborador($id,$tabla,$campo){
	$conn = $this->db();
	$variable = "select id , ".$campo."  from ".$tabla."
	WHERE id = '".$id."' ";
	$variablequery = mysqli_query($conn,$variable);
	$row = mysqli_fetch_array($variablequery);
	return $row[$campo];
	}


	public function un_solo_colaborador_nombre($id,$tabla,$campo){
	$conn = $this->db();
	$explotado = explode('^^',$id);
	$variable = "select id ,APELLIDO_PATERNO, ".$campo."  from ".$tabla."
	WHERE idRelacion = '".$explotado[0]."' ";
	$variablequery = mysqli_query($conn,$variable);
	$row = mysqli_fetch_array($variablequery);
	return  $row['NOMBRE_1'].' '. $row['APELLIDO_PATERNO'];
	}
	
	
	
	   	public function lista_colaboradoreventos(){
	$conn = $this->db();                                           
	$variable = "select *,01informacionpersonal.idRelacion as idR from 01informacionpersonal inner join 01adjuntoscolaboradores on 01informacionpersonal.idRelacion = 01adjuntoscolaboradores.idRelacion where ESTATUS_CRM_ACTIVOBAJA = 'ACTIVO' order by 01informacionpersonal.`NOMBRE_1` asc; ";
	
	return $arrayquery = mysqli_query($conn,$variable);	
		
	}








               //*PRESENTACIONES*//

    public function variables_presentacion(){
		$conn = $this->db();
		$variablequery = "select * from 03presentacionepc where idRelacion = '".$_SESSION['idlc']."' ";
		$arrayquery = mysqli_query($conn,$variablequery);
		return $row = mysqli_fetch_array($arrayquery, MYSQLI_ASSOC);		
	}

	public function revisar_presentacion(){
		$conn = $this->db();
		$var1 = 'select id from 03presentacionepc  where idRelacion =  "'.$_SESSION['idlc'].'" ';
		$query = mysqli_query($conn,$var1) or die('P44'.mysqli_error($conn));
		$row = mysqli_fetch_array($query, MYSQLI_ASSOC);
		return $row['id'];
	}

	public function presentacion ($PRESENTACION_NOMBRE , $PRESENTACION_EMPRESA ,$PRESENTACION_ARCHIVO, $PRESENTACION_FECHA , $PRESENTACION_PERSONAS , $PRESENTACION_CORREOS , $PRE_OBSERVACIONES , $FECHA_ULTIMA_CARGA_PRE , $Hpresentacion,$ENVIARpresentacion,$IPpresentaciones){
		
		
		$conn = $this->db();
		$existe = $this->revisar_presentacion();
		$session = isset($_SESSION['idlc'])?$_SESSION['idlc']:'';
		if($session != ''){
			
			
		$var1 = "update 03presentacionepc set  
		PRESENTACION_NOMBRE = '".$PRESENTACION_NOMBRE."' ,
		
		PRESENTACION_EMPRESA = '".$PRESENTACION_EMPRESA."' ,
PRESENTACION_FECHA = '".$PRESENTACION_FECHA."' , 
PRESENTACION_PERSONAS = '".$PRESENTACION_PERSONAS."' ,
 PRESENTACION_CORREOS = '".$PRESENTACION_CORREOS."' ,
 PRE_OBSERVACIONES = '".$PRE_OBSERVACIONES."' ,
 FECHA_ULTIMA_CARGA_PRE = '".$FECHA_ULTIMA_CARGA_PRE."' , 
 Hpresentacion = '".$Hpresentacion."' 
 where id = '".$IPpresentaciones."' ; ";

		
		$var2 = "insert into 03presentacionepc  ( PRESENTACION_NOMBRE, PRESENTACION_EMPRESA,PRESENTACION_ARCHIVO, PRESENTACION_FECHA, PRESENTACION_PERSONAS, PRESENTACION_CORREOS, PRE_OBSERVACIONES, FECHA_ULTIMA_CARGA_PRE, Hpresentacion, idRelacion) values ( '".$PRESENTACION_NOMBRE."' , '".$PRESENTACION_EMPRESA."' , '".$PRESENTACION_ARCHIVO."' , '".$PRESENTACION_FECHA."' , '".$PRESENTACION_PERSONAS."' , '".$PRESENTACION_CORREOS."' , '".$PRE_OBSERVACIONES."' , '".$FECHA_ULTIMA_CARGA_PRE."' , '".$Hpresentacion."' , '".$session."' );  ";
		
		
			
		if($ENVIARpresentacion == 'ENVIARpresentacion'){

		mysqli_query($conn,$var1) or die('P276'.mysqli_error($conn));
		return "Actualizado";
		}else{
		mysqli_query($conn,$var2) or die('P279'.mysqli_error($conn));
		return "Ingresado";
		}
		}else{
		echo "NO HAY UN USUARIO SELECCIONADO";	
		}	
	}


public function listado_presentacion(){ $conn = $this->db(); $variablequery = "select * from 03presentacionepc where idRelacion = '".$_SESSION['idlc']."'  order by id desc ";
return $arrayquery = mysqli_query($conn,$variablequery); }


public function listado_presentacion2($id){ 
$conn = $this->db(); $variablequery = "select * from 03presentacionepc where id = '".$id."' "; 
return $arrayquery = mysqli_query($conn,$variablequery); }


public function borra_presentacion($id){ $conn = $this->db(); $variablequery = "delete from 03presentacionepc where id = '".$id."' "; $arrayquery = mysqli_query($conn,$variablequery);
RETURN "ELEMENTO BORRADO"; }





	}



	?>