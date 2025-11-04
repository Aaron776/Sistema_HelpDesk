<?php
session_start();

$datos=array(
    "paterno"=>$_POST['paternoInicio'],
    "materno"=>$_POST['maternoInicio'],
    "telefono"=>$_POST['telefonoInicio'],
    "nombre"=>$_POST['nombreInicio'],
    "correo"=>$_POST['correoInicio'],
    "fechaNac"=>$_POST['fechaNacInicio'],
    "idUsuario"=>$_SESSION['usuario']['id']
);

require_once '../../clases/Inicio.php';
$inicio = new Inicio();
echo $inicio->actualizarDatosPersonales($datos);
?>