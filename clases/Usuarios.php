<?php
include_once 'Conexion.php';

class Usuarios extends Conexion {

    public function loginUsuario($usuario, $password) {
        $usuario = trim($usuario);
        $password = trim($password);

        $conexion = Conexion::conectar();
        if(!$conexion){
            die("Error de conexión: " . mysqli_connect_error());
        }

        $query = "SELECT * FROM t_usuarios WHERE usuario = ?";
        $stmt = $conexion->prepare($query);
        if(!$stmt){
            die("Error en la preparación de la consulta: " . $conexion->error);
        }

        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if(!$resultado){
            die("Error en la ejecución de la consulta: " . $conexion->error);
        }

        if($resultado->num_rows > 0){
            $datosUsuario = $resultado->fetch_assoc();

            if($datosUsuario['password'] === $password){
                // Asegurarse de que $_SESSION['usuario'] es un array
                if(!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])){
                    $_SESSION['usuario'] = array();
                }
                $_SESSION['usuario']['nombre'] = $datosUsuario['usuario'];
                $_SESSION['usuario']['id'] = $datosUsuario['id_usuario'];
                $_SESSION['usuario']['rol'] = $datosUsuario['id_rol'];

                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function agregarNuevoUsuario($datos) {
        $conexion = Conexion::conectar();
        $idPersona = self::agregarPersona($datos);
        if($idPersona>0){
            $query = "INSERT INTO t_usuarios (id_rol, id_persona, usuario, password, ubicacion) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conexion->prepare($query);
            $stmt->bind_param("iisss", $datos['idRol'], $idPersona, $datos['usuario'], $datos['password'], $datos['ubicacion']);
            $respuesta = $stmt->execute();
            return $respuesta;
        }else{
            return 0;
        }
    }

    public function agregarPersona($datos) {
        $conexion = Conexion::conectar();
        $query = "INSERT INTO t_persona (paterno, materno, nombre, fecha_nacimiento, sexo, telefono, correo) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sssssss", $datos['paterno'], $datos['materno'], $datos['nombre'], $datos['fechaNacimiento'], $datos['sexo'], $datos['telefono'], $datos['correo']);
        $respuesta = $stmt->execute();
        $idpersona=$conexion->insert_id;
        $stmt->close();
        return $idpersona;
    }

    public function obtenerDatosUsuario($idUsuario){
        $conexion = Conexion::conectar();
        $query="SELECT usuarios.id_usuario AS idUsuario,usuarios.usuario AS nombreUsuario,roles.nombre AS rol,usuarios.id_rol AS idRol,usuarios.ubicacion as ubicacion,usuarios.activo as estatus,usuarios.id_persona as idPersona,persona.nombre as nombrePersona,persona.paterno as paterno,persona.materno as materno,persona.fecha_nacimiento as fechaNacimiento,persona.sexo as sexo,persona.correo as correo,persona.telefono as telefono from t_usuarios as usuarios inner join t_cat_roles as roles on usuarios.id_rol=roles.id_rol inner join t_persona as persona on usuarios.id_persona=persona.id_persona AND usuarios.id_usuario='$idUsuario'";
        $respuesta=mysqli_query($conexion,$query);
        $usuario=mysqli_fetch_array($respuesta);
        $datos=array(
            'idUsuario'=>$usuario['idUsuario'],
            'nombreUsuario'=>$usuario['nombreUsuario'],
            'rol'=>$usuario['rol'],
            'idRol'=>$usuario['idRol'],
            'ubicacion'=>$usuario['ubicacion'],
            'estatus'=>$usuario['estatus'],
            'idPersona'=>$usuario['idPersona'],
            'nombrePersona'=>$usuario['nombrePersona'],
            'paterno'=>$usuario['paterno'],
            'materno'=>$usuario['materno'],
            'fechaNacimiento'=>$usuario['fechaNacimiento'],
            'sexo'=>$usuario['sexo'],
            'correo'=>$usuario['correo'],
            'telefono'=>$usuario['telefono']
        );
        return $datos;
    }

    public function actualizarUsuario($datos){
        $conexion = Conexion::conectar();
        $exitoPersona=self::actualizarPersona($datos);

        if($exitoPersona){
            $sql="UPDATE t_usuarios SET id_rol = ?, usuario = ?, ubicacion = ? WHERE id_usuario = ?";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("issi", $datos['idRol'], $datos['usuario'], $datos['ubicacion'], $datos['idUsuario']);
            $respuesta = $stmt->execute();
            $stmt->close();
            return $respuesta;
        }else{
            return 0;
        }
    }

    public function actualizarPersona($datos){
        $conexion = Conexion::conectar();
        $idPersona=self::obtenerIdPersona($datos['idUsuario']);
        $query = "UPDATE t_persona SET paterno = ?, materno = ?, nombre = ?, fecha_nacimiento = ?, sexo = ?, telefono = ?, correo = ? WHERE id_persona = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sssssssi", $datos['paterno'], $datos['materno'], $datos['nombre'], $datos['fechaNacimiento'], $datos['sexo'], $datos['telefono'], $datos['correo'], $idPersona);
        $respuesta = $stmt->execute();
        $stmt->close();
        return $respuesta;
    }

    public function obtenerIdPersona($idUsuario){
        $conexion = Conexion::conectar();
        $query="SELECT persona.id_persona AS idPersona FROM t_usuarios AS usuarios INNER JOIN t_persona AS persona ON usuarios.id_persona=persona.id_persona WHERE usuarios.id_usuario='$idUsuario'";
        $respuesta=mysqli_query($conexion,$query);
        $idPersona=mysqli_fetch_array($respuesta);
        return $idPersona['idPersona'];

    }
}
?>
