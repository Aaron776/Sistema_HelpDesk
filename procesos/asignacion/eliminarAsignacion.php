<?php
$idAsignacion=$_POST['idAsignacion'];
include_once '../../clases/Asignacion.php';
$Asignaciones=new Asignacion();
echo $Asignaciones->eliminarAsignacion($idAsignacion);
?>