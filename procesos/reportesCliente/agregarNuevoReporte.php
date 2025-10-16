<?php
session_start();

$idUsuario = $_SESSION['usuario']['id'];
$datos = array(
    'idEquipo' => $_POST['idEquipo'],
    'problema' => $_POST['problema'],
    'idUsuario' => $idUsuario
);

include_once '../../clases/Reportes.php';
$Reportes = new Reportes();
echo $Reportes->agregarReporteCliente($datos);

?>