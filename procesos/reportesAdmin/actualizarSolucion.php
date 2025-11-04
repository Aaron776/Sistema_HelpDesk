<?php
session_start();

$datos=array(
    "idReporte"=>$_POST['idReporte'],
    "solucion"=>$_POST['solucion'],
    "estatus"=>$_POST['estatus'],
    "idUsuario" => $_SESSION['usuario']['id']

);

include_once '../../clases/Reportes.php';
$reportes=new Reportes();
echo json_encode($reportes->actualizarSolucion($datos));
?>
