<?php
// Configuración de la conexión a MySQL Workbench
$host = "localhost";
$user = "root";
$password = "cristian"; //contraseña de MySQL Workbench
$database = "api"; // Nombre  base de datos
$port = 3306;

$conexion = mysqli_connect($host, $user, $password, $database, $port);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

?>