<?php
    if(!isset($_SESSION)) 
    { 
        session_start(); 
    }

define('__ROOT1__', dirname(dirname(__FILE__)));
error_reporting(E_ALL);
ini_set("display_errors", 1);
include_once (__ROOT1__."/includes/error_reporting.php");
include_once (__ROOT1__."/datosEPC/class.epcinnD.php");

$conexion = NEW accesoclase();


 $MANDA_INFORMACION = $conexion->MANDA_INFORMACION2('NOC_INFORMACION,NCEL_INFORMACION,MAIL_INFORMACION,NEX_INFORMACION,NOC_OBSERVACI0NES',

'INFORMACIÓN DEL CONTACTO,TELÉFONO DIRECTO,EMAIL DE CONTACTO,NÚMERO DE EXTENSIÓN,OBSERVACI0NES DEL CONTACTO', '03datoscontactosempresa', 
" where idRelacion = '".$_SESSION['idlc']."' "/*nuevo*/ );

print_r($MANDA_INFORMACION);
/*$array = $MANDA_INFORMACION['VALOR'];
foreach($array as $etiqueta => $valor){
	
	
	echo '<td>'.$valor.'</td>';
	
	
}
*/
?>