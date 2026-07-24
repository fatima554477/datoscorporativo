	<div id="add_data_Modal" class="modal fade">
 <div class="modal-dialog">
  <div class="modal-content">
   <div class="modal-header">

    <h4 class="modal-title">Detalles</h4>
   </div>
   <div class="modal-body" id="personal_detalles2">

   </div>
   <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
   </div>
  </div>
 </div>
</div>



<div id="dataModal" class="modal fade">
 <div class="modal-dialog modal-lg">
  <div class="modal-content">
   <div class="modal-header">

    <h4 class="modal-title">Detalles</h4>
   </div>
   <div class="modal-body" id="personal_detalles">
    
   </div>
   <div class="modal-footer">
   
   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
   
   </div>
  </div>
 </div>
</div>
	

<!--NUEVO CODIGO BORRAR-->
<div id="dataModal3" class="modal fade">
 <div class="modal-dialog modal-lg">
  <div class="modal-content">
   <div class="modal-header">

    <h4 class="modal-title">Detalles</h4>
   </div>
   <div class="modal-body" id="personal_detalles3">
    ¿ESTÁS SEGURO DE BORRAR ESTE REGISTRO?
   </div>
   <div class="modal-footer">
          <span id="btnYes" class="btn confirm">SI BORRAR</span>	  
   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
   
   </div>
  </div>
 </div>
</div>






<script type="text/javascript">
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
	        $.ajax({
	            type: 'POST',
	            url: 'proveedores/controladorP.php',
	            contentType: false,
	            processData: false,
	            data: form_data,
 beforeSend: function() {
$('#1'+nombre).html('<p style="color:green;">CARGANDO archivo!</p>');
$('#mensajeADJUNTOCOL').html('<p style="color:green;">Actualizado!</p>');
    },				
	            success:function(response) {
if($.trim(response) == 2 ){
$('#1'+nombre).html('<p style="color:red;">Error, archivo diferente a PDF, JPG o GIF.</p>');
$('#'+nombre).val("");
}else{
$('#'+nombre).val(response);
$('#1'+nombre).html('<a target="_blank" href="includes/archivos/'+$.trim(response)+'">Visualizar!</a>');	
}
	            }
	        });
	    }
	}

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
	        $.ajax({
	            type: 'POST',
	            url: 'datosEPC/controladorD.php',
	            contentType: false,
	            processData: false,
	            data: form_data,
 beforeSend: function() {
$('#1'+nombre).html('<p style="color:green;">Cargando archivo!</p>');
$('#mensajeDATOSBANCARIOS').html('<p style="color:green;">Actualizado!</p>');
    },				
	            success:function(response) {
//alert(response);
if($.trim(response) == 2 ){

$('#1'+nombre).html('<p style="color:red;">Error, archivo diferente a PDF, JPG o GIF.</p>');
$('#'+nombre).val("");
}else{
$('#'+nombre).val(response);
$('#1'+nombre).html('<a target="_blank" href="includes/archivos/'+$.trim(response)+'">Visualizar!</a>');	
}

	            }
	        });
	    }
	}
	











	
function getemployee(){
var NOC_INFORMACION1 = $( "#NOC_INFORMACION option:selected" ).val();
var NOC_INFORMACION2 = $( "#NOC_INFORMACION option:selected" ).text();
$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{NOC_INFORMACION1:NOC_INFORMACION1,NOC_INFORMACION2:NOC_INFORMACION2},
beforeSend:function(){
$('#mensajeCORPCONTACTOS').html('cargando');
},
success:function(data){
		$("#obtener_cel").load(location.href + " #obtener_cel");
		$("#obtener_ext").load(location.href + " #obtener_ext");
		$("#obtener_email").load(location.href + " #obtener_email");
$("#mensajeCORPCONTACTOS").html("<span id='ACTUALIZADO' >"+data+"</span>");
	  $("#resetCONTACTO").load(location.href + " #resetCONTACTO"); 	
}
});
}


// Función reutilizable para todos los inputs
function formatearNumeros(input) {
    input.value = input.value
        .replace(/\D/g, '') // Eliminar no números
        .replace(/(\d{2})(?=\d)/g, '$1 '); // Formatear cada 2 dígitos
}

// Aplicar a todos los inputs con la clase 'formato-numero'
document.querySelectorAll('.formato-numero').forEach(input => {
    input.addEventListener('input', function(e) {
        formatearNumeros(e.target);
    });
});




$(document).ready(function(){


                        //*datos de la empresa*//

/*COPIAR AQUI*/
$("#guardarDATOSCORP").click(function(){
	/*nuevo script pbajar archivos y datos*/
	const formData = new FormData($('#DATOSCORP1form')[0]);

	$.ajax({
	    url: 'datosEPC/controladorD.php',
	    type: 'POST',
	    dataType: 'html',
	    data: formData,
	    cache: false,
	    contentType: false,
	    processData: false
	}).done(function(data) {
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){	
			//$('#target1').hide("linear");
			$("#mensajeDATOSCORP")
				.html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
		}else{
			$("#mensajeDATOSCORP")
				.html(data)
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
		}
	})
	.fail(function() {
	    console.log("detect error");
	});
});





//SCRIPT enviar EMAIL
$(document).on('click', '#enviarimaildatosempresa', function(){
var DCORP_ENVIAR_IMAIL = $('#DCORP_ENVIAR_IMAIL').val();

$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{DCORP_ENVIAR_IMAIL:DCORP_ENVIAR_IMAIL},
beforeSend:function(){
$('#mensajeDATOSCORP').html('cargando');
},
success:function(data){
$('#mensajeDATOSCORP').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});



















              //*datos de contacto//

/*PEGAR AQUI*/

$(document).on('click', '.view_datadecontacto', function(){
  //$('#dataModal').modal();
  var personal_id = $(this).attr("id");
  $.ajax({
   url:"datosEPC/VistaPreviaContactosE.php",
   method:"POST",
   data:{personal_id:personal_id},
    beforeSend:function(){  
    $('#mensajeCORPCONTACTOS').html('cargando'); 
    },    
   success:function(data){
    $('#personal_detalles').html(data);
    $('#dataModal').modal('show');
   }
  });
 });

$(document).on('click', '.view_datadecontactoborrar', function(){
  //$('#dataModal').modal();
  var borra_id_CE = $(this).attr("id");
  var borracontactosempresa = "borracontactosempresa";

  //AGREGAR
    $('#personal_detalles3').html();
    $('#dataModal3').modal('show');
  $('#btnYes').click(function() {
  //AGREGAR

  
  $.ajax({
   url:"datosEPC/controladorD.php",
   method:"POST",
   data:{borra_id_CE:borra_id_CE,borracontactosempresa:borracontactosempresa},
   
    beforeSend:function(){  
    $('#mensajeCORPCONTACTOS').html('cargando'); 
    },    
   success:function(data){
	   			$('#dataModal3').modal('hide');	   
			$("#mensajeCORPCONTACTOS").html("<span id='ACTUALIZADO' >"+data+"</span>");			
			$("#reseteate1CONTACTO").load(location.href + " #reseteate1CONTACTO");
   }
  });
  
    //AGREGAR	
	});
  //AGREGAR	 
  
 });



$("#guardarDATOSCONTACTOS").click(function(){
	/*nuevo script para bajar archivos y datos*/
	const formData = new FormData($('#CONTACTOSEMPRESAform')[0]);

	$.ajax({
		url: 'datosEPC/controladorD.php',
		type: 'POST',
		dataType: 'html',
		data: formData,
		cache: false,
		contentType: false,
		processData: false
	})
	.done(function(data) {
		if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {	
			// Refrescar partes de la vista
			$("#reseteate1CONTACTO").load(location.href + " #reseteate1CONTACTO");
			$("#obtener_cel").load(location.href + " #obtener_cel");
			$("#obtener_ext").load(location.href + " #obtener_ext");
			$("#obtener_email").load(location.href + " #obtener_email");

			// Mostrar mensaje
			$("#mensajeCORPCONTACTOS").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

			// Limpiar formulario
			$('#CONTACTOSEMPRESAform')[0].reset();

		} else {
			$("#mensajeCORPCONTACTOS").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
		}
	})
	.fail(function() {
		console.log("detect error");
	});
});




//SCRIPT enviar EMAIL
$(document).on('click', '#enviarimailCONTACTOS', function(){
var CONTACTOS_ENVIAR_IMAIL = $('#CONTACTOS_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_contacto").serialize();



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{CONTACTOS_ENVIAR_IMAIL:CONTACTOS_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajeCORPCONTACTOS').html('cargando');
},
success:function(data){
$('#mensajeCORPCONTACTOS').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});







          //direccion de bodegas//*


/*PEGAR AQUI*/

$("#guardardireccionBODEGAS").click(function () {
    /*nuevo script pbajar archivos y datos*/
    const formData = new FormData($('#BODEGASOFICINASform')[0]);

    $.ajax({
        url: 'datosEPC/controladorD.php',
        type: 'POST',
        dataType: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false
    }).done(function (data) {
        if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {
            $("#mensajeBODEGAS").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

            // Recargar secciones
            $('#resetDirBodega').load(location.href + ' #resetDirBodega');
            $('#resetCATEGORIAS').load(location.href + ' #resetCATEGORIAS');

            // 🔹 Vaciar el formulario completo
            $('#BODEGASOFICINASform')[0].reset();

        } else {
            $("#mensajeBODEGAS")			.html(data)
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
        }
    }).fail(function () {
        console.log("detect error");
    });
});




$(document).on('click', '.view_dataDirBodegamodifica', function(){
var personal_id = $(this).attr('id');
$.ajax({
url:'datosEPC/VistaPreviaDirBodegas.php',
method:'POST',
data:{personal_id:personal_id},
beforeSend:function(){
$('#mensajeBODEGAS').html('cargando');
},
success:function(data){
$('#personal_detalles').html(data);
$('#dataModal').modal('toggle');
}
});
});



$(document).on('click', '.view_dataDirBodegaborrar', function(){
var borra_id_DirBodega = $(this).attr('id');
var borraDirBodegaborrar = 'borraDirBodegaborrar';
$('#personal_detalles3').html();
$('#dataModal3').modal('show');
$('#btnYes').click(function() {
$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{borra_id_DirBodega:borra_id_DirBodega,borraDirBodegaborrar:borraDirBodegaborrar},
beforeSend:function(){
$('#mensajeBODEGAS').html('cargando');
},
success:function(data){
$('#dataModal3').modal('hide');
$('#mensajeBODEGAS').html("<span id='ACTUALIZADO' >"+data+"</span>");
$('#resetDirBodega').load(location.href + ' #resetDirBodega');
}
});
});
});



//SCRIPT enviar EMAIL
$(document).on('click', '#enviarimaildirBODEGAS', function(){
var dirBODEGAS_ENVIAR_IMAIL = $('#dirBODEGAS_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_email_bodega").serialize();



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{dirBODEGAS_ENVIAR_IMAIL:dirBODEGAS_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajeBODEGAS').html('cargando');
},
success:function(data){
$('#mensajeBODEGAS').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});







 //*CONTACTOS DE BODEGAS //*
$("#guardarDATOSCONTACTOSBODE").click(function () {
    /*nuevo script pbajar archivos y datos*/
    const formData = new FormData($('#CONTACTOSBODEEMPRESAform')[0]);

    $.ajax({
        url: 'datosEPC/controladorD.php',
        type: 'POST',
        dataType: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false
    }).done(function (data) {
        if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {

            // Recargar sección
            $('#resetDATOSCONTACTOSBODE').load(location.href + ' #resetDATOSCONTACTOSBODE');

            // Mostrar mensaje
            $("#mensajeBODEGASCONTACTOS").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

            // 🔹 Limpiar formulario completo
            $('#CONTACTOSBODEEMPRESAform')[0].reset();

        } else {
            $("#mensajeBODEGASCONTACTOS").html(data);
        }
    }).fail(function () {
        console.log("detect error");
    });
});






$(document).on('click', '.view_dataDATOSCONTACTOSBODEmodifica', function(){
var personal_id = $(this).attr('id');
$.ajax({
url:'datosEPC/VistaPreviaContactosBodega.php',
method:'POST',
data:{personal_id:personal_id},
beforeSend:function(){
$('#mensajeBODEGASCONTACTOS').html('cargando');
},
success:function(data){
$('#personal_detalles').html(data);
$('#dataModal').modal('toggle');
}
});
});
//borraDATOSCONTACTOSBODE

$(document).on('click', '.view_dataDATOSCONTACTOSBODEborrar', function(){
var borra_id_DATOSCONTACTOSBODE = $(this).attr('id');
var borraDATOSCONTACTOSBODE = 'borraDATOSCONTACTOSBODE';
$('#personal_detalles3').html();
$('#dataModal3').modal('show');
$('#btnYes').click(function() {
$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{borra_id_DATOSCONTACTOSBODE:borra_id_DATOSCONTACTOSBODE,borraDATOSCONTACTOSBODE:borraDATOSCONTACTOSBODE},
beforeSend:function(){
$('#mensajeBODEGASCONTACTOS').html('cargando');
},
success:function(data){
$('#dataModal3').modal('hide');
$('#mensajeBODEGASCONTACTOS').html("<span id='ACTUALIZADO' >"+data+"</span>");
$('#resetDATOSCONTACTOSBODE').load(location.href + ' #resetDATOSCONTACTOSBODE');
}
});
});
});



//SCRIPT enviar EMAIL
$(document).on('click', '#enviarimailCONTBODEga', function(){
var CONTBODE_ENVIAR_IMAIL = $('#CONTBODE_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_contacbodega").serialize();



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{CONTBODE_ENVIAR_IMAIL:CONTBODE_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajeBODEGASCONTACTOS').html('cargando');
},
success:function(data){
$('#mensajeBODEGASCONTACTOS').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});


















   //*INFORMACION FISCAL DE LAS EMPRESAS //*

$("#guardarinformacionfiscal").click(function(){
	/*nuevo script pbajar archivos y datos*/
//const formData = new FormData($('#INFORMACIONFISCALform')[0]);
$.ajax({
    url: 'datosEPC/controladorD.php',
    type: 'POST', 
	data:$('#INFORMACIONFISCALform').serialize()
}).done(function(data) {
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){	
			/*$("#resetdocs_info_fiscal").load(location.href + " #resetdocs_info_fiscal");	*/
			$("#mensajeINFORMACIONFISCAL").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
			}else{
			$("#mensajeINFORMACIONFISCAL").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
		}
})
.fail(function() {
    console.log("detect error");
});
});




/*$(document).on('click', '.view_datadocsinfofiscalmodifica', function(){
var personal_id = $(this).attr('id');
$.ajax({
url:'datosEPC/VistaPreviaInfoFiscal.php',
method:'POST',
data:{personal_id:personal_id},
beforeSend:function(){
$('#mensajeINFORMACIONFISCAL').html('cargando');
},
success:function(data){
$('#personal_detalles').html(data);
$('#dataModal').modal('toggle');
}
});
});*/


/*
$(document).on('click', '.view_datadocsinfofiscalborrar', function(){
  //$('#dataModal').modal();
  var borra_id_docsinfofiscal = $(this).attr("id");
  var borradocsinfofiscal = "borradocsinfofiscal";
  //AGREGAR
    $('#personal_detalles3').html();
    $('#dataModal3').modal('show');
  $('#btnYes').click(function() {
  //AGREGAR
  $.ajax({
   url:"datosEPC/controladorD.php",
   method:"POST",
   data:{borra_id_docsinfofiscal:borra_id_docsinfofiscal,borradocsinfofiscal:borradocsinfofiscal},
   
    beforeSend:function(){  
    $('#mensajeINFORMACIONFISCAL').html('cargando'); 
    },    
   success:function(data){
	   			$('#dataModal3').modal('hide');	   
			$("#mensajeINFORMACIONFISCAL").html("<span id='ACTUALIZADO' >"+data+"</span>");			
			$("#resetdocs_info_fiscal").load(location.href + " #resetdocs_info_fiscal");
   }
  });
    //AGREGAR	
	});
  //AGREGAR	 
 });
*/


//SCRIPT enviar EMAIL
/*$(document).on('click', '#enviari_email_infofiscaladj', function(){
var infofiscaladj_ENVIAR_IMAIL = $('#infofiscaladj_ENVIAR_IMAIL').val();

$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{infofiscaladj_ENVIAR_IMAIL:infofiscaladj_ENVIAR_IMAIL},
beforeSend:function(){
$('#mensajeINFORMACIONFISCAL').html('cargando');
},
success:function(data){
$('#mensajeINFORMACIONFISCAL').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});*/



$(document).on('click', '#enviari_email_infofiscaladj', function(){
	
var infofiscaladj_ENVIAR_IMAIL2 = $('#infofiscaladj_ENVIAR_IMAIL').val();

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
$('#mensajeINFORMACIONFISCAL').html('cargando');
},
success:function(data){
$('#mensajeINFORMACIONFISCAL').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});



































             //*productos y servicios//*


$("#guardarserviciosproducto").click(function () {
    /*nuevo script pbajar archivos y datos*/
    const formData = new FormData($('#PRODUCTOSERVICIOform')[0]);

    $.ajax({
        url: 'datosEPC/controladorD.php',
        type: 'POST',
        dataType: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false
    }).done(function (data) {
        if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {
            
            // Ocultar sección
            $('#target').hide("linear");

            // Mostrar mensaje
            $("#mensajePRODUCTOSERVICIO").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

            // Recargar área
            $("#resetProdServ").load(location.href + " #resetProdServ");

            // 🔹 Limpiar formulario completo
            $('#PRODUCTOSERVICIOform')[0].reset();

        } else {
            $("#mensajePRODUCTOSERVICIO").html(data);
        }
    }).fail(function () {
        console.log("detect error");
    });
});




$(document).on('click', '.view_dataPSsmodifica', function(){
var personal_id = $(this).attr('id');
$.ajax({
url:'datosEPC/VistaPreviaProductosServicios.php',
method:'POST',
data:{personal_id:personal_id},
beforeSend:function(){
$('#mensajePRODUCTOSERVICIO').html('cargando');
},
success:function(data){
$('#personal_detalles').html(data);
$('#dataModal').modal('toggle');
}
});
});




$(document).on('click', '.view_dataPSsborrar', function(){
  //$('#dataModal').modal();
  var borra_id_PS = $(this).attr("id");
  var borraPRODUCTOSSERV = "borraPRODUCTOSSERV";
  //AGREGAR
    $('#personal_detalles3').html();
    $('#dataModal3').modal('show');
  $('#btnYes').click(function() {
  //AGREGAR
  $.ajax({
   url:"datosEPC/controladorD.php",
   method:"POST",
   data:{borra_id_PS:borra_id_PS,borraPRODUCTOSSERV:borraPRODUCTOSSERV},
   
    beforeSend:function(){  
    $('#mensajePRODUCTOSERVICIO').html('cargando'); 
    },    
   success:function(data){
	   			$('#dataModal3').modal('hide');	   
			$("#mensajePRODUCTOSERVICIO").html("<span id='ACTUALIZADO' >"+data+"</span>");			
			$("#resetProdServ").load(location.href + " #resetProdServ");
   }
  });
    //AGREGAR	
	});
  //AGREGAR	 
 });

//SCRIPT enviar EMAIL
$(document).on('click', '#enviar_email_servicios', function(){
var pSERVICIOS_ENVIAR_IMAIL = $('#pSERVICIOS_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_serviproduc").serialize();



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{pSERVICIOS_ENVIAR_IMAIL:pSERVICIOS_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajePRODUCTOSERVICIO').html('cargando');
},
success:function(data){
$('#mensajePRODUCTOSERVICIO').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});








             //* RECIBOS COPROBANTES O FACTURAS  de las empresas//*


$("#guardardatosRECIBOS").click(function () {
    /*nuevo script pbajar archivos y datos*/
    const formData = new FormData($('#DOCURECIBOSform')[0]);

    $.ajax({
        url: 'datosEPC/controladorD.php',
        type: 'POST',
        dataType: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false
    }).done(function (data) {
        if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {
            
            // Recargar la sección
            $('#resetRECIBOSCYF').load(location.href + ' #resetRECIBOSCYF');
            
            // Mostrar mensaje
            $("#mensajeDOCURECIBOS").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
            
            // 🔹 Limpiar el formulario
            $('#DOCURECIBOSform')[0].reset();

        } else {
            $("#mensajeDOCURECIBOS").html(data)
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
        }
    }).fail(function () {
        console.log("detect error");
    });
});


  
//DOCURECIBOSform
$(document).on('click', '.view_dataRECIBOSCYFmodifica', function(){
var personal_id = $(this).attr('id');
$.ajax({
url:'datosEPC/VistaPreviaRecibosComprobantesFacturas.php',
method:'POST',
data:{personal_id:personal_id},
beforeSend:function(){
$('#mensajeDOCURECIBOS').html('cargando');
},
success:function(data){
$('#personal_detalles').html(data);
$('#dataModal').modal('toggle');
}
});
});




$(document).on('click', '.view_dataRECIBOSCYFborrar', function(){
var borra_id_RECIBOSCYF = $(this).attr('id');
var borraRECIBOSCYF = 'borraRECIBOSCYF';
$('#personal_detalles3').html();
$('#dataModal3').modal('show');
$('#btnYes').click(function() {
$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{borra_id_RECIBOSCYF:borra_id_RECIBOSCYF,borraRECIBOSCYF:borraRECIBOSCYF},
beforeSend:function(){
$('#mensajeDOCURECIBOS').html('cargando');
},
success:function(data){
$('#dataModal3').modal('hide');
$('#mensajeDOCURECIBOS').html("<span id='ACTUALIZADO' >"+data+"</span>");
$('#resetRECIBOSCYF').load(location.href + ' #resetRECIBOSCYF');
}
});
});
});





//SCRIPT enviar EMAIL
$(document).on('click', '#enviar_email_recibos_facturas', function(){
var RECIBOScf_ENVIAR_IMAIL = $('#RECIBOScf_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_recicomprofactu").serialize();  enviar_email_recibos_facturas



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{RECIBOScf_ENVIAR_IMAIL:RECIBOScf_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajeDOCURECIBOS').html('cargando');
},
success:function(data){
$('#mensajeDOCURECIBOS').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});






             //* docuentos clasificados de las empresas//*


$("#guardardatosclasificados").click(function () {
    /*nuevo script pbajar archivos y datos*/
    const formData = new FormData($('#DOCUCLASIFform')[0]);

    $.ajax({
        url: 'datosEPC/controladorD.php',
        type: 'POST',
        dataType: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false
    }).done(function (data) {
        if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {
            
            // Recargar la sección
            $("#resetDOCUCLASIF").load(location.href + " #resetDOCUCLASIF");

            // Mostrar mensaje
            $("#mensajeDOCUCLASIF").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

            // 🔹 Limpiar formulario
            $('#DOCUCLASIFform')[0].reset();

        } else {
            $("#mensajeDOCUCLASIF").html(data)
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
        }
    }).fail(function () {
        console.log("detect error");
    });
});






$(document).on('click', '.view_datadocuclasificadosmodifica', function(){
var personal_id = $(this).attr('id');
$.ajax({
url:'datosEPC/VistaPreviaDocumentosClasificados.php',
method:'POST',
data:{personal_id:personal_id},
beforeSend:function(){
$('#mensajeDOCUCLASIF').html('cargando');
},
success:function(data){
$('#personal_detalles').html(data);
$('#dataModal').modal('toggle');
}
});
});



$(document).on('click', '.view_datadocuclasificadosborrar', function(){
var borra_id_docuclasificados = $(this).attr('id');
var borradocuclasificados = 'borradocuclasificados';
$('#personal_detalles3').html();
$('#dataModal3').modal('show');
$('#btnYes').click(function() {
$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{borra_id_docuclasificados:borra_id_docuclasificados,borradocuclasificados:borradocuclasificados},
beforeSend:function(){
$('#mensajeDOCUCLASIF').html('cargando');
},
success:function(data){
$('#dataModal3').modal('hide');
$('#mensajeDOCUCLASIF').html("<span id='ACTUALIZADO' >"+data+"</span>");
$('#resetDOCUCLASIF').load(location.href + ' #resetDOCUCLASIF');
}
});
});
});


//SCRIPT enviar EMAIL
$(document).on('click', '#enviar_email_docuclasif', function(){
var docuclasif_ENVIAR_IMAIL = $('#docuclasif_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_documentosclasi").serialize();  



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{docuclasif_ENVIAR_IMAIL:docuclasif_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajeDOCUCLASIF').html('cargando');
},
success:function(data){
$('#mensajeDOCUCLASIF').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});




             //*datos legales  de la empresa//*


$("#guardardatoslegales").click(function(){
	/*nuevo script pbajar archivos y datos*/
const formData = new FormData($('#DATOSLEGALESform')[0]);

$.ajax({
    url: 'datosEPC/controladorD.php',
    type: 'POST',
    dataType: 'html',
    data: formData,
    cache: false,
    contentType: false,
    processData: false
}).done(function(data) {
		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){	
			$('#target11').hide("linear");
			$("#mensajedatoslegales").html("<span id='ACTUALIZADO' >"+data+"</span>");
			}else{
			$("#mensajedatoslegales").html(data);
		}
})
.fail(function() {
    console.log("detect error");
});
});





//SCRIPT enviar EMAIL
$(document).on('click', '#enviar_email_datoslegales', function(){
var legales_ENVIAR_IMAIL = $('#legales_ENVIAR_IMAIL').val();

$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{legales_ENVIAR_IMAIL:legales_ENVIAR_IMAIL},
beforeSend:function(){
$('#mensajedatoslegales').html('cargando');
},
success:function(data){
$('#mensajedatoslegales').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});










             //* DATOS BANCARIOS DE LA EMPRESA//*

$("#guardardatosbancarios").click(function () {
    /*nuevo script pbajar archivos y datos*/
    const formData = new FormData($('#DATOSBANCARIOSform')[0]);

    $.ajax({
        url: 'datosEPC/controladorD.php',
        type: 'POST',
        dataType: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false
    }).done(function (data) {
        if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {
            
            // Ocultar sección
            $('#target9').hide("linear");

            // Mostrar mensaje
            $("#mensajeDATOSBANCARIOS").html("<span id='ACTUALIZADO'>" + data + "</span>").fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

            // Recargar área
            $('#resetDatosBancarios').load(location.href + ' #resetDatosBancarios');

            // 🔹 Limpiar formulario
            $('#DATOSBANCARIOSform')[0].reset();

        } else {
            $("#mensajeDATOSBANCARIOS").html(data).fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
        }
    }).fail(function () {
        console.log("detect error");
    });
});






$(document).on('click', '.view_dataDATOSBanmodifica', function(){
var personal_id = $(this).attr('id');
$.ajax({
url:'datosEPC/VistaPreviaDatosBancarios.php',
method:'POST',
data:{personal_id:personal_id},
beforeSend:function(){
$('#mensajeDATOSBANCARIOS').html('cargando');
},
success:function(data){
$('#personal_detalles').html(data);
$('#dataModal').modal('toggle');
}
});
});


$(document).on('click', '.view_dataDATOSBanborrar', function(){
var borra_id_DatosBan = $(this).attr('id');
var borraDatosBan = 'borraDatosBan';
$('#personal_detalles3').html();
$('#dataModal3').modal('show');
$('#btnYes').click(function() {
$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{borra_id_DatosBan:borra_id_DatosBan,borraDatosBan:borraDatosBan},
beforeSend:function(){
$('#mensajeDATOSBANCARIOS').html('cargando');
},
success:function(data){
$('#dataModal3').modal('hide');
$('#mensajeDATOSBANCARIOS').html("<span id='ACTUALIZADO' >"+data+"</span>");
$('#resetDatosBancarios').load(location.href + ' #resetDatosBancarios');
}
});
});
});


//SCRIPT enviar EMAIL
$(document).on('click', '#enviar_email_datosbancarios', function(){
var bancarios_ENVIAR_IMAIL = $('#bancarios_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_bancadatos").serialize();  



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{bancarios_ENVIAR_IMAIL:bancarios_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajeDATOSBANCARIOS').html('cargando');
},
success:function(data){
$('#mensajeDATOSBANCARIOS').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});





             //* REFERENCIAS COMERCIALES DE LA EMPRESA//*
$("#guardardatosreferencias").click(function () {
    /*nuevo script pbajar archivos y datos*/
    const formData = new FormData($('#REFERENCIASCform')[0]);

    $.ajax({
        url: 'datosEPC/controladorD.php',
        type: 'POST',
        dataType: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false
    }).done(function (data) {
        if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {
            
            // Ocultar sección
            $('#target10').hide("linear");

            // Mostrar mensaje
            $("#mensajeREFERENCIAS").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

            // Recargar área
            $('#resetreferencias').load(location.href + ' #resetreferencias');

            // 🔹 Limpiar formulario
            $('#REFERENCIASCform')[0].reset();

        } else {
            $("#mensajeREFERENCIAS").html(data)
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();
        }
    }).fail(function () {
        console.log("detect error");
    });
});






$(document).on('click', '.view_datadatosreferenciasmodifica', function(){
var personal_id = $(this).attr('id');
$.ajax({
url:'datosEPC/VistaPreviaReferenciasComerciales.php',
method:'POST',
data:{personal_id:personal_id},
beforeSend:function(){
$('#mensajeREFERENCIAS').html('cargando');
},
success:function(data){
$('#personal_detalles').html(data);
$('#dataModal').modal('toggle');
}
});
});


$(document).on('click', '.view_datareferenciasborrar', function(){
var borra_id_rencias = $(this).attr('id');
var borrareferencias = 'borrareferencias';
$('#personal_detalles3').html();
$('#dataModal3').modal('show');
$('#btnYes').click(function() {
$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
data:{borrareferencias:borrareferencias,borra_id_rencias:borra_id_rencias},
beforeSend:function(){
$('#mensajeREFERENCIAS').html('cargando');
},
success:function(data){
$('#dataModal3').modal('hide');
$('#mensajeREFERENCIAS').html("<span id='ACTUALIZADO' >"+data+"</span>");
$('#resetreferencias').load(location.href + ' #resetreferencias');
}
});
});
});


//SCRIPT enviar EMAIL
$(document).on('click', '#enviar_EMAIL_datosreferencias', function(){
var referencias_ENVIAR_IMAIL = $('#referencias_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_comereferencias").serialize();  



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{referencias_ENVIAR_IMAIL:referencias_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajeREFERENCIAS').html('cargando');
},
success:function(data){
$('#mensajeREFERENCIAS').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});



////////////////////////////////////////PRESENTACIONES///////////////////////////////////



$("#guardapresentacion").click(function(){
  const formData = new FormData($('#PRESENTACIONESform')[0]);

  $.ajax({
    url: 'datosEPC/controladorD.php',
    type: 'POST',
    dataType: 'html',
    data: formData,
    cache: false,
    contentType: false,
    processData: false,

    beforeSend: function(){  
      $('#mensajePRESENTACIONES').html('cargando'); 
    },    

    success: function(data){
      // Refrescar contenedor
      $("#resetpresentacion").load(location.href + " #resetpresentacion");	

      // Mostrar mensaje
      $("#mensajePRESENTACIONES").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

      // Limpiar formulario
      $('#PRESENTACIONESform')[0].reset();
    }
  });
});




$(document).on('click', '.view_dataPRESENTACIONES', function(){
  //$('#dataModal').modal();
  var personal_id = $(this).attr("id");
  $.ajax({
   url:"datosEPC/VistaPreviapresen.php",
   method:"POST",
   data:{personal_id:personal_id},
    beforeSend:function(){  
    $('#mensajePRESENTACIONES').html('CARGANDO'); 
    },    
   success:function(data){
    $('#personal_detalles').html(data);
    $('#dataModal').modal('show');
   }
  });
 });

$(document).on('click', '.view_dataPRESENTACIONESsborrar', function(){

  var borra_id_PRE = $(this).attr("id");
  var borra_presentacion = "borra_presentacion";

  //AGREGAR
    $('#personal_detalles3').html();
    $('#dataModal3').modal('show');
  $('#btnYes').click(function() {
  //AGREGAR

  
  $.ajax({
   url: 'datosEPC/controladorD.php',
   method:"POST",
   data:{borra_id_PRE:borra_id_PRE,borra_presentacion:borra_presentacion},
   
    beforeSend:function(){  
    $('#mensajePRESENTACIONES').html('CARGANDO'); 
    },    
   success:function(data){
	   			$('#dataModal3').modal('hide');	   
			$("#mensajePRESENTACIONES").html("<span id='ACTUALIZADO' >"+data+"</span>");			
			$("#resetpresentacion").load(location.href + " #resetpresentacion");
   }
  });
  
    //AGREGAR	
	});
  //AGREGAR	 
  
 });	

$(document).on('click', '#enviar_email_presentacion', function(){
var presentacion_ENVIAR_IMAIL = $('#presentacion_ENVIAR_IMAIL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_presentacion").serialize();



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{presentacion_ENVIAR_IMAIL:presentacion_ENVIAR_IMAIL},


beforeSend:function(){
$('#mensajePRESENTACIONES').html('cargando');
},
success:function(data){
$('#mensajePRESENTACIONES').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});

/////////////////////////////////////////////////////////////////////////////////////////////////////////////
         //NUEVO DOCUMENTO //


$(document).on('click', '.view_dataNUEVOdocumento', function(){
  //$('#dataModal').modal();
  var personal_id = $(this).attr("id");
  $.ajax({
   url:"datosEPC/VistaPreviaNUEVODOCU.php",
   method:"POST",
   data:{personal_id:personal_id},
    beforeSend:function(){  
    $('#mensajeDOCUnuevo').html('CARGANDO'); 
    },    
   success:function(data){
    $('#personal_detalles').html(data);
    $('#dataModal').modal('show');
   }
  });
 });

$(document).on('click', '.view_databorraNUEVOdocumento', function(){

  var borra_id_NUEVOD = $(this).attr("id");
  var BORRARNUEVOFISCAL = "BORRARNUEVOFISCAL";

  //AGREGAR
    $('#personal_detalles3').html();
    $('#dataModal3').modal('show');
  $('#btnYes').click(function() {
  //AGREGAR

  
  $.ajax({
url:'datosEPC/controladorD.php',
   method:"POST",
   data:{borra_id_NUEVOD:borra_id_NUEVOD,BORRARNUEVOFISCAL:BORRARNUEVOFISCAL},
   
    beforeSend:function(){  
    $('#mensajeDOCUnuevo').html('CARGANDO'); 
    },    
   success:function(data){
	   			$('#dataModal3').modal('hide');	   
			$("#mensajeDOCUnuevo").html("<span id='ACTUALIZADO' >"+data+"</span>");			
			$("#reseteateNUEVO").load(location.href + " #reseteateNUEVO");
   }
  });
  
    //AGREGAR	
	});
  //AGREGAR	 
  
 });


$("#enviarNUEVOdocu").click(function(){

const formData = new FormData($('#DOCUMENTONUEVOform')[0]);

$.ajax({
url:'datosEPC/controladorD.php',
    type: 'POST',
    dataType: 'html',
    data: formData,
    cache: false,
    contentType: false,
    processData: false
}).done(function(data) {

		if($.trim(data)=='Ingresado' || $.trim(data)=='Actualizado'){	

			$("#documentoslegales1a12").load(location.href + " #documentoslegales1a12");
			$("#reseteateNUEVO").load(location.href + " #reseteateNUEVO");			
			$("#mensajeDOCUnuevo").html("<span id='ACTUALIZADO' >"+data+"</span>");
			}else{
			$("#mensajeDOCUnuevo").html(data);
		}
})
.fail(function() {
    console.log("detect error");
});
});



//*DOCUMENTOS FISCALES DEL PROVEEDOR*/ 



/*PEGAR AQUI*/

$(document).on('click', '.view_datadocufiscalmodifica', function(){
  //$('#dataModal').modal();
  var personal_id = $(this).attr("id");
  $.ajax({
   url:"datosEPC/VistaPreviaDOCUMENTOfiscal.php",
   method:"POST",
   data:{personal_id:personal_id},
    beforeSend:function(){  
    $('#mensajeDOCUFISCAL').html('CARGANDO'); 
    },    
   success:function(data){
    $('#personal_detalles').html(data);
    $('#dataModal').modal('show');
   }
  });
 });

$(document).on('click', '.view_datadocufiscalborrar', function(){
  //$('#dataModal').modal();
  var borra_id_FISCAL = $(this).attr("id");
  var borradocufiscal = "borradocufiscal";

  //AGREGAR
    $('#personal_detalles3').html();
    $('#dataModal3').modal('show');
  $('#btnYes').click(function() {
  //AGREGAR

  
  $.ajax({
 url:'datosEPC/controladorD.php',
   method:"POST",
   data:{borra_id_FISCAL:borra_id_FISCAL,borradocufiscal:borradocufiscal},
   
    beforeSend:function(){  
    $('#mensajeDOCUFISCAL').html('CARGANDO'); 
    },    
   success:function(data){
	   			$('#dataModal3').modal('hide');	   
			$("#mensajeDOCUFISCAL").html("<span id='ACTUALIZADO' >"+data+"</span>");			
			$("#resetedocufiscal").load(location.href + " #resetedocufiscal");
   }
  });
    //AGREGAR	
	});
  //AGREGAR	 
  
 });



$("#enviarDOCUMENTOSFISCALES").click(function () {
    /*nuevo script pbajar archivos y datos*/
    const formData = new FormData($('#DOCUFISCALform')[0]);

    $.ajax({
        url: 'datosEPC/controladorD.php',
        type: 'POST',
        dataType: 'html',
        data: formData,
        cache: false,
        contentType: false,
        processData: false
    }).done(function (data) {

        if ($.trim(data) == 'Ingresado' || $.trim(data) == 'Actualizado') {

            // Recargar sección
            $("#resetedocufiscal").load(location.href + " #resetedocufiscal");

            // Mostrar mensaje
            $("#mensajeDOCUFISCAL").html("<span id='ACTUALIZADO' >"+data+"</span>")
				.fadeIn()
				.delay(2000)   // 2 segundos
				.fadeOut();

            // 🔹 Vaciar formulario
            $('#DOCUFISCALform')[0].reset();

        } else {
            $("#mensajeDOCUFISCAL").html(data);
        }
    }).fail(function () {
        console.log("detect error");
    });
});


//SCRIPT enviar EMAIL //
$(document).on('click', '#enviar_email_DOCUFISCAL', function(){
var ENVIAR_EMAIL_DOCUFISCAL = $('#ENVIAR_EMAIL_DOCUFISCAL').val();


        var myCheckboxes = new Array();
        $("input:checked").each(function() {
           myCheckboxes.push($(this).val());
        });
var dataString = $("#form_emai_docuFISCAL").serialize();



$.ajax({
url:'datosEPC/controladorD.php',
method:'POST',
dataType: 'html',

data: dataString+{ENVIAR_EMAIL_DOCUFISCAL:ENVIAR_EMAIL_DOCUFISCAL},


beforeSend:function(){
$('#mensajeDOCUFISCAL').html('CARGANDO');
},
success:function(data){
$('#mensajeDOCUFISCAL').html("<span id='ACTUALIZADO' >"+data+"</span>");

}
});
});






			$('#target1').hide("linear");
			$('#target2').hide("linear");
			$('#target3').hide("linear");
			$('#target4').hide("linear");
			$('#target5').hide("linear");
			$('#target6').hide("linear");
			$('#target7').hide("linear");
			$('#target8').hide("linear");
			$('#target9').hide("linear");
			$('#target10').hide("linear");
			$('#target11').hide("linear");
			$('#target12').hide("linear");
			$('#target13').hide("linear");
			$('#target14').hide("linear");
			$('#target15').hide("linear");
			$('#target16').hide("linear");
			$('#target17').hide("linear");
			$('#target18').hide("linear");
			$('#target19').hide("linear");
			$('#target20').hide("linear");
			$('#target21').hide("linear");
			$('#target22').hide("linear");
			$('#target23').hide("linear");
			$('#target24').hide("linear");
			$('#target25').hide("linear");
			$('#target26').hide("linear");
			$('#target27').hide("linear");
			$('#target28').hide("linear");
			$('#target29').hide("linear");
			$('#target30').hide("linear");
			$('#target31').hide("linear");
			$('#target32').hide("linear");
			$('#target33').hide("linear");
			$('#target34').hide("linear");
			$('#target35').hide("linear");
			$('#target35').hide("linear");
			$('#target37').hide("linear");
			$('#target38').hide("linear");
			$('#target39').hide("linear");
			$('#target40').hide("linear");
			$('#target41').hide("linear");
			$('#target42').hide("linear");
			$('#target43').hide("linear");
			$('#target44').hide("linear");
			$('#target45').hide("linear");
			$('#targetVIDEO').hide("linear");
			
			$("#mostrar1").click(function(){
				$('#target1').show("swing");
		 	});
			$("#ocultar1").click(function(){
				$('#target1').hide("linear");
			});
			$("#mostrar2").click(function(){
				$('#target2').show("swing");
		 	});
			$("#ocultar2").click(function(){
				$('#target2').hide("linear");
			});
			$("#mostrar3").click(function(){
				$('#target3').show("swing");
		 	});
			$("#ocultar3").click(function(){
				$('#target3').hide("linear");
			});
			$("#mostrar4").click(function(){
				$('#target4').show("swing");
		 	});
			$("#ocultar4").click(function(){
				$('#target4').hide("linear");
			});
			$("#mostrar5").click(function(){
				$('#target5').show("swing");
		 	});
			$("#ocultar5").click(function(){
				$('#target5').hide("linear");
			});
			$("#mostrar6").click(function(){
				$('#target6').show("swing");
		 	});
			$("#ocultar6").click(function(){
				$('#target6').hide("linear");
			});
			$("#mostrar7").click(function(){
				$('#target7').show("swing");
		 	});
			$("#ocultar7").click(function(){
				$('#target7').hide("linear");
			});
			$("#mostrar8").click(function(){
				$('#target8').show("swing");
		 	});
			$("#ocultar8").click(function(){
				$('#target8').hide("linear");
			});
			$("#mostrar9").click(function(){
				$('#target9').show("swing");
		 	});
			$("#ocultar9").click(function(){
				$('#target9').hide("linear");
			});
			$("#mostrar10").click(function(){
				$('#target10').show("swing");
		 	});
			$("#ocultar10").click(function(){
				$('#target10').hide("linear");
			});
			$("#mostrar11").click(function(){
				$('#target11').show("swing");
		 	});
			$("#ocultar11").click(function(){
				$('#target11').hide("linear");
			});
			$("#mostrar12").click(function(){
				$('#target12').show("swing");
		 	});
			$("#ocultar12").click(function(){
				$('#target12').hide("linear");
			});
			$("#mostrar13").click(function(){
				$('#target13').show("swing");
		 	});
			$("#ocultar13").click(function(){
				$('#target13').hide("linear");
			});

			$("#mostrar14").click(function(){
				$('#target14').show("swing");
		 	});
			$("#ocultar14").click(function(){
				$('#target14').hide("linear");
			});
			
			$("#mostrar15").click(function(){
				$('#target15').show("swing");
		 	});
			$("#ocultar15").click(function(){
				$('#target15').hide("linear");
			});
				$("#mostrar16").click(function(){
				$('#target16').show("swing");
		 	});
			$("#ocultar16").click(function(){
				$('#target16').hide("linear");
			});
				$("#mostrar17").click(function(){
				$('#target17').show("swing");
		 	});
			$("#ocultar17").click(function(){
				$('#target17').hide("linear");
			});
				$("#mostrar18").click(function(){
				$('#target18').show("swing");
		 	});
			$("#ocultar18").click(function(){
				$('#target18').hide("linear");
			});
				$("#mostrar19").click(function(){
				$('#target19').show("swing");
		 	});
			$("#ocultar19").click(function(){
				$('#target19').hide("linear");
			});
				$("#mostrar20").click(function(){
				$('#target20').show("swing");
		 	});
			$("#ocultar20").click(function(){
				$('#target20').hide("linear");
				
			});
					$("#mostrar21").click(function(){
				$('#target21').show("swing");
		 	});
			$("#ocultar21").click(function(){
				$('#target21').hide("linear");
				
			});
					$("#mostrar22").click(function(){
				$('#target22').show("swing");
		 	});
			$("#ocultar22").click(function(){
				$('#target22').hide("linear");
				
			});
					$("#mostrar23").click(function(){
				$('#target23').show("swing");
		 	});
			$("#ocultar23").click(function(){
				$('#target23').hide("linear");
				
			});
					$("#mostrar24").click(function(){
				$('#target24').show("swing");
		 	});
			$("#ocultar24").click(function(){
				$('#target24').hide("linear");
				
			});
					$("#mostrar25").click(function(){
				$('#target25').show("swing");
		 	});
			$("#ocultar25").click(function(){
				$('#target25').hide("linear");
				
			});
					$("#mostrar26").click(function(){
				$('#target26').show("swing");
		 	});
			$("#ocultar26").click(function(){
				$('#target26').hide("linear");
				
			});
					$("#mostrar27").click(function(){
				$('#target27').show("swing");
		 	});
			$("#ocultar27").click(function(){
				$('#target27').hide("linear");
				
			});
					$("#mostrar28").click(function(){
				$('#target28').show("swing");
		 	});
			$("#ocultar28").click(function(){
				$('#target28').hide("linear");
				
			});
					$("#mostrar29").click(function(){
				$('#target29').show("swing");
		 	});
			$("#ocultar29").click(function(){
				$('#target29').hide("linear");
				
			});
					$("#mostrar30").click(function(){
				$('#target30').show("swing");
		 	});
			$("#ocultar30").click(function(){
				$('#target30').hide("linear");
				
			});
					$("#mostrar31").click(function(){
				$('#target31').show("swing");
		 	});
			$("#ocultar31").click(function(){
				$('#target31').hide("linear");
				
			});
					$("#mostrar32").click(function(){
				$('#target32').show("swing");
		 	});
			$("#ocultar32").click(function(){
				$('#target32').hide("linear");
				
			});
					$("#mostrar303").click(function(){
				$('#target33').show("swing");
		 	});
			$("#ocultar33").click(function(){
				$('#target33').hide("linear");
				
			});
					$("#mostrar34").click(function(){
				$('#target34').show("swing");
		 	});
			$("#ocultar34").click(function(){
				$('#target34').hide("linear");
				
			});
					$("#mostrar35").click(function(){
				$('#target35').show("swing");
		 	});
			$("#ocultar35").click(function(){
				$('#target35').hide("linear");
				
			});
					$("#mostrar36").click(function(){
				$('#target36').show("swing");
		 	});
			$("#ocultar36").click(function(){
				$('#target36').hide("linear");
				
			});
					$("#mostrar37").click(function(){
				$('#target37').show("swing");
		 	});
			$("#ocultar37").click(function(){
				$('#target37').hide("linear");
				
			});
					$("#mostrar38").click(function(){
				$('#target38').show("swing");
		 	});
			$("#ocultar38").click(function(){
				$('#target38').hide("linear");
				
			});
					$("#mostrar39").click(function(){
				$('#target39').show("swing");
		 	});
			$("#ocultar39").click(function(){
				$('#target39').hide("linear");
				
			});
					$("#mostrar40").click(function(){
				$('#target40').show("swing");
		 	});
			$("#ocultar40").click(function(){
				$('#target40').hide("linear");
				
			});
  					$("#mostrar45").click(function(){
				$('#target45').show("swing");
		 	});
			$("#ocultar45").click(function(){
				$('#target45').hide("linear");
				
			});     

			$("#mostrarVIDEO").click(function(){
				$('#targetVIDEO').show("swing");
		 	});
			$("#ocultarVIDEO").click(function(){
				$('#targetVIDEO').hide("linear");
			});

			$("#mostrartodos").click(function(){
		
				$('#target1').show("swing");
				$('#target2').show("swing");
				$('#target3').show("swing");
				$('#target4').show("swing");
				$('#target5').show("swing");
				$('#target6').show("swing");
				$('#target7').show("swing");
				$('#target8').show("swing");
				$('#target9').show("swing");
				$('#target10').show("swing");
				$('#target11').show("swing");
				$('#target12').show("swing");
				$('#target13').show("swing");
				$('#target14').show("swing");
				$('#target15').show("swing");
				$('#target16').show("swing");
				$('#target17').show("swing");
				$('#target18').show("swing");
				$('#target19').show("swing");
				$('#target20').show("swing");
				$('#target21').show("swing");
				$('#target22').show("swing");
				$('#target23').show("swing");
				$('#target24').show("swing");
				$('#target25').show("swing");
				$('#target26').show("swing");
				$('#target27').show("swing");
				$('#target28').show("swing");
				$('#target29').show("swing");
				$('#target30').show("swing");
				$('#target31').show("swing");
				$('#target32').show("swing");
				$('#target33').show("swing");
				$('#target34').show("swing");
				$('#target35').show("swing");
				$('#target36').show("swing");
				$('#target37').show("swing");
				$('#target38').show("swing");
				$('#target39').show("swing");
				$('#target40').show("swing");
				$('#target41').show("swing");
				$('#target42').show("swing");
				$('#target43').show("swing");
				$('#target44').show("swing");
				$('#target45').show("swing");
				$('#targetVIDEO').show("swing");
		 	});
			
			$("#ocultartodos").click(function(){
				
				$('#target1').hide("swing");
				$('#target2').hide("swing");
				$('#target3').hide("swing");
				$('#target4').hide("swing");
				$('#target5').hide("swing");
				$('#target6').hide("swing");
				$('#target7').hide("swing");
				$('#target8').hide("swing");
				$('#target9').hide("swing");
				$('#target10').hide("swing");
				$('#target11').hide("swing");
				$('#target12').hide("swing");
				$('#target13').hide("swing");
				$('#target14').hide("swing");
				$('#target15').hide("swing");
				$('#target16').hide("swing");
				$('#target17').hide("swing");
				$('#target18').hide("swing");
				$('#target19').hide("swing");
				$('#target20').hide("swing");
				$('#target21').hide("swing");
				$('#target22').hide("swing");
				$('#target23').hide("swing");
				$('#target24').hide("swing");
				$('#target25').hide("swing");
				$('#target26').hide("swing");
				$('#target27').hide("swing");
				$('#target28').hide("swing");
				$('#target29').hide("swing");
				$('#target30').hide("swing");
				$('#target31').hide("swing");
				$('#target32').hide("swing");
				$('#target33').hide("swing");
				$('#target34').hide("swing");
				$('#target35').hide("swing");
				$('#target36').hide("swing");
				$('#target37').hide("swing");
				$('#target38').hide("swing");
				$('#target39').hide("swing");
				$('#target40').hide("swing");
				$('#target41').hide("swing");
				$('#target42').hide("swing");
				$('#target43').hide("swing");
				$('#target44').hide("swing");
				$('#target45').hide("swing");
				$('#targetVIDEO').hide("linear");
			});

			$("#mostrartodos2").click(function(){
		
				$('#target1').show("swing");
				$('#target2').show("swing");
				$('#target3').show("swing");
				$('#target4').show("swing");
				$('#target5').show("swing");
				$('#target6').show("swing");
				$('#target7').show("swing");
				$('#target8').show("swing");
				$('#target9').show("swing");
				$('#target10').show("swing");
				$('#target11').show("swing");
				$('#target12').show("swing");
				$('#target13').show("swing");
				$('#target14').show("swing");
				$('#target15').show("swing");
				$('#target16').show("swing");
				$('#target17').show("swing");
				$('#target18').show("swing");
				$('#target19').show("swing");
				$('#target20').show("swing");
				$('#target21').show("swing");
				$('#target22').show("swing");
				$('#target23').show("swing");
				$('#target24').show("swing");
				$('#target25').show("swing");
				$('#target26').show("swing");
				$('#target27').show("swing");
				$('#target28').show("swing");
				$('#target29').show("swing");
				$('#target30').show("swing");
				$('#target31').show("swing");
				$('#target32').show("swing");
				$('#target33').show("swing");
				$('#target34').show("swing");
				$('#target35').show("swing");
				$('#target36').show("swing");
				$('#target37').show("swing");
				$('#target38').show("swing");
				$('#target39').show("swing");
				$('#target40').show("swing");
				$('#target41').show("swing");
				$('#target42').show("swing");
				$('#target43').show("swing");
				$('#target44').show("swing");
				$('#target45').show("swing");
				$('#targetVIDEO').show("swing");
		 	});
			
			$("#ocultartodos2").click(function(){
				
					$('#target1').hide("swing");
				$('#target2').hide("swing");
				$('#target3').hide("swing");
				$('#target4').hide("swing");
				$('#target5').hide("swing");
				$('#target6').hide("swing");
				$('#target7').hide("swing");
				$('#target8').hide("swing");
				$('#target9').hide("swing");
				$('#target10').hide("swing");
				$('#target11').hide("swing");
				$('#target12').hide("swing");
				$('#target13').hide("swing");
				$('#target14').hide("swing");
				$('#target15').hide("swing");
				$('#target16').hide("swing");
				$('#target17').hide("swing");
				$('#target18').hide("swing");
				$('#target19').hide("swing");
				$('#target20').hide("swing");
				$('#target21').hide("swing");
				$('#target22').hide("swing");
				$('#target23').hide("swing");
				$('#target24').hide("swing");
				$('#target25').hide("swing");
				$('#target26').hide("swing");
				$('#target27').hide("swing");
				$('#target28').hide("swing");
				$('#target29').hide("swing");
				$('#target30').hide("swing");
				$('#target31').hide("swing");
				$('#target32').hide("swing");
				$('#target33').hide("swing");
				$('#target34').hide("swing");
				$('#target35').hide("swing");
				$('#target36').hide("swing");
				$('#target37').hide("swing");
				$('#target38').hide("swing");
				$('#target39').hide("swing");
				$('#target40').hide("swing");
				$('#target41').hide("swing");
				$('#target42').hide("swing");
				$('#target43').hide("swing");
				$('#target44').hide("swing");
				$('#target45').hide("swing");
				$('#targetVIDEO').hide("linear");
			});

		});
		
	</script>