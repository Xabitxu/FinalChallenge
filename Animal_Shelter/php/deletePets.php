<?php	
	
	//DB stuff goes here
	require_once("BDConexion.php");

	try {
		//change stuff here
		$rutaXq = "..\deletePets.xq";
		$fichero = fopen($rutaXq, "r"); // Abrimos el fichero $rutaXq en modo lectura "r"
		$xq = fread($fichero, filesize($rutaXq)); // Leemos el contenido del fichero y lo guardamos en la variable $xq
		fclose($fichero); // Cerramos el fichero
		
		// create session
		$session = new Session();    
		// open database
		$session->execute("open animal_shelterXML"); // open y el nombre de la base de datos en el servidor BaseX

        // xquery
		$query = $session->query($xq);

        $query->bind('$code', $_GET["code"]);

		// execute result
		$result = $query->execute();
		// close query
		$query->close();
		// close session
		$session->close();

		header("Location:..\PG_Sobre_Nosotros.html?check=YES");
	} catch(Exception $e) {
		echo $e->getMessage();
		header("Location:..\PG_Sobre_Nosotros.html?check=NO");
	}
	
?>