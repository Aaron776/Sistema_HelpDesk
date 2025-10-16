<?php
$datos=array(
    'idUsuario' =>$_POST['idUsuario'],
    'paterno' =>$_POST['paternou'],
    'materno' =>$_POST['maternou'],
    'nombre' =>$_POST['nombreu'],
    'fechaNacimiento' =>$_POST['fechaNacimientou'],
    'sexo' =>$_POST['sexou'],
    'telefono' =>$_POST['telefonou'],
    'correo' =>$_POST['correou'],
    'usuario' =>$_POST['usuariou'],
    'ubicacion' =>$_POST['ubicacionu'],
    'idRol' =>$_POST['idRolu']
)
;
include_once '../../../clases/Usuarios.php';
$Usuarios=new Usuarios();
echo $Usuarios->actualizarUsuario($datos);



?>