<?php
class Conexion
{
    public function conectar()
    {
        $conexion = mysqli_connect("localhost", "root", "", "sistema_help_desk");
        return $conexion;
    }
}