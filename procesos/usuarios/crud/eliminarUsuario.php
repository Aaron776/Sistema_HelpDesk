<?php

    require_once "../../../clases/Conexion.php";
    require_once "../../../clases/Usuarios.php";

    $Usuarios = new Usuarios();
    
    $idUsuario = $_POST['idUsuarioEliminar'];
    $idPersona = $_POST['idPersonaEliminar'];

    echo $Usuarios->eliminarUsuario($idUsuario, $idPersona);
?>