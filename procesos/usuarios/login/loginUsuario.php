<?php
session_start();
$usuario = trim($_POST['login']);
$password = trim($_POST['password']);
include_once __DIR__ . '/../../../clases/Usuarios.php';


$Usuarios = new Usuarios();

echo $Usuarios->loginUsuario($usuario,$password);
?>