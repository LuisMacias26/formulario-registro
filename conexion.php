<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_de_datos = "registro_usuario";

$conexion = mysqli_connect($host, $usuario, $contrasena, $base_de_datos);
if(!$conexion){
    die("Error de conexion: " .mysqli_connect_error());
}
?>