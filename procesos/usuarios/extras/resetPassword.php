<?php

$datos=array(
    'password' =>sha1($_POST['passwordReset']),
    'idUsuario' =>$_POST['idUsuarioReset']
);

include_once '../../../clases/Usuarios.php';
$Usuarios=new Usuarios();
echo $Usuarios->resetPassword($datos);


?>