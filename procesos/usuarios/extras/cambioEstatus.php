<?php

$idUsuario=$_POST['idUsuario'];

include_once '../../../clases/Usuarios.php';
$Usuarios=new Usuarios();
echo $Usuarios->cambioEstatusUsuario($idUsuario);


?>

