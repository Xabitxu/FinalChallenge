<?php
require_once("BDConexion.php");

try {
    // Crear sesión y abrir la BD
    $session = new Session();        
    $session->execute("open animal_shelterXML");

    // Ejecutar una consulta XQuery que devuelva XML válido
    $xmlStr = $session->execute("
        xquery 
        <pets>{
            for \$x in collection('animal_shelterXML')//dog 
            return \$x
        }</pets>
    ");

    $session->close();

    // Cargar XML desde string
    $xml = new DOMDocument;
    $xml->loadXML($xmlStr);

    // Cargar XSLT
    $xsl = new DOMDocument;
    $xsl->load('dogsTest.xsl'); // O el nombre de tu XSLT

    // Procesar transformación
    $proc = new XSLTProcessor;
    $proc->importStyleSheet($xsl);

    // Mostrar resultado
    echo $proc->transformToXML($xml);

} catch(Exception $e) {
    echo $e->getMessage();
    header("Location:..\PG_Sobre_Nosotros.html?check=NO");
}
?>