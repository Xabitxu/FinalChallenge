<?php
$code = $_GET['code'] ?? '101'; // Código del animal a mostrar

$xml = new DOMDocument;
$xml->load('../xml/animal_shelterXML.xml'); // XML original

$xsl = new DOMDocument;
$xsl->load('../xslt/mostrarPet.xsl'); 

$proc = new XSLTProcessor;
$proc->importStyleSheet($xsl);
$proc->setParameter('', 'code', $code); // Envía el parámetro

echo $proc->transformToXML($xml); // Muestra el resultado
?>