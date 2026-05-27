<?php 
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_dedatos = "inmobiliario";

$conexion = mysqli_connect($servidor, $usuario, $contrasena, $basededatos);

if (!$conexion) {
    die(json_encode([
        "conexion" => false,
        "mensaje" => "❌ Error en la conexión: " . mysqli_connect_error()
    ]));
}


?>