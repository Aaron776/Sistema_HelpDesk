<?php
$idReporte=$_POST['idReporte'];

include_once '../../clases/Reportes.php';
$reportes=new Reportes();
echo json_encode($reportes->obtenerSolucion($idReporte));
?>