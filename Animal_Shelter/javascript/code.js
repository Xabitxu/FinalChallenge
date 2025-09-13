/***************************************************Variables************************************************/
var botonRegistro = document.getElementById('btnRegistro');
botonRegistro.addEventListener('click', function() {registro();}); // Se le añade al boton registro la funcion 

var botonModificar = document.getElementById('btnModificar');
botonModificar.addEventListener('click', function() {modificar();}); // Se le añade al boton registro la funcion 

/***************************************************Funciones************************************************/

function sendDataNewVolunteer() {
	document.PG_Como_Ayudarnos.action = "./php/formVoluntario.php";
	document.PG_Como_Ayudarnos.method = "GET";
	document.PG_Como_Ayudarnos.submit();
}

function sendDataModifyVolunteer() {
	document.PG_Como_Ayudarnos.action = "./php/formModificarVoluntario.php";
	document.PG_Como_Ayudarnos.method = "GET";
	document.PG_Como_Ayudarnos.submit();
}

function getVoluntarioFormResponse(){
	var paramString = window.location.search.substr(1);
	var param = new URLSearchParams(paramString);				
	if (param.get("check")=="YES") {
		alert("Su peticion se ha enviado correctamente.");
	} else if (param.get("check")=="NO") {
		alert("Ha occurido un error al enviar los datos.");
	}
	
	if (param.get("mod")=="YES") {
		alert("Tus datos han sido modificadas correctamente.");
	} else if (param.get("check")=="NO") {
		alert("Ha occurido un error al intentar modificar tus datos.");
	}
}

function getVDeletePets(){
	var paramString = window.location.search.substr(1);
	var param = new URLSearchParams(paramString);				
	if (param.get("check")=="YES") {
		alert("La mascota ha sido adoptada.");
	} else if (param.get("check")=="NO") {
		alert("Un error ha occurido al intentar adoptar la mascota.");
	}
}

function getFormAnimal(){
	var paramString = window.location.search.substr(1);
	var param = new URLSearchParams(paramString);		
	if (param.get("check")=="YES") {
		alert("[PH]");
	} else if (param.get("check")=="NO") {
		alert("[PH]");
	}
}

// Mostrar la tabla con el formulario para registrase
function registro() { 	  
	document.getElementById('registro').style.display = 'block';
	localStorage.setItem('hidden1', 'false')

	document.getElementById('modificar').style.display = 'none';
	localStorage.setItem('hidden2', 'true')
}

// Mostrar la tabla con el formulario para modificar la informacion del voluntario
function modificar() {  
	document.getElementById('modificar').style.display = 'block';
	localStorage.setItem('hidden2', 'false')
	
	document.getElementById('registro').style.display = 'none';
	localStorage.setItem('hidden1', 'true')
}

/************************************************************************************************************/