<?php

//Include para la base de datos
include 'conexion.php';

//Captura de los datos

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

//validar que no existan campos vacios
if (empty($nombre) || empty($correo) || empty($contrasena)){
    die("Todos los campos son obligatorios");
}

// Validar que el correo sea con el formato de siempre

if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
    die("El correo debe tener el formato de siempre incluyendo el @." );
}

//Validar que la contraseña sea de 8 caracteres
if(strlen($contrasena) <8 ){
    die("La contraseña debe contener mínomo 8 caracteres. ");
}

//Encriptar las contraseñas

$contrasena_encriptada = password_hash($contrasena, PASSWORD_DEFAULT);

//Guardar los datos en la base de datos

$sql = "INSERT INTO usuarios (nombre, correo, contrasena) VALUES ('$nombre' , '$correo', '$contrasena_encriptada')";
$resultado = mysqli_query($conexion, $sql);

if($resultado){
    echo "Se registro al usuario de manera exitosa!";

} else {
    echo "Ocurrio un error al registrar: " . mysqli_error($conexion);
}

?>