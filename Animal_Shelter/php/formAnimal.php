<?php
	//DB stuff goes here
	require_once("BDConexion.php");

	try {
		//change stuff here
		$rutaXq = "prueba.xq";
		$fichero = fopen($rutaXq, "r"); // Abrimos el fichero $rutaXq en modo lectura "r"
		$xq = fread($fichero, filesize($rutaXq)); // Leemos el contenido del fichero y lo guardamos en la variable $xq
		fclose($fichero); // Cerramos el fichero
		
		// create session
		$session = new Session();    
		// open database
		$session->execute("open animal_shelterXML"); // open y el nombre de la base de datos en el servidor BaseX
		// xquery
		$query = $session->query($xq);

		//To be changed
		$username = $_GET["username"];
		$name = $_GET["name"];
		$address = $_GET["address"];
		$gender = $_GET["gender"];
		$age = $_GET["age"];
		$type = $_GET["type"];
		$interested = $_GET["interested"];
		$razonAdopcion = $_GET["razonAdopcion"];
	
		// execute result
		$result = $query->execute();
		// close query
		$query->close();
		// close session
		$session->close();

		// Show the result
		echo $result;
		header("Location:..\PG_Formulario.html?check=YES");
	} catch(Exception $e) {
		echo $e->getMessage();
		header("Location:..\PG_Formulario.html?check=NO");
	}
	
?>