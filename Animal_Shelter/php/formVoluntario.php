<?php
	require_once("BDConexion.php");

	try {
		//change stuff here
		$xqRoute = "..\introducirVoluntario.xq";
		$file = fopen($xqRoute, "r"); // Abrimos el fichero $rutaXq en modo lectura "r"
		$xq = fread($file, filesize($xqRoute)); // Leemos el contenido del fichero y lo guardamos en la variable $xq
		fclose($file); // Cerramos el fichero
		
		// create session
		$session = new Session();    
		// open database
		$session->execute("open animal_shelterXML"); // open y el nombre de la base de datos en el servidor BaseX
		// xquery
		$query = $session->query($xq);
		
		// Set up variables to send 
		$query->bind('$username', $_GET["username"]);
		$query->bind('$name', $_GET["name"]);
		$query->bind('$address', $_GET["address"]);
		$query->bind('$gender', $_GET["gender"]);
		$query->bind('$age', $_GET["age"]);
		$query->bind('$type', $_GET["type"]);
		$query->bind('$interested', $_GET["interested"]);

		// Execute result
		$query->execute();
		// Close query
		$query->close();
		// Close session
		$session->close();
		header("Location:..\PG_Sobre_Nosotros.html?check=YES");
	} catch (Exception $e) {
		echo $e->getMessage();
		header("Location:..\PG_Sobre_Nosotros.html?check=NO");
	}
?>