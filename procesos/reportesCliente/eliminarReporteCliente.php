<?php
$idReporte=$_POST['idReporte'];

include_once '../../clases/Reportes.php';
$reportes=new Reportes();
$respuesta=$reportes->eliminarReporteCliente($idReporte);
echo $respuesta;


?>