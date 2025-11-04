<?php
include_once 'Conexion.php';

class Inicio extends Conexion {
    public function actualizarDatosPersonales($datos) {
        $conexion = Conexion::conectar();
        $idUsuario = $datos['idUsuario'];
        $sql="SELECT * FROM t_usuarios WHERE id_usuario='$idUsuario'";
        $query = mysqli_query($conexion, $sql);
        $idPersona = mysqli_fetch_row($query)[0];

        $sql = "UPDATE t_persona SET paterno=?, materno=?, telefono=?, nombre=?, correo=?, fecha_nacimiento=? WHERE id_persona='$idPersona'";
        $query = $conexion->prepare($sql);
        $query->bind_param("ssssss",
            $datos['paterno'],
            $datos['materno'],
            $datos['telefono'],
            $datos['nombre'],
            $datos['correo'],
            $datos['fechaNac']
        );
        $respuesta = $query->execute();
        $query->close();
        return $respuesta;
    }
}
?>